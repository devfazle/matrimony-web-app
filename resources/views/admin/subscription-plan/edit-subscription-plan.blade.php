@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Subscription Plan Edit</h1>
        </div>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('subscription-plans.index') }}" class="btn-custom btn-custom-secondary">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="index.html" class="text-decoration-none text-muted-green">Home</a>
                    </li>
                    <li class="breadcrumb-item text-muted-green">Subscription Plan</li>
                    <li class="breadcrumb-item active text-main" aria-current="page">
                        Edit
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Subscription Plan</h5>
                <form action="{{ route('subscription-plans.update', $subscriptionPlan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Text input -->
                    <div class="mb-3">
                        <label for="subscriptionPlanName" class="form-label-custom">Name</label>
                        <input type="text" name="plan_name" value="{{ old('plan_name', $subscriptionPlan->plan_name) }}"
                            class="form-control-custom @error('plan_name') is-invalid-custom @enderror"
                            id="subscriptionPlanName" placeholder="Enter subscriptionPlanname">
                        @error('plan_name')
                            <div class="form-feedback-custom invalid-custom">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="connect" class="form-label-custom">Connect</label>
                        <input name="connect" type="number"
                            class="form-control-custom @error('connect') is-invalid @enderror" id="connect"
                            value="{{ old('connect', $subscriptionPlan->connect) }}">
                        @error('connect')
                            <div class="invalid-feedback-custom d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label-custom">Price</label>
                        <input name="price" type="number" step="0.01" min="0"
                            class="form-control-custom @error('price') is-invalid @enderror" id="price"
                            value="{{ old('price', $subscriptionPlan->price) }}" placeholder="e.g. 786.00">
                        @error('price')
                            <div class="invalid-feedback-custom d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="duration-days" class="form-label-custom">Duration Days</label>
                        <input name="duration_days" type="number"
                            class="form-control-custom @error('duration_days') is-invalid @enderror" id="duration-days"
                            value="{{ old('duration_days', $subscriptionPlan->duration_days) }}">
                        @error('duration_days')
                            <div class="invalid-feedback-custom d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="features" class="form-label-custom">Features</label>
                        <textarea name="features" class="form-control-custom @error('features') is-invalid @enderror" id="features"
                            rows="4" placeholder="Enter subscription plan features...">{{ old('features', $subscriptionPlan->features) }}</textarea>
                        @error('features')
                            <div class="invalid-feedback-custom d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn-custom btn-custom-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>



    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
