<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CreateModule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-module {moduleName} {namespace?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a new resource for a given module and namespace';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->createFile('relation');
        $this->createFile('scope');
        $this->createFile('model');
        $this->createFile('request');
        $this->createFile('resource');
        $this->createFile('service');
        $this->createFile('controller');

        // ✅ Add repository interface + repo:
        $this->createFile('repositoryInterface');
        $this->createFile('repository');
    }

    private function createFile($fileType): void
    {
        $fileTypeUc = ucfirst(strtolower($fileType));
        $stubPath = __DIR__ . DIRECTORY_SEPARATOR . "Stubs" . DIRECTORY_SEPARATOR . "{$fileTypeUc}Stub.stub";

        if (!File::exists($stubPath)) {
            $this->error("Stub not found: {$stubPath}");
            return;
        }

        $content = File::get($stubPath);

        $moduleName = $this->argument('moduleName');
        $namespace = $this->getNamespaceForFileType($fileType, $this->argument('namespace'));

        $namespaceRaw = $this->argument('namespace');
        $namespacePrefix = $this->getNamespacePrefix($namespaceRaw);

        $content = str_replace('[namespacePrefix]', $namespacePrefix, $content);
        $content = str_replace('[modelNameUc]', ucfirst($moduleName), $content);
        $content = str_replace('[modelNameLc]', strtolower($moduleName), $content);
        $content = str_replace('[modelName]', $moduleName, $content);

        $path = $this->getPath($fileType, $namespace, $moduleName);
        if (!File::exists($path)) {
            File::put($path, $content);
            $this->info("Created: {$path}");
        } else {
            $this->warn("Already exists: {$path}");
        }
    }

    private function getNamespaceForFileType($fileType, $namespace): string
    {
        $baseNamespace = 'App';

        switch (strtolower($fileType)) {
            case 'relation':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Entities" . DIRECTORY_SEPARATOR . "Relations");
            case 'scope':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Entities" . DIRECTORY_SEPARATOR . "Scopes");
            case 'model':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Models");
            case 'request':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Http" . DIRECTORY_SEPARATOR . "Requests" . DIRECTORY_SEPARATOR . $namespace);
            case 'resource':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Http" . DIRECTORY_SEPARATOR . "Resources" . DIRECTORY_SEPARATOR . $namespace);
            case 'service':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Services" . DIRECTORY_SEPARATOR . "CoreLogic");
            case 'controller':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Http" . DIRECTORY_SEPARATOR . "Controllers" . DIRECTORY_SEPARATOR . $namespace);
            case 'repositoryinterface':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Repository" . ($namespace ? DIRECTORY_SEPARATOR . $namespace : ''));
            case 'repository':
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Repository" . DIRECTORY_SEPARATOR . "Eloquent" . ($namespace ? DIRECTORY_SEPARATOR . $namespace : ''));
            default:
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Http");
        }
    }

    private function getPath($fileType, $namespace, $moduleName): string
    {
        if ($fileType === 'scope' || $fileType === 'relation') {
            $fileType = ucfirst(Str::plural(strtolower($fileType)));
        }

        $fileType = ucfirst(strtolower($fileType));
        $directory = base_path($this->capitalizeNamespace($namespace));

        if ($fileType === 'Model') {
            $file = "{$directory}" . DIRECTORY_SEPARATOR . "{$moduleName}.php";
        } elseif ($fileType === 'Repositoryinterface') {
            $file = "{$directory}" . DIRECTORY_SEPARATOR . "{$moduleName}RepositoryInterface.php";
        } elseif ($fileType === 'Repository') {
            $file = "{$directory}" . DIRECTORY_SEPARATOR . "{$moduleName}Repository.php";
        } else {
            $file = "{$directory}" . DIRECTORY_SEPARATOR . "{$moduleName}{$fileType}.php";
        }

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        return $file;
    }

    /**
     * Capitalize each part of the namespace, preserving the directory separators.
     */
    private function capitalizeNamespace($namespace): string
    {
        return implode(DIRECTORY_SEPARATOR, array_map(
            fn($part) => ucfirst($part),
            explode(DIRECTORY_SEPARATOR, $namespace)
        ));
    }

    private function createMigrationFile(): void
    {
        $moduleName = $this->argument('moduleName');
        $tableName = Str::snake(Str::pluralStudly($moduleName));
        $timestamp = now()->format('Y_m_d_His');
        $fileName = "{$timestamp}_create_{$tableName}_table.php";
        $migrationPath = database_path("migrations/{$fileName}");

        $stubPath = __DIR__ . DIRECTORY_SEPARATOR . "Stubs" . DIRECTORY_SEPARATOR . "MigrationStub.stub";
        if (!File::exists($stubPath)) {
            $this->error("Migration stub not found.");
            return;
        }

        $stub = File::get($stubPath);
        $stub = str_replace('[tableName]', $tableName, $stub);

        File::put($migrationPath, $stub);
        $this->info("Migration created: $fileName");
    }

    private function getNamespacePrefix(?string $namespace): string
    {
        if (!$namespace || trim($namespace) === '') {
            return '';
        }

        $ns = str_replace(['/', '\\'], '\\', trim($namespace));
        $ns = ltrim($ns, '\\');

        return '\\' . $ns;
    }
}
