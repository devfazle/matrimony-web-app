@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Marital Status Create</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Marital Status</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Marital Status Create</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Marital Status</h5>
                <div class="table-responsive">
                    <table class="table-custom">
                        <tr>
                            <td>Name:</td>
                            <td>{{ $marital_status->name }}</td>
                        </tr>

                        <tr>
                            <td>Slug:</td>
                            <td>{{ $marital_status->slug }}</td>
                        </tr>

                        <tr>
                            <td>Status:</td>
                            <td><span
                                    class="badge-table {{ $marital_status->status ? 'success' : 'failed' }}">{{ $marital_status->status ? 'Active' : 'Inactive' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <a href="{{ route('marital-statuses.index') }}" class="btn-custom btn-custom-secondary" type="button">Go Back</a>
        </div>



    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
