@extends('components.dashboard.layouts.master')
@section('styles')
    @stack('datatableStyles')
    <style>
        .gov-option {
            font-weight: bold;
        }
        .city-option {
            margin: 20px; /* Adjust this as needed */
        }
        /* This applies to the Select2 rendered results */
        .select2-results__option.city-option {
            padding-left: 20px !important; /* Ensure padding is applied */
        }
    </style>




@endsection
@section('title')
    {{__('Edit Admin')}}
@endsection
<!-- BEGIN: Content-->
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <x-dashboard.layouts.breadcrumb now="{{__('Edit Admin')}}">
                <li class="breadcrumb-item"><a href="{{route('admin.admins.index')}}">
                        {{__('Admins List')}}
                    </a></li>
            </x-dashboard.layouts.breadcrumb>
            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('dashboard.edit_admins')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" method="POST" action="{{route('admin.admins.update',$admin->id)}}" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="row">
                                    <input type="hidden" name="id" value="{{$admin->id}}">
                                    <div class="form-group col-12 col-md-6">
                                        <label class="w-100" for="name_en">{{__('dashboard.name')}}
                                            <input type="text" class="form-control" name="name" placeholder="{{__('dashboard.name')}}" value="{{$admin->name ?? old('name')}}" />
                                            @error('name')
                                            <span style="font-size: 12px;" class="text-danger">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>


                                    <div class="form-group col-12 col-md-6">
                                        <label class="w-100" for="email">{{__('dashboard.email')}}
                                            <input type="text" class="form-control" name="email" placeholder="{{__('dashboard.email')}}" value="{{$admin->email ?? old('email')}}" />
                                            @error('email')
                                            <span style="font-size: 12px;" class="text-danger">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>
                                    <div class="form-group col-12 col-md-6">
                                        <label class="w-100" for="phone">{{__('dashboard.phone')}}
                                            <input type="number" class="form-control" name="phone" placeholder="{{__('dashboard.phone')}}" value="{{$admin->phone ?? old('phone')}}" />
                                            @error('phone')
                                            <span style="font-size: 12px;" class="text-danger">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>


                                    <div class="form-group col-sm-6">
                                        <label for="status">{{ __('dashboard.status') }}</label>
                                        <select name="status" class="form-control">
                                            <option value="0" {{ old('status', $admin->status) == 0 ? 'selected' : '' }}>
                                                {{ __('dashboard.inactive') }}
                                            </option>
                                            <option value="1" {{ old('status', $admin->status) == 1 ? 'selected' : '' }}>
                                                {{ __('dashboard.active') }}
                                            </option>
                                        </select>

                                        @error('status')
                                        <span class="text-danger" style="font-size: 12px;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-12">
                                        <label class="w-100" for="role">{{__('Role')}}</label>
                                        <select class="form-control" id="role" name="role">
                                            <option>{{__('Select Role')}}</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}" {{ $userRole === $role->name ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                        <span style="font-size: 12px;" class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>





                                    <div class="col-12">
                                    <button type="submit" class="btn btn-primary mr-1 mb-1">{{__('dashboard.edit')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

@endsection
