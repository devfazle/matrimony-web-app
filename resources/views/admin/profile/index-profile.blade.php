
@extends('layouts.app')

@section('content')

<div class="container py-4">

    @if (!$profile)

        <div class="alert alert-info">
            You haven't created your profile yet.
            <a href="{{ route('profiles.create') }}">Create Profile</a>
        </div>

    @else

        <!-- Profile Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>{{ $profile->full_name }}</h3>
                <p class="text-muted mb-0">My Profile</p>
            </div>

            <a href="{{ route('profiles.edit', $profile->id) }}"
               class="btn btn-forest-primary">
                Edit Profile
            </a>
        </div>

        <!-- Basic Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Basic Information</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <strong>Full Name:</strong>
                        {{ $profile->full_name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Date of Birth:</strong>
                        {{ $profile->date_of_birth?->format('d M Y') ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Gender:</strong>
                        {{ $profile->gender?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Marital Status:</strong>
                        {{ $profile->maritalStatus?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Height:</strong>
                        {{ $profile->height ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Religion:</strong>
                        {{ $profile->religion?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Sect:</strong>
                        {{ $profile->sect?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Mother Tongue:</strong>
                        {{ $profile->motherTongue?->name ?? 'N/A' }}
                    </div>

                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Professional Information</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <strong>Occupation:</strong>
                        {{ $profile->occupation ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Company:</strong>
                        {{ $profile->company_name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Annual Income:</strong>
                        {{ $profile->annual_income ?? 'N/A' }}
                    </div>

                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Contact Information</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <strong>Guardian Phone:</strong>
                        {{ $profile->guardian_number ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Emergency Phone:</strong>
                        {{ $profile->emergency_contact_number ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Present Address:</strong>
                        {{ $profile->present_address ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Permanent Address:</strong>
                        {{ $profile->permanent_address ?? 'N/A' }}
                    </div>

                </div>
            </div>
        </div>

        <!-- Location Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Location Information</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <strong>Country:</strong>
                        {{ $profile->country?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Division:</strong>
                        {{ $profile->division?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>District:</strong>
                        {{ $profile->district?->name ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Upazila / Thana:</strong>
                        {{ $profile->upazila_or_thana ?? 'N/A' }}
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Postal Code:</strong>
                        {{ $profile->postal_code ?? 'N/A' }}
                    </div>

                </div>
            </div>
        </div>

        <!-- About Me -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">About Me</h5>
            </div>

            <div class="card-body">
                {{ $profile->about_me ?: 'No information provided.' }}
            </div>
        </div>

        <!-- Photos -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">My Photos</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    @forelse($profile->photos as $photo)

                        <div class="col-md-4 col-6 mb-3">
                            <img
                                src="{{ asset('storage/' . $photo->photo_url) }}"
                                alt="Profile Photo"
                                class="img-fluid rounded"
                                style="width: 100%; height: 200px; object-fit: cover;">

                            <div class="mt-2">
                                <small class="text-muted">
                                    Visibility: {{ ucfirst($photo->photo_visibility) }}
                                </small>
                            </div>
                        </div>

                    @empty

                        <div class="col-12">
                            <p class="text-muted mb-0">No photos uploaded.</p>
                        </div>

                    @endforelse

                </div>
            </div>
        </div>

        <!-- Education -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Education</h5>
            </div>

            <div class="card-body">

                @forelse($profile->educations as $education)

                    <div class="border-bottom pb-3 mb-3">
                        <h6>{{ $education->institute_name }}</h6>

                        <p class="mb-1">
                            <strong>Subject:</strong>
                            {{ $education->subject ?? 'N/A' }}
                        </p>

                        <p class="mb-0">
                            <strong>Result:</strong>
                            {{ $education->result ?? 'N/A' }}
                        </p>
                    </div>

                @empty

                    <p class="text-muted mb-0">
                        No education information added.
                    </p>

                @endforelse

            </div>
        </div>

        <!-- Edit Button -->
        <div class="text-end mb-4">
            <a href="{{ route('profiles.edit', $profile->id) }}"
               class="btn btn-forest-primary">
                Edit My Profile
            </a>
        </div>

    @endif

</div>

@endsection
