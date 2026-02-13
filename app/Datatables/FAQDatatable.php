<?php

namespace App\Datatables;

use App\Models\Color;
use App\Models\FAQ;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Column;

class FAQDatatable extends BaseDatatable
{
    protected ?string $actionable = 'edit|delete';

    public function query(): Builder
    {
        return FAQ::when(request('search')['value'], function ($q) {
            $q->ofSearch(request('search')['value']);
        })->latest();     }

    protected function getCustomColumns(): array
    {
        return [
            'question' => function ($model) {
                $title = $model->local_question;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'answer' => function ($model) {
                $title = $model->local_answer;
                return view('components.datatable.includes.columns.title', compact('title'));
            }
        ];
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('question')->title(__('Question'))->className('text-center'),
            Column::computed('answer')->title(__('Answer'))->className('text-center'),
        ];
    }
}
