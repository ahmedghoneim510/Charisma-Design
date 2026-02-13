<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeService extends Command
{
    // Define the name and signature of the command
    protected $signature = 'make:service {name} {--d : Create in Dashboard folder} {--a : Create in Api folder} {--r : Add resource methods and generate requests}';

    // Command description
    protected $description = 'Create a service class in a specific folder based on flags (-d for Dashboard, -a for Api, -r for resource and requests).';

    // Inject Filesystem for handling file creation
    public function __construct(protected Filesystem $files)
    {
        parent::__construct();
    }

    public function handle()
    {
        $name = $this->argument('name');
        $folder = $this->getTargetFolder();
        $baseName = $this->removeServiceSuffix($name); // Remove 'Service' from name
        $path = $this->getFilePath($folder, $name);

        // Check if the file already exists
        if ($this->files->exists($path)) {
            $this->error("Service {$name} already exists in the " . ($folder ?: 'Services') . ' folder.');
            return;
        }

        $this->makeDirectory($path);
        $this->files->put($path, $this->generateServiceContent($name));

        $this->info("Service {$name} created successfully in the " . ($folder ?: 'Services') . ' folder.');

        // Only generate requests if both --r and (--d or --a) are passed
        if ($this->option('r') && ($this->option('d') || $this->option('a'))) {
            $this->generateRequests($baseName, $folder); // Pass base name without 'Service'
        } elseif ($this->option('r')) {
            $this->warn('Requests not generated because neither --d nor --a was specified.');
        }
    }

    // Determine the target folder based on the options
    protected function getTargetFolder(): string
    {
        return $this->option('d') ? 'Dashboard' : ($this->option('a') ? 'Api' : '');
    }

    // Generate the full file path
    protected function getFilePath(string $folder, string $name): string
    {
        return app_path('Services' . ($folder ? "/{$folder}" : '') . "/{$name}.php");
    }

    // Create directory if it doesn't exist
    protected function makeDirectory(string $path): void
    {
        if (!$this->files->isDirectory(dirname($path))) {
            $this->files->makeDirectory(dirname($path), 0755, true);
        }
    }

    // Generate the content for the service class
    protected function generateServiceContent(string $name): string
    {
        $namespace = 'App\\Services' . ($this->option('d') ? '\\Dashboard' : ($this->option('a') ? '\\Api' : ''));
        $resourceMethods = $this->option('r') ? $this->getResourceMethods() : '';

        return <<<PHP
<?php

namespace {$namespace};

class {$name}
{
    public function __construct()
    {
        // Service constructor
    }

    {$resourceMethods}
}
PHP;
    }

    // Generate resource methods if the --r option is passed
    protected function getResourceMethods(): string
    {
        return <<<PHP
    public function index()
    {
        // Code for listing resources
    }

    public function show(\$id)
    {
        // Code for showing a specific resource
    }

    public function store(array \$data)
    {
        // Code for creating a resource
    }

    public function update(\$id, array \$data)
    {
        // Code for updating a resource
    }

    public function destroy(\$id)
    {
        // Code for deleting a resource
    }
PHP;
    }

    // Generate Store and Update Request files in a dynamic folder based on the service name
    protected function generateRequests(string $baseName, string $folder): void
    {
        $requestFolder = $folder ? $folder . '/' . $baseName : 'Services/' . $baseName;
        $storeRequestName = "Store{$baseName}Request";
        $updateRequestName = "Update{$baseName}Request";

        // Define paths for Store and Update requests
        $storeRequestPath = app_path("Http/Requests/{$requestFolder}/{$storeRequestName}.php");
        $updateRequestPath = app_path("Http/Requests/{$requestFolder}/{$updateRequestName}.php");

        // Make directories for the request files if they don't exist
        $this->makeDirectory($storeRequestPath);
        $this->makeDirectory($updateRequestPath);

        // Generate Store request content
        $storeRequestContent = $this->generateRequestContent($storeRequestName, $requestFolder);
        $this->files->put($storeRequestPath, $storeRequestContent);

        // Generate Update request content
        $updateRequestContent = $this->generateRequestContent($updateRequestName, $requestFolder);
        $this->files->put($updateRequestPath, $updateRequestContent);

        $this->info("Requests {$storeRequestName} and {$updateRequestName} created successfully in the Http/Requests/{$requestFolder} folder.");
    }

    // Generate the content for the request class
    protected function generateRequestContent(string $requestName, string $namespace): string
    {
        return <<<PHP
<?php

namespace App\Http\Requests\\{$namespace};

use Illuminate\Foundation\Http\FormRequest;

class {$requestName} extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // Add validation rules here
        ];
    }
}
PHP;
    }

    // Helper function to remove the "Service" suffix from the name
    protected function removeServiceSuffix(string $name): string
    {
        return preg_replace('/Service$/', '', $name);
    }
}
