@extends('components.dashboard.layouts.master')
@section('title')
    {{__('dashboard.dashboard')}}
@endsection
@section('styles')
    @stack('datatableStyles')

@endsection
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <section id="dashboard-analytics">

                </section>
            </div>
        </div>
    </div>


@endsection
