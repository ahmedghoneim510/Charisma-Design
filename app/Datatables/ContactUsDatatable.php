<?php

namespace App\Datatables;

use App\Models\ContactUs;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Column;

class ContactUsDatatable extends BaseDatatable
{
    protected ?string $actionable = 'delete|edit';

    public function query(): Builder
    {
        return ContactUs::when(request('search')['value'], function ($q) {
            $q->ofSearch(request('search')['value']);
        })->latest();
    }

    protected function getCustomColumns(): array
    {
        return [
            'name' => function ($model) {
                $title = $model->name;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'phone_number' => function ($model) {
                $title = $model->phone;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'message' => function ($model) {
                $title = $model?->message;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'created_at' => function ($model) {
                $title = $model->created_at->format('Y-m-d H:i:s');
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'updated_at' => function ($model) {
                $title = $model->created_at == $model->updated_at ? ' ' : $model->updated_at->format('Y-m-d H:i:s');
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'status' => function ($model) {
                $status = __($model->status);
                $class=$model->status=='processing'?'badge-warning':($model->status=='unsolved'?'badge-primary':'badge-success');
                return view('components.datatable.includes.columns.priorityStatus', compact('status','class'));
            },
            'solved_by' => function ($model) {
                $title = $model->solved_by ?? '--';
                return view('components.datatable.includes.columns.title', compact('title'));
            },
        ];
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('name')->title(__('Name'))->className('text-center'),
            Column::computed('phone_number')->title(__('Phone Number'))->className('text-center'),
            Column::computed('message')->title(__('Message'))->className('text-center'),
            Column::computed('created_at')->title(__('Created At'))->className('text-center'),
            Column::computed('updated_at')->title(__('Updated At'))->className('text-center'),
            Column::computed('status')->title(__('Status'))->className('text-center'),
            Column::computed('solved_by')->title(__('Solved By'))->className('text-center'),

        ];
    }
}
