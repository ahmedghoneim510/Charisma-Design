@extends('components.dashboard.layouts.master')
@section('title')
    {{__('dashboard.add-point-price')}}
@endsection
<!-- BEGIN: Content-->
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <x-dashboard.layouts.breadcrumb now="{{__('customer-service')}}">
                <li class="breadcrumb-item"><a href="{{route('admin.settings.index')}}">
                        {{__('customer-service')}}
                    </a></li>
            </x-dashboard.layouts.breadcrumb>
            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('customer-service')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" method="POST" action="{{route('admin.update-customer-service')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="form-group col-sm-6">
                                        <label class="w-100" style="font-size: 15px;"  for="statusArray">{{__('phone')}}
                                            <input name="phone" type="text"   class="form-control" required value="{{$setting->value['phone']}}">
                                            @error('phone')
                                            <span style="font-size: 12px;" class="text-danger">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>
                                    <div class="form-group col-sm-6">
                                        <label class="w-100" style="font-size: 15px;" for="statusArray">{{__('email')}}
                                            <input name="email"  type="text" min="0"  class="form-control" required value="{{$setting->value['email']}}">
                                            @error('email')
                                            <span style="font-size: 12px;" class="text-danger">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary mr-1 mb-1">{{__('dashboard.submit')}}</button>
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
    <script>
        $(document).ready(function () {
            $('.statusArray').select2(
                {
                    placeholder: "{{__('dashboard.choose_status')}}",
                }
            )
        })
    </script>
@endsection
