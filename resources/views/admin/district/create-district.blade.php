@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">District Create</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">District</li>
                <li class="breadcrumb-item active text-main" aria-current="page">District Create</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">District</h5>
                <form action="{{ route('districts.store') }}" method="POST">
                    @csrf
                    <!-- Text input -->
                    <div class="mb-3">
                        <label for="districtName" class="form-label-custom">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control-custom @error('name') is-invalid-custom @enderror" id="districtName"
                            placeholder="Enter districtname">
                        @error('name')
                            <div class="form-feedback-custom invalid-custom">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="selectDefault" class="form-label-custom">Division</label>
                        <select name="division_id" class="form-select-custom" id="selectDefault">
                            <option selected>Select division...</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}">{{ $division->name }}</option>
                            @endforeach
                        </select>
                        @error('division_id')
                            <div class="form-feedback-custom invalid-custom">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- Custom dropdown select -->
                    <div class="mb-3">
                        <label for="districtStatus" class="form-label-custom">Status</label>
                        <select name="status" class="form-select-custom" id="districtStatus">
                            <option value="" disabled @selected(old('status') === null)>Choose district status...
                            </option>
                            <option value="1" @selected(old('status') === '1')>Active</option>
                            <option value="0" @selected(old('status') === '0')>Inactive</option>
                        </select>
                        @error('status')
                            <div class="form-feedback-custom invalid-custom">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3 d-flex gap-2">
                        <button type="submit" class="btn-custom btn-custom-primary">Save</button>
                        <a href="{{ route('districts.index') }}" class="btn-custom btn-custom-secondary" type="button">Go Back</a>
                    </div>
                </form>
            </div>
        </div>



    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
