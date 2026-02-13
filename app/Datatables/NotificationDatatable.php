<?php

namespace App\Datatables;

use App\Models\Notification;
use App\Models\User;
use App\Notifications\DashboardNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Column;

class NotificationDatatable extends BaseDatatable
{
    protected ?string $actionable = '';

    public function query(): Builder
    {

        return Notification::with('sender')->where('type', get_class(new DashboardNotification()))
            ->when(request('search')['value'], function ($q) {
                $q->where('data', 'like', '%' . request('search')['value'] . '%');
            })
            ->select('data->serial as serial', DB::raw('COUNT(*) as count'))
            ->selectRaw('MAX(id) as id')
            ->selectRaw('MAX(data) as data')
            ->selectRaw('MAX(created_at) as created_at')
            ->selectRaw('MAX(read_at) as read_at')
            ->groupBy('data->serial')
            ->orderByDesc('created_at');
    }

    protected function getCustomColumns(): array
    {
        $locale = app()->getLocale();

        return [
            'title' => function ($model) use ($locale) {
                $title = json_decode($model->data)->title->$locale ?? '--';
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'body' => function ($model) use ($locale) {
                $title = json_decode($model->data)->body->$locale ?? '--';
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'categories' => function ($model) {
                $type = json_decode($model->data)->type ?? null;
                $title = $type ? __($type) : null;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'created_by' => function ($model) {
                $title = json_decode($model->data)->sender_id ?? null;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'count' => function ($model) {
                $title = $model->count;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
        ];
    }


    protected function getColumns(): array
    {

        return [
            Column::computed('title')->title(__('Title'))->className('text-center'),
            Column::computed('body')->title(__('Content'))->className('text-center'),
            Column::computed('categories')->title(__('Categories'))->className('text-center'),
            Column::computed('created_by')->title(__("Who sends the notification?"))->className('text-center'),
            Column::computed('count')->title(__('Notifications Count'))->className('text-center'),
        ];
    }
}
