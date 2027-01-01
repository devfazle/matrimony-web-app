@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Create Profile</h1>
            <p class="page-subtitle">Create your matrimony profile.</p>
        </div>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('profiles.index') }}" class="text-decoration-none text-muted-green">Home</a>
                </li>
                <li class="breadcrumb-item">Profile</li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>

    <form action="{{ route('profiles.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="row g-4 mb-4">

            {{-- BASIC INFORMATION --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <h5 class="card-title mb-4">Basic Information</h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label-custom">Full Name</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}"
                                class="form-control-custom" placeholder="Enter full name">
                            @error('full_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Date of Birth</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                class="form-control-custom">
                            @error('date_of_birth')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Gender</label>
                            <select name="gender_id" class="form-select-custom">
                                <option value="">Select Gender</option>
                                @foreach ($genders as $gender)
                                    <option value="{{ $gender->id }}" @selected(old('gender_id') == $gender->id)>
                                        {{ $gender->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gender_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Marital Status</label>
                            <select name="marital_status_id" class="form-select-custom">
                                <option value="">Select Marital Status</option>
                                @foreach ($maritalStatuses as $status)
                                    <option value="{{ $status->id }}" @selected(old('marital_status_id') == $status->id)>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('marital_status_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Height (cm)</label>
                            <input type="number" step="0.01" name="height" value="{{ old('height') }}"
                                class="form-control-custom" placeholder="Example: 170">
                            @error('height')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Mother Tongue</label>
                            <select name="mother_tongue_id" class="form-select-custom">
                                <option value="">Select Mother Tongue</option>
                                @foreach ($motherTongues as $tongue)
                                    <option value="{{ $tongue->id }}" @selected(old('mother_tongue_id') == $tongue->id)>
                                        {{ $tongue->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('mother_tongue_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- RELIGIOUS INFORMATION --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <h5 class="card-title mb-4">Religious Information</h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label-custom">Religion</label>

                            <select name="religion_id" id="religion_id" class="form-select-custom">
                                <option value="">Select Religion</option>

                                @foreach ($religions as $religion)
                                    <option value="{{ $religion->id }}">
                                        {{ $religion->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Sect</label>

                            <select name="sect_id" id="sect_id" class="form-select-custom" disabled>
                                <option value="">Select Religion First</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            {{-- PROFESSIONAL INFORMATION --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <h5 class="card-title mb-4">Professional Information</h5>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label-custom">Occupation</label>
                            <input type="text" name="occupation" value="{{ old('occupation') }}"
                                class="form-control-custom" placeholder="Enter occupation">
                            @error('occupation')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-custom">Company Name</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}"
                                class="form-control-custom" placeholder="Enter company name">
                            @error('company_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-custom">Annual Income</label>
                            <input type="number" step="0.01" name="annual_income"
                                value="{{ old('annual_income') }}" class="form-control-custom"
                                placeholder="Enter annual income">
                            @error('annual_income')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- CONTACT INFORMATION --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <h5 class="card-title mb-4">Contact Information</h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label-custom">Guardian Number</label>
                            <input type="text" name="guardian_number" value="{{ old('guardian_number') }}"
                                class="form-control-custom">
                            @error('guardian_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Emergency Contact Number
                            </label>
                            <input type="text" name="emergency_contact_number"
                                value="{{ old('emergency_contact_number') }}" class="form-control-custom">
                            @error('emergency_contact_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- ADDRESS INFORMATION --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <h5 class="card-title mb-4">Address Information</h5>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label-custom">Country</label>
                            <select name="country_id" class="form-select-custom">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-custom">Division</label>
                            <select name="division_id" class="form-select-custom">
                                <option value="">Select Division</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}" @selected(old('division_id') == $division->id)>
                                        {{ $division->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('division_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-custom">District</label>
                            <select name="district_id" class="form-select-custom">
                                <option value="">Select District</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}" @selected(old('district_id') == $district->id)>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('district_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Upazila / Thana</label>
                            <input type="text" name="upazila_or_thana" value="{{ old('upazila_or_thana') }}"
                                class="form-control-custom">
                            @error('upazila_or_thana')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                class="form-control-custom">
                            @error('postal_code')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Present Address</label>
                            <textarea name="present_address" class="form-control-custom" rows="3">{{ old('present_address') }}</textarea>
                            @error('present_address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Permanent Address</label>
                            <textarea name="permanent_address" class="form-control-custom" rows="3">{{ old('permanent_address') }}</textarea>
                            @error('permanent_address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">About Me</label>
                            <textarea name="about_me" class="form-control-custom" rows="4">{{ old('about_me') }}</textarea>
                            @error('about_me')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- PHOTOS --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="card-title mb-1">Profile Photos</h5>
                            <p class="text-muted small mb-0">
                                You can upload maximum 3 photos.
                            </p>
                        </div>

                        <button type="button" class="btn-custom btn-custom-primary" id="addPhoto">
                            + Add Photo
                        </button>
                    </div>

                    <div id="photoContainer">

                        {{-- First Photo --}}
                        <div class="photo-item border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between mb-3">
                                <h6>Photo 1</h6>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label-custom">Choose Photo</label>

                                    <input type="file" name="photos[0]" class="form-control-custom"
                                        accept="image/jpeg,image/png,image/webp">

                                    @error('photos.0')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom">Photo Visibility</label>

                                    <select name="photo_visibility[0]" class="form-select-custom">

                                        <option value="public">Public</option>
                                        <option value="private">Private</option>
                                        <option value="hidden">Hidden</option>

                                    </select>
                                </div>

                            </div>
                        </div>

                    </div>

                    <small class="text-muted" id="photoCount">
                        1 of 3 photos added
                    </small>

                </div>
            </div>

            {{-- EDUCATION --}}
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Education Information</h5>

                        <button type="button" class="btn-custom btn-custom-primary" id="addEducation">
                            + Add Education
                        </button>
                    </div>

                    <div id="educationContainer">

                        @php
                            $oldEducations = old('educations', [
                                ['institute_name' => '', 'subject' => '', 'result' => ''],
                            ]);
                        @endphp

                        @foreach ($oldEducations as $index => $education)
                            <div class="education-item border rounded p-3 mb-3">

                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Education {{ $loop->iteration }}</h6>

                                    @if (!$loop->first)
                                        <button type="button" class="btn btn-sm btn-danger removeEducation">
                                            Remove
                                        </button>
                                    @endif
                                </div>

                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label-custom">
                                            Institute Name
                                        </label>

                                        <input type="text" name="educations[{{ $index }}][institute_name]"
                                            value="{{ $education['institute_name'] ?? '' }}" class="form-control-custom">

                                        @error("educations.$index.institute_name")
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label-custom">
                                            Subject / Degree
                                        </label>

                                        <input type="text" name="educations[{{ $index }}][subject]"
                                            value="{{ $education['subject'] ?? '' }}" class="form-control-custom">

                                        @error("educations.$index.subject")
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label-custom">Result</label>

                                        <input type="text" name="educations[{{ $index }}][result]"
                                            value="{{ $education['result'] ?? '' }}" class="form-control-custom">

                                        @error("educations.$index.result")
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            {{-- BUTTONS --}}
            <div class="col-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-custom btn-custom-primary">
                        Save Profile
                    </button>

                    <a href="{{ route('profiles.index') }}" class="btn-custom btn-custom-secondary">
                        Go Back
                    </a>
                </div>
            </div>

        </div>
    </form>

    {{-- JAVASCRIPT --}}
    <script>
        let educationIndex = {{ count($oldEducations) }};

        document.getElementById('addEducation').addEventListener('click', function() {

            const container = document.getElementById('educationContainer');

            const html = `
            <div class="education-item border rounded p-3 mb-3">

                <div class="d-flex justify-content-between mb-3">
                    <h6>Education ${educationIndex + 1}</h6>

                    <button type="button"
                        class="btn btn-sm btn-danger removeEducation">
                        Remove
                    </button>
                </div>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label-custom">Institute Name</label>
                        <input type="text"
                            name="educations[${educationIndex}][institute_name]"
                            class="form-control-custom">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label-custom">Subject / Degree</label>
                        <input type="text"
                            name="educations[${educationIndex}][subject]"
                            class="form-control-custom">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label-custom">Result</label>
                        <input type="text"
                            name="educations[${educationIndex}][result]"
                            class="form-control-custom">
                    </div>

                </div>
            </div>
        `;

            container.insertAdjacentHTML('beforeend', html);

            educationIndex++;
        });

        document.getElementById('educationContainer').addEventListener('click', function(e) {

            if (e.target.classList.contains('removeEducation')) {
                e.target.closest('.education-item').remove();
            }

        });

        let photoIndex = 1;

        const photoContainer = document.getElementById('photoContainer');
        const addPhotoButton = document.getElementById('addPhoto');
        const photoCount = document.getElementById('photoCount');

        addPhotoButton.addEventListener('click', function() {

            const currentPhotos = photoContainer.querySelectorAll('.photo-item').length;

            if (currentPhotos >= 3) {
                alert('You can upload maximum 3 photos.');
                return;
            }

            const html = `
            <div class="photo-item border rounded p-3 mb-3">

                <div class="d-flex justify-content-between mb-3">
                    <h6>Photo ${photoIndex + 1}</h6>

                    <button type="button"
                        class="btn btn-sm btn-danger removePhoto">
                        Remove
                    </button>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label-custom">Choose Photo</label>

                        <input type="file"
                            name="photos[${photoIndex}]"
                            class="form-control-custom"
                            accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">Photo Visibility</label>

                        <select name="photo_visibility[${photoIndex}]"
                            class="form-select-custom">

                            <option value="public">Public</option>
                            <option value="private">Private</option>
                            <option value="hidden">Hidden</option>

                        </select>
                    </div>

                </div>
            </div>
        `;

            photoContainer.insertAdjacentHTML('beforeend', html);

            photoIndex++;

            updatePhotoCount();
        });

        photoContainer.addEventListener('click', function(e) {

            if (e.target.classList.contains('removePhoto')) {

                e.target.closest('.photo-item').remove();

                updatePhotoCount();
            }

        });

        function updatePhotoCount() {

            const count = photoContainer.querySelectorAll('.photo-item').length;

            photoCount.textContent = count + ' of 3 photos added';

            addPhotoButton.disabled = count >= 3;
        }

        document.getElementById('religion_id').addEventListener('change', function() {

            let religionId = this.value;
            let sectDropdown = document.getElementById('sect_id');

            sectDropdown.innerHTML = '<option value="">Loading...</option>';
            sectDropdown.disabled = true;

            if (!religionId) {
                sectDropdown.innerHTML = '<option value="">Select Religion First</option>';
                return;
            }

            fetch(`/get-sects/${religionId}`)
                .then(response => response.json())
                .then(data => {

                    sectDropdown.innerHTML = '<option value="">Select Sect</option>';

                    data.forEach(sect => {
                        let option = document.createElement('option');

                        option.value = sect.id;
                        option.textContent = sect.name;

                        sectDropdown.appendChild(option);
                    });

                    sectDropdown.disabled = false;
                })
                .catch(error => {
                    sectDropdown.innerHTML = '<option value="">Unable to load sects</option>';
                    console.error(error);
                });
        });
    </script>
@endsection
