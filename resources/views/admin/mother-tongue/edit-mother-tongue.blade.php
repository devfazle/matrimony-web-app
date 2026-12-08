@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Mother Tongues Edit</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Mother Tongues</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Update</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->
    <div class="mb-3">
        <a href="{{ route('mother-tongues.index') }}" class="btn-custom btn-custom-secondary" type="button">Go
            Back</a>
    </div>
    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Mother Tongues</h5>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('mother-tongues.update', $motherTongue) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Text input -->
                    <div class="mb-3">
                        <label for="motherTonguesName" class="form-label-custom">Name</label>
                        <input type="text" name="name" value="{{ old('name', $motherTongue->name) }}"
                            class="form-control-custom" id="motherTonguesName" placeholder="Enter motherTonguesName">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Custom dropdown select -->
                    <div class="mb-3">
                        <label for="motherTonguesStatus" class="form-label-custom">Status</label>
                        <select name="status" class="form-select-custom" id="motherTonguesStatus">
                            <option value="" selected disabled @selected(old('status', null) === null)>Choose Mother Tongues
                                status...
                            </option>
                            <option value="1" @selected(old('status', $motherTongue->status) == true)>Active</option>
                            <option value="0" @selected(old('status', $motherTongue->status) == false)>Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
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
