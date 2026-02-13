@extends('components.dashboard.layouts.master')
@section('styles')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        .setting-nav-active{
            background: #F57141;
            color:white;
        }
    </style>
@endsection
@section('title')
{{__("dashboard.edit-link")}}
@endsection
<!-- BEGIN: Content-->
@section('content')
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>

    <div class="content-wrapper">
            <x-dashboard.layouts.breadcrumb now="{{__('dashboard.edit-link')}}">
            </x-dashboard.layouts.breadcrumb>
        <div class="content-header row">
        </div>
        <div class="content-body">


            <div class="row">
                {{-- side nav --}}
                <div class="col-12 bg-white text-center p-2 m-1" style="height: fit-content">
                    <div class="text-center ">
                        <form method="post" action="{{route('admin.update-qr')}}" >
                            @method('PUT')
                            @csrf
                            <div class="form-group col-12">
                                <label for="url1">{{ __('dashboard.Android') }}</label>
                                <input type="text" class="form-control" name="url1" value="{{ $urls[0]->url ?? '' }}">
                            </div>

                            <div class="form-group col-12">
                                <label for="url2">{{ __('dashboard.Ios') }}</label>
                                <input type="text" class="form-control" name="url2" value="{{ $urls[1]->url ?? '' }}">
                            </div>
                            <button class="btn btn-primary" >{{__('dashboard.submit')}}</button>
                        </form>
                    </div>
                </div>
                {{-- setting content --}}
            </div>

        </div>
        @endsection
