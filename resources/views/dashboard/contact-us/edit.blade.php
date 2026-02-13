@extends('components.dashboard.layouts.master')

@section('title')
    {{ __('Edit Status') }}
@endsection

<!-- BEGIN: Content-->
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <x-dashboard.layouts.breadcrumb now="{{ __('Edit Status') }}">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.contactUs.index') }}">
                        {{ __('Status') }}
                    </a>
                </li>
            </x-dashboard.layouts.breadcrumb>

            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('Edit Status') }}</h4>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" method="POST"
                                  action="{{ route('admin.contactUs.update', $contactUs->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <!-- Name Field -->
                                        <div class="form-group col-12">
                                            <label for="main_category_id">{{ __('Edit Status') }}</label>
                                            <select name="status" id="status" class="form-control">
                                                @foreach ( App\Enum\ContactStatusEnum::toArray() as $key => $status)
                                                    <option value="{{ $key }}" {{ old('status', $contactUs->status) == $key ? 'selected' : '' }}>
                                                        {{ __($status) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('status')
                                            <span class="text-danger" style="font-size: 12px;">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('dashboard.edit') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
