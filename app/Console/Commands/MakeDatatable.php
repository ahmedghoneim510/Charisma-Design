<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeDatatable extends Command
{
    // Define the name and signature of the command
    protected $signature = 'make:datatable {name : The name of the datatable class} {--columns= : Comma-separated column names} {--list : Generate list.blade.php for this datatable}';

    // Command description
    protected $description = 'Create a new DataTable class in the Datatables folder, extending from BaseDatatable. Optionally generate a corresponding list.blade.php file';

    // Filesystem instance to handle file creation
    protected Filesystem $files;

    // Constructor to inject Filesystem
    public function __construct(Filesystem $files)
    {
        parent::__construct();
        $this->files = $files;
    }

    public function handle()
    {
        $name = ucfirst($this->argument('name')) ;
        $columns = $this->option('columns') ? explode(',', $this->option('columns')) : ['col_name'];
        $path = app_path("Datatables/{$name}.php");

        // Check if the file already exists
        if ($this->files->exists($path)) {
            $this->error("Datatable {$name} already exists.");
            return;
        }

        // Create the directory for the Datatable class
        $this->makeDirectory($path);
        $this->files->put($path, $this->generateDatatableContent($name, $columns));
        $this->info("Datatable {$name} created successfully in the Datatables folder.");

        // Check if the --list flag is present
        if ($this->option('list')) {
            $this->generateListBlade($name);
        }
    }

    // Create the directory if it doesn't exist
    protected function makeDirectory(string $path): void
    {
        if (!$this->files->isDirectory(dirname($path))) {
            $this->files->makeDirectory(dirname($path), 0755, true);
        }
    }

    // Generate the content for the datatable class
    protected function generateDatatableContent(string $datatableName, array $columns): string
    {
        $columnDefinitions = $this->getColumnsDefinition($columns);
        $customColumns = $this->getCustomColumnsDefinition($columns);

        return <<<PHP
<?php

namespace App\Datatables;

use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Column;

class {$datatableName} extends BaseDatatable
{
    protected ?string \$actionable = '';

    public function query(): Builder
    {
        // Replace this with your query logic
    }

    protected function getCustomColumns(): array
    {
        return [
            {$customColumns}
        ];
    }

    protected function getColumns(): array
    {
        return [
            {$columnDefinitions}
        ];
    }
}
PHP;
    }

    // Generate the custom columns definition
    protected function getCustomColumnsDefinition(array $columns): string
    {
        $customColumns = array_map(function ($col) {
            return "'$col' => function (\$model) {
                \$title = \$model->$col;
                return view('components.datatable.includes.columns.title', compact('title'));
            }";
        }, $columns);

        return implode(",\n            ", $customColumns);
    }

    // Generate the standard column definitions with dynamic titles
    protected function getColumnsDefinition(array $columns): string
    {
        $columnDefinitions = array_map(function ($col) {
            // Convert column name to title (e.g., 'first_name' becomes 'First Name')
            $title = ucwords(str_replace('_', ' ', $col));
            return "Column::computed('$col')->title(__('{$title}'))->className('text-center')";
        }, $columns);

        return implode(",\n            ", $columnDefinitions);
    }

    // Generate the list.blade.php file if --list flag is provided
    protected function generateListBlade(string $datatableName)
    {
        // Format the datatable name for view
        $datatableBaseName = str_replace('Datatable', '', $datatableName);
        $datatableBaseName = strtolower($datatableBaseName);
        $bladePath = resource_path("views/Dashboard/{$datatableBaseName}/list.blade.php");

        $this->makeDirectory($bladePath);

        // Blade file content
        $content = <<<BLADE
@extends('components.dashboard.layouts.master')
@section('styles')
    @stack('datatableStyles')
@endsection
@section('title')
    {{ __('{$datatableBaseName} List') }}
@endsection
<!-- BEGIN: Content-->
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- users list start -->
                <section class="users-list-wrapper">
                    <x-dashboard.layouts.breadcrumb now="{{ __('{$datatableBaseName} List') }}">
                    </x-dashboard.layouts.breadcrumb>
                    <!-- Column selectors with Export Options and print table -->
                    <section id="column-selectors">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('{$datatableBaseName} List') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body card-dashboard">
                                            <x-pages.datatable
                                                :title="__('Add {$datatableBaseName} ')"
                                                route="admin.{$datatableBaseName}"
                                                :datatable="\$dataTable"
                                                :create="true"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Column selectors with Export Options and print table -->
                </section>
                <!-- users list ends -->

            </div>
        </div>
    </div>
@endsection
<!-- END: Content-->
@section('script')
    @stack('datatableScripts')
    <script>
    </script>
@endsection
BLADE;

        // Write the content to the blade file
        $this->files->put($bladePath, $content);
        $this->info("Blade view created at: {$bladePath}");
    }
}
