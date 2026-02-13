<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateFillableForModel extends Command
{
    protected $signature = 'make:fillable {model}';
    protected $description = 'Generate $fillable property for the specified model based on the table columns';

    public function handle()
    {

        $modelName= $this->argument('model');
        $modelClass= "App\\Models\\{$modelName}";

        if(!$this->modelExists($modelClass)){  // check if the model not exists
            $this->error("Model {$modelClass} does not exist.");
            return;
        }

        $model=new $modelClass();  // get the model instance
        $tableName=$model->getTable();  // get the table name from the model instance
        if(!$this->tableExists($tableName)){  // check if the table not exists
            $this->error("Table {$tableName} does not exist.");
            return;
        }
        $fillableColumns=$this->getFillableColumns($tableName);  // get the fillable columns from the table
        if(empty($fillableColumns)){  // check if the fillable columns is empty
            $this->error("No fillable columns found for table {$tableName}.");
            return;
        }
        $this->updateModelFile($modelName, $fillableColumns);  // update the model file


    }

    /**
     * Check if the model class exists.
     *
     * @param  string $modelClass
     * @return bool
     */
    protected function modelExists($modelClass)
    {
        return class_exists($modelClass);
    }

    /**
     * Check if the database table exists.
     *
     * @param  string $tableName
     * @return bool
     */
    protected function tableExists($tableName)
    {
        return DB::getSchemaBuilder()->hasTable($tableName);
    }

    /**
     * Get fillable columns from the table, excluding unwanted ones.
     *
     * @param  string $tableName
     * @return array
     */
    protected function getFillableColumns(string $tableName)
    {
        $columns= DB::getSchemaBuilder()->getColumnListing($tableName);
        return array_filter($columns,function($column){
            return !in_array($column,['id','created_at','updated_at']);
        });
    }


    /**
     * Update the model file by adding the $fillable property.
     *
     * @param  string $modelName
     * @param  array  $fillableColumns
     * @return void
     */
    protected function updateModelFile($modelName, $fillableColumns)
    {
        $modelPath = app_path("Models/{$modelName}.php");

        if (!File::exists($modelPath)) {
            $this->error("Model file {$modelPath} does not exist.");
            return;
        }

        $modelContent = File::get($modelPath);

        if (Str::contains($modelContent, '$fillable')) {
            $this->error("The model already contains a \$fillable array.");
            return;
        }

        $fillableArray = $this->generateFillableArray($fillableColumns);
        $fillableStub = $this->generateFillableStub($fillableArray);
        $newContent = str_replace('}', $fillableStub . "\n}", $modelContent); // add the $fillable property before the closing bracket

        File::put($modelPath, $newContent);
        $this->info("The \$fillable array has been added to the {$modelName} model.");
    }

    /**
     * Generate the formatted $fillable array.
     *
     * @param  array $fillableColumns
     * @return string
     */
    protected function generateFillableArray($fillableColumns)
    {
        return "'" . implode("',\n        '", $fillableColumns) . "'";
    }

    /**
     * Generate the stub for the $fillable property.
     *
     * @param  string $fillableArray
     * @return string
     */
    protected function generateFillableStub($fillableArray)
    {
        return <<<EOT

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected \$fillable = [
        {$fillableArray}
    ];

EOT;
    }
}
