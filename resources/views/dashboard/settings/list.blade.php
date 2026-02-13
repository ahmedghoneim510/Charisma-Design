@extends('components.dashboard.layouts.master')
@section('styles')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        .setting-nav-active {
            background: #F57141;
            color: white;
        }
    </style>
    <style>
        .form-check-input {
            width: 50px;
            height: 25px;
            background-color: #ccc;
            border-radius: 25px;
            transition: background-color 0.3s ease;
            appearance: none; /* Ensure it hides default checkbox styling */
            position: relative;
        }

        .form-check-input:checked {
            background-color: #28a745; /* Green when active */
        }

        .form-check-input:before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .form-check-input:checked:before {
            transform: translateX(24px); /* Move the slider when active */
        }

        .form-check-label {
            margin-left: 10px;
            font-weight: bold;
            color: #343a40;
        }
    </style>

@endsection
@section('title')
    {{__("dashboard.settings")}}
@endsection
<!-- BEGIN: Content-->
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>

        <div class="content-wrapper">
            <x-dashboard.layouts.breadcrumb now="{{__('dashboard.app_settings')}}">
            </x-dashboard.layouts.breadcrumb>
            <div class="content-header row">
            </div>
            <div class="content-body">


                <div class="row">
                    {{-- side nav --}}
                    <div class="col-3 bg-white text-center p-2 m-1" style="height: fit-content">
                        <div class="text-center ">
                            <ul>
                                <p class="p-1 m-1 {{ $page == 'terms' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'terms'])}}"
                                       class="{{ $page == 'terms' ?'setting-nav-active':''}}">
                                        {{__('dashboard.Usage Terms')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'contact-us' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'contact-us'])}}"
                                       class="{{ $page == 'contact-us' ?'setting-nav-active':''}}">
                                        {{__('Contact Us')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'app_links' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'app_links'])}}"
                                       class="{{ $page == 'app_links' ?'setting-nav-active':''}}">
                                        {{__('App Links')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'about-us' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'about-us'])}}"
                                       class="{{ $page == 'about-us' ?'setting-nav-active':''}}">
                                        {{__('About Us')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'about-app' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'about-app'])}}"
                                       class="{{ $page == 'about-app' ?'setting-nav-active':''}}">
                                        {{__('About App')}}
                                    </a>
                                </p>

                                <p class="p-1 m-1 {{ $page == 'customer-reviews' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'customer-reviews'])}}"
                                       class="{{ $page == 'customer-reviews' ?'setting-nav-active':''}}">
                                        {{__('Customer Reviews')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'about-package' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'about-package'])}}"
                                       class="{{ $page == 'about-package' ?'setting-nav-active':''}}">
                                        {{__('About Package')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'privacy' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'privacy'])}}"
                                       class="{{ $page == 'privacy' ?'setting-nav-active':''}}">
                                        {{__('Privacy')}}
                                    </a>
                                </p>
                                <p class="p-1 m-1 {{ $page == 'transfer-number' ?'setting-nav-active':''}}">
                                    <a href="{{route('admin.settings.index',['page'=>'transfer-number'])}}"
                                       class="{{ $page == 'transfer-number' ?'setting-nav-active':''}}">
                                        {{__('Transfer Number')}}
                                    </a>
                                </p>


                            </ul>
                        </div>
                    </div>
                    {{-- setting content --}}
                    <div class="col-8 bg-white p-5 m-1">

                        @foreach ($settings as $setting)
                            @if ($page === 'terms' && $setting->key === 'terms')
                                <!-- Arabic Terms Editor -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title"
                                            style="text-align: right;">{{ __('Usage Terms (Arabic)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageAr"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[ar]" id="TextAreaUsageTermsAr"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for Arabic Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: right;"
                                                lang="ar" dir="rtl">
                                                <div id="editorAr" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['ar'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitArabicForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save Arabic') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- English Terms Editor -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('Usage Terms (English)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageEn"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[en]" id="TextAreaUsageTermsEn"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for English Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: left;"
                                                lang="en" dir="ltr">
                                                <div id="editorEn" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['en'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitEnglishForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save English') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'contact-us' && $setting->key === 'phone')
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('Contact Us') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <div class="form-group">
                                                    <label for="contact_us_phone">{{ __('Phone') }}</label>
                                                    <input type="text" id="contact_us_phone" class="form-control"
                                                           name="phone"
                                                           value="{{ json_decode($setting->value, true)[0] ?? '' }}">
                                                </div>
                                                <button type="submit"
                                                        class="btn btn-primary">{{ __('dashboard.edit') }}</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'app_links' && $setting->key === 'app_links')
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('App links') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                                @csrf
                                                @method('PATCH')
                                                <div class="form-group">
                                                    <label for="android_link">{{ __('App links Android') }}</label>
                                                    <input type="text" id="android_link" class="form-control"
                                                           name="android_link"
                                                           value="{{ old('android_link', json_decode($setting->value, true)['android'] ?? '') }}">
                                                </div>

                                                <div class="form-group">
                                                    <label for="ios_link">{{ __('App link IOS') }}</label>
                                                    <input type="text" id="ios_link" class="form-control"
                                                           name="ios_link"
                                                           value="{{ old('ios_link', json_decode($setting->value, true)['ios'] ?? '') }}">
                                                </div>

                                                <button type="submit" class="btn btn-primary">
                                                    {{ __('Edit') }}
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'about-us' && $setting->key === 'about-us')
                                <!-- Arabic Terms Editor -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title"
                                            style="text-align: right;">{{ __('About Us (Arabic)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageAr"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[ar]" id="TextAreaUsageTermsAr"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for Arabic Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: right;"
                                                lang="ar" dir="rtl">
                                                <div id="editorAr" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['ar'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitArabicForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save Arabic') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- English Terms Editor -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('About Us (English)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageEn"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[en]" id="TextAreaUsageTermsEn"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for English Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: left;"
                                                lang="en" dir="ltr">
                                                <div id="editorEn" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['en'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitEnglishForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save English') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'customer-reviews' && $setting->key === 'customer-reviews')
                                <!-- Arabic Terms Editor -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title"
                                            style="text-align: right;">{{ __('Customer Reviews (Arabic)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageAr"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[ar]" id="TextAreaUsageTermsAr"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for Arabic Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: right;"
                                                lang="ar" dir="rtl">
                                                <div id="editorAr" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['ar'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitArabicForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save Arabic') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- English Terms Editor -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('Customer Reviews (English)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageEn"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[en]" id="TextAreaUsageTermsEn"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for English Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: left;"
                                                lang="en" dir="ltr">
                                                <div id="editorEn" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['en'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitEnglishForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save English') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'about-app' && $setting->key === 'about-app')
                                <!-- Arabic Terms Editor -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title"
                                            style="text-align: right;">{{ __('About App (Arabic)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageAr"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[ar]" id="TextAreaUsageTermsAr"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for Arabic Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: right;"
                                                lang="ar" dir="rtl">
                                                <div id="editorAr" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['ar'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitArabicForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save Arabic') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- English Terms Editor -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('About Us (English)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageEn"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[en]" id="TextAreaUsageTermsEn"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for English Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: left;"
                                                lang="en" dir="ltr">
                                                <div id="editorEn" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['en'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitEnglishForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save English') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'about-package' && $setting->key === 'about-package')
                                <!-- Arabic Terms Editor -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title"
                                            style="text-align: right;">{{ __('About Package (Arabic)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageAr"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[ar]" id="TextAreaUsageTermsAr"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for Arabic Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: right;"
                                                lang="ar" dir="rtl">
                                                <div id="editorAr" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['ar'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitArabicForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save Arabic') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- English Terms Editor -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('About Us (English)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageEn"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[en]" id="TextAreaUsageTermsEn"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for English Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: left;"
                                                lang="en" dir="ltr">
                                                <div id="editorEn" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['en'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitEnglishForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save English') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($page === 'privacy' && $setting->key === 'privacy')
                                <!-- Arabic Terms Editor -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title"
                                            style="text-align: right;">{{ __('Privacy (Arabic)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageAr"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[ar]" id="TextAreaUsageTermsAr"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for Arabic Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: right;"
                                                lang="ar" dir="rtl">
                                                <div id="editorAr" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['ar'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitArabicForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save Arabic') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- English Terms Editor -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('Privacy (English)') }}</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            {{-- Hidden Form --}}
                                            <form class="form form-vertical d-none" id="formUsageTermPageEn"
                                                  method="POST"
                                                  action="{{ route('admin.settings.update', $setting->id) }}"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="form-group col-12">
                                                        <textarea name="content[en]" id="TextAreaUsageTermsEn"
                                                                  class="d-none"></textarea>
                                                    </div>
                                                </div>
                                            </form>

                                            <!-- Quill Editor for English Content -->
                                            <div
                                                style="width: 100%; height: 600px; overflow: auto; margin: auto; text-align: left;"
                                                lang="en" dir="ltr">
                                                <div id="editorEn" contenteditable="true"
                                                     style="border: 1px solid #ddd; padding: 15px; min-height: 100%; background: #fff;">
                                                    {!! json_decode($setting->value, true)['en'] ?? 'نص اختباري' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center mt-3">
                                            <button onclick="submitEnglishForm()" class="btn btn-primary mr-1 mb-1">
                                                {{ __('Save English') }}
                                            </button>
                                        </div>
                                    </div>sfer
                                </div>
                            @endif
                                @if ($page === 'transfer-number' && $setting->key === 'transfer-number')
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">{{ __('Transfer Number') }}</h4>
                                        </div>
                                        <div class="card-content">
                                            <div class="card-body">
                                                <form method="POST"
                                                      action="{{ route('admin.settings.update', $setting->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="form-group">
                                                        <label for="transfer-number">{{ __('Transfer Number') }}</label>
                                                        <input type="text" id="transfer-number" class="form-control"
                                                               name="transfer_number"
                                                               value="{{ json_decode($setting->value, true)[0] ?? '' }}">
                                                    </div>
                                                    <button type="submit"
                                                            class="btn btn-primary">{{ __('dashboard.edit') }}</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                        @endforeach




                        @endsection
                        <!-- END: Content-->
                        @section('script')
                            <!-- Include the Quill library -->
                            <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
                            <script>
                                // Toolbar options
                                var toolbarOptions = [
                                    ['bold', 'italic', 'underline'],        // Toggled buttons
                                    [{'list': 'ordered'}, {'list': 'bullet'}],
                                    [{'header': [1, 2, 3, 4, 5, 6, false]}],
                                    [{'color': []}, {'background': []}],   // Dropdown with defaults from theme
                                    ['clean']                              // Remove formatting button
                                ];

                                // Initialize Quill for Arabic Editor
                                var quillAr = new Quill('#editorAr', {
                                    modules: {
                                        toolbar: toolbarOptions
                                    },
                                    theme: 'snow'
                                });
                                quillAr.format('align', 'right');
                                quillAr.format('direction', 'rtl');

                                // Initialize Quill for English Editor
                                var quillEn = new Quill('#editorEn', {
                                    modules: {
                                        toolbar: toolbarOptions
                                    },
                                    theme: 'snow'
                                });
                                quillEn.format('align', 'left');
                                quillEn.format('direction', 'ltr');

                                // Submit Arabic Form
                                function submitArabicForm() {
                                    document.getElementById('TextAreaUsageTermsAr').value = quillAr.root.innerHTML;
                                    document.getElementById('formUsageTermPageAr').submit();
                                }

                                // Submit English Form
                                function submitEnglishForm() {
                                    document.getElementById('TextAreaUsageTermsEn').value = quillEn.root.innerHTML;
                                    document.getElementById('formUsageTermPageEn').submit();
                                }
                            </script>

@endsection
