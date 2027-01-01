@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Division View</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Division</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Division Create</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Division</h5>
                <div class="table-responsive">
                    <table class="table-custom">
                        <tr>
                            <td>Name:</td>
                            <td>{{ $division->name }}</td>
                        </tr>
                        <tr>
                            <td>Country:</td>
                            <td>{{ $division->country->name }}</td>
                        </tr>

                        <tr>
                            <td>Slug:</td>
                            <td>{{ $division->slug }}</td>
                        </tr>

                        <tr>
                            <td>Status:</td>
                            <td><span
                                    class="badge-table {{ $division->status ? 'success' : 'failed' }}">{{ $division->status ? 'Active' : 'Inactive' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <a href="{{ route('divisions.index') }}" class="btn-custom btn-custom-secondary" type="button">Go Back</a>
        </div>



    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
