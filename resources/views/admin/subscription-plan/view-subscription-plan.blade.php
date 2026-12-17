@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Subscription Plan Create</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Subscription Plan</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Subscription Plan Create</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Subscription Plan</h5>

                    <a href="{{ route('subscription-plans.index') }}" class="btn-custom btn-custom-secondary">
                        <i class="bi bi-arrow-left"></i> Go Back
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table-custom">
                        <tr>
                            <td>Plan Name:</td>
                            <td>{{ $subscriptionPlan->plan_name }}</td>
                        </tr>
                        <tr>
                            <td>Connect:</td>
                            <td>{{ $subscriptionPlan->connect }}</td>
                        </tr>
                        <tr>
                            <td>Price:</td>
                            <td>{{ $subscriptionPlan->price }}</td>
                        </tr>
                        <tr>
                            <td>Duration Days:</td>
                            <td>{{ $subscriptionPlan->duration_days }}</td>
                        </tr>
                        <tr>
                            <td>Features:</td>
                            <td>{{ $subscriptionPlan->features }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
