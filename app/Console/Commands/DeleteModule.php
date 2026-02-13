<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DeleteModule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-module {moduleName} {namespace?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete a module and its associated files and directory';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $moduleName = $this->argument('moduleName');
        $namespace = $this->argument('namespace');

        $this->deleteFile('relation', $moduleName, $namespace);
        $this->deleteFile('scope', $moduleName, $namespace);
        $this->deleteFile('model', $moduleName, $namespace);
        $this->deleteFile('request', $moduleName, $namespace);
        $this->deleteFile('resource', $moduleName, $namespace);
        $this->deleteFile('service', $moduleName, $namespace);
        $this->deleteFile('controller', $moduleName, $namespace);

        $this->info("Module '{$moduleName}' deleted successfully.");
    }

    private function deleteFile($fileType, $moduleName, $namespace): void
    {
        $namespace = $this->getNamespaceForFileType($fileType, $namespace);

        $path = $this->getPath($fileType, $namespace, $moduleName);

        if (File::exists($path)) {
            File::delete($path);
            $this->info("Deleted: {$path}");
        } else {
            $this->warn("File not found: {$path}");
        }
        $directory = base_path($this->capitalizeNamespace($namespace));
        $this->deleteEmptyDirectory($directory);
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
            default:
                return $this->capitalizeNamespace($baseNamespace . DIRECTORY_SEPARATOR . "Http"); // Fallback namespace
        }
    }

    private function getPath($fileType, $namespace, $moduleName): string
    {
        if ($fileType == 'scope' || $fileType == 'relation') {
            $fileType = ucfirst(Str::plural(strtolower($fileType)));
        }
        $fileType = ucfirst(strtolower($fileType));
        $directory = base_path($this->capitalizeNamespace($namespace));

        if ($fileType == 'Model') {
            $file = "{$directory}" . DIRECTORY_SEPARATOR . "{$moduleName}.php";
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
                explode(DIRECTORY_SEPARATOR, $namespace))
        );
    }

    private function deleteEmptyDirectory($directory): void
    {
        if (File::exists($directory) && File::isDirectory($directory) && File::allFiles($directory) === []) {
            $parent = dirname($directory);
            $this->info("parent: {$parent}");
            File::deleteDirectory($directory);
            $this->info("Deleted empty directory: {$directory}");
            $this->deleteEmptyDirectory($parent);
        }
    }
}
