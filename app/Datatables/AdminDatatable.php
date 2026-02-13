<?php

namespace App\Datatables;

use App\Enum\UserTypeEnum;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Column;

class AdminDatatable extends BaseDatatable
{
    public function query(): Builder
    {
        return User::with('createdByUser')
            ->when(data_get(request('search'), 'value'), function ($q) {
                $searchValue = data_get(request('search'), 'value');
                $q->where(function ($query) use ($searchValue) {
                    $query->where('phone', 'like', '%' . $searchValue . '%')
                        ->orWhere('name', 'like', '%' . $searchValue . '%');
                });
            })
            ->where('type', UserTypeEnum::ADMIN)
            ->latest();

    }

    protected function getCustomColumns(): array
    {
        return [
            'name' => function ($model) {
                $title = $model->name;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'email' => function ($model) {
                $title = $model->email;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'phone' => function ($model) {
                $title = $model->phone;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'role' => function ($model) {
                $title = __($model->roles->first()?->name);
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'avatar' => function ($model) {
                $image = $model->avatar;
                return view('components.datatable.includes.columns.image', compact('image'));
            },
            'createdByUser' => function ($model) {
                $title = $model->createdByUser?->name;
                return view('components.datatable.includes.columns.title', compact('title'));
            },
            'created_at' => function ($model) {
                $title = Carbon::parse($model->created_at)->format('Y-m-d');
                return view('components.datatable.includes.columns.title', compact('title'));
            },

        ];
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('name')->title(__('name'))->className('text-center'),
            Column::computed('email')->title(__('email'))->className('text-center'),
            Column::computed('phone')->title(__('phone'))->className('text-center'),
            Column::computed('role')->title(__('role'))->className('text-center'),
            Column::computed('avatar')->title(__('avatar'))->className('text-center'),
            Column::computed('createdByUser')->title(__('created by'))->className('text-center'),
            Column::computed('created_at')->title(__('created_at'))->className('text-center'),
        ];
    }
}
