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

                        {{-- Country --}}
                        <div class="col-md-4">
                            <label class="form-label-custom">Country</label>

                            <select name="country_id" id="country_id" class="form-select-custom">
                                <option value="">Select Country</option>

                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        {{-- Division --}}
                        <div class="col-md-4">
                            <label class="form-label-custom">Division</label>

                            <select name="division_id" id="division_id" class="form-select-custom" disabled>
                                <option value="">Select Country First</option>
                            </select>
                        </div>


                        {{-- District --}}
                        <div class="col-md-4">
                            <label class="form-label-custom">District</label>

                            <select name="district_id" id="district_id" class="form-select-custom" disabled>
                                <option value="">Select Division First</option>
                            </select>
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
            <div class="mb-3">
                <label class="form-label-custom">Photos</label>

                <div id="photoContainer">

                    <div class="row g-2 align-items-end photo-row mb-2">
                        <div class="col-md-6">
                            <input type="file" name="photos[]" class="form-control-custom" accept="image/*">
                        </div>

                        <div class="col-md-4">
                            <select name="photo_visibility[]" class="form-select-custom">
                                <option value="public">Public</option>
                                <option value="private">Private</option>
                                <option value="hidden">Hidden</option>
                            </select>
                        </div>

                        {{-- <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-photo">
                                Remove
                            </button>
                        </div> --}}
                    </div>

                </div>

                <button type="button" id="addPhoto" class="btn btn-success btn-sm mt-1">
                    + Add Photo
                </button>
                <small class="text-muted d-block mt-1">Maximum 3 photos.</small>
            </div>

            {{-- EDUCATION --}}
            <div class="mb-3">
                <label class="form-label-custom">Education</label>

                <div id="educationContainer">

                    <div class="row g-2 align-items-end education-row mb-2">

                        <div class="col-md-4">
                            <input type="text" name="institute_name[]" class="form-control-custom"
                                placeholder="Institute Name">
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="subject[]" class="form-control-custom" placeholder="Subject">
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="result[]" class="form-control-custom" placeholder="Result">
                        </div>

                        {{-- <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-education">
                                Remove
                            </button>
                        </div> --}}

                    </div>

                </div>

                <button type="button" id="addEducation" class="btn btn-success btn-sm mt-1">
                    + Add Education
                </button>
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
        document.addEventListener('DOMContentLoaded', function() {

            // Photos
            const photoContainer = document.getElementById('photoContainer');
            const addPhoto = document.getElementById('addPhoto');

            addPhoto.addEventListener('click', function() {

                if (photoContainer.querySelectorAll('.photo-row').length >= 3) {
                    alert('Maximum 3 photos allowed.');
                    return;
                }

                photoContainer.insertAdjacentHTML('beforeend', `
            <div class="row g-2 align-items-end photo-row mb-2">
                <div class="col-md-6">
                    <input type="file" name="photos[]" class="form-control-custom" accept="image/*">
                </div>
                <div class="col-md-4">
                    <select name="photo_visibility[]" class="form-select-custom">
                        <option value="public">Public</option>
                        <option value="private">Private</option>
                        <option value="hidden">Hidden</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-photo">
                        Remove
                    </button>
                </div>
            </div>
        `);

                updatePhotoButton();
            });

            photoContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-photo')) {
                    e.target.closest('.photo-row').remove();
                    updatePhotoButton();
                }
            });

            function updatePhotoButton() {
                addPhoto.disabled = photoContainer.querySelectorAll('.photo-row').length >= 3;
            }


            // Education
            const educationContainer = document.getElementById('educationContainer');
            const addEducation = document.getElementById('addEducation');

            addEducation.addEventListener('click', function() {

                educationContainer.insertAdjacentHTML('beforeend', `
            <div class="row g-2 align-items-end education-row mb-2">
                <div class="col-md-4">
                    <input type="text" name="institute_name[]" class="form-control-custom"
                        placeholder="Institute Name">
                </div>
                <div class="col-md-3">
                    <input type="text" name="subject[]" class="form-control-custom"
                        placeholder="Subject">
                </div>
                <div class="col-md-3">
                    <input type="text" name="result[]" class="form-control-custom"
                        placeholder="Result">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-education">
                        Remove
                    </button>
                </div>
            </div>
        `);
            });

            educationContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-education')) {
                    e.target.closest('.education-row').remove();
                }
            });

        });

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
        document.addEventListener('DOMContentLoaded', function() {

            const countryDropdown = document.getElementById('country_id');
            const divisionDropdown = document.getElementById('division_id');
            const districtDropdown = document.getElementById('district_id');

            // Country changes: load divisions
            countryDropdown.addEventListener('change', function() {

                const countryId = this.value;

                // Reset division and district
                divisionDropdown.innerHTML = '<option value="">Select Division</option>';
                districtDropdown.innerHTML = '<option value="">Select Division First</option>';

                divisionDropdown.disabled = true;
                districtDropdown.disabled = true;

                if (!countryId) {
                    divisionDropdown.innerHTML = '<option value="">Select Country First</option>';
                    return;
                }

                fetch("{{ route('profiles.getDivisions', ':id') }}".replace(':id', countryId))
                    .then(response => response.json())
                    .then(data => {

                        divisionDropdown.innerHTML = '<option value="">Select Division</option>';

                        data.forEach(division => {
                            const option = document.createElement('option');
                            option.value = division.id;
                            option.textContent = division.name;

                            divisionDropdown.appendChild(option);
                        });

                        divisionDropdown.disabled = false;
                    })
                    .catch(error => {
                        divisionDropdown.innerHTML =
                            '<option value="">Unable to load divisions</option>';
                        console.error(error);
                    });
            });


            // Division changes: load districts
            divisionDropdown.addEventListener('change', function() {

                const divisionId = this.value;

                districtDropdown.innerHTML = '<option value="">Select District</option>';
                districtDropdown.disabled = true;

                if (!divisionId) {
                    districtDropdown.innerHTML = '<option value="">Select Division First</option>';
                    return;
                }

                fetch("{{ route('profiles.getDistricts', ':id') }}".replace(':id', divisionId))
                    .then(response => response.json())
                    .then(data => {

                        districtDropdown.innerHTML = '<option value="">Select District</option>';

                        data.forEach(district => {
                            const option = document.createElement('option');
                            option.value = district.id;
                            option.textContent = district.name;

                            districtDropdown.appendChild(option);
                        });

                        districtDropdown.disabled = false;
                    })
                    .catch(error => {
                        districtDropdown.innerHTML =
                            '<option value="">Unable to load districts</option>';
                        console.error(error);
                    });
            });

        });
    </script>
@endsection
