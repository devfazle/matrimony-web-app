@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Religion Edit</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Country</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Update</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Country</h5>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('countries.update', $country) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Text input -->
                    <div class="mb-3">
                        <label for="religionName" class="form-label-custom">Name</label>
                        <input type="text" name="name" value="{{ old('name', $country->name) }}"
                            class="form-control-custom" id="religionName" placeholder="Enter religionname">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Custom dropdown select -->
                    <div class="mb-3">
                        <label for="religionStatus" class="form-label-custom">Status</label>
                        <select name="status" class="form-select-custom" id="religionStatus">
                            <option value="" selected disabled @selected(old('status', null) === null)>Choose religion status...
                            </option>
                            <option value="1" @selected(old('status', $country->status) == true)>Active</option>
                            <option value="0" @selected(old('status', $country->status) == false)>Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3 d-flex gap-2">
                        <button type="submit" class="btn-custom btn-custom-primary">Save</button>
                        <a href="{{ route('countries.index') }}" class="btn-custom btn-custom-secondary" type="button">Go Back</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
