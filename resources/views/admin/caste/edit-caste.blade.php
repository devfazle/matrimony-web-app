@extends('layouts.app')

{{-- @section('title', 'Dashboard') --}}

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Caste Edit</h1>
            {{-- <p class="page-subtitle">Premium layout elements, toggle switches, and input decorators.</p> --}}
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Caste</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Update</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->
    <div class="mb-3">
        <a href="{{ route('castes.index') }}" class="btn-custom btn-custom-secondary" type="button">Go
            Back</a>
    </div>
    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">

        <!-- Column 1: Basic controls -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Caste</h5>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('castes.update', $caste) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Text input -->
                    <div class="mb-3">
                        <label for="casteName" class="form-label-custom">Name</label>
                        <input type="text" name="name" value="{{ old('name', $caste->name) }}"
                            class="form-control-custom" id="casteName" placeholder="Enter castename">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="selectDefault" class="form-label-custom">Religion</label>
                        <select name="religion_id" class="form-select-custom" id="selectDefault">
                            <option selected>Select religion...</option>
                            @foreach ($religions as $religion)
                                <option value="{{ $religion->id }}"
                                    {{ old('religion_id', $caste->religion_id) == $religion->id ? 'selected' : '' }}>
                                    {{ $religion->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('religion_id')
                            <div class="form-feedback-custom invalid-custom">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- Custom dropdown select -->
                    <div class="mb-3">
                        <label for="casteStatus" class="form-label-custom">Status</label>
                        <select name="status" class="form-select-custom" id="casteStatus">
                            <option value="" selected disabled @selected(old('status', null) === null)>Choose caste status...
                            </option>
                            <option value="1" @selected(old('status', $caste->status) == true)>Active</option>
                            <option value="0" @selected(old('status', $caste->status) == false)>Inactive</option>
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
