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
                            @error('country_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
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
                    @error('photos')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('photos.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('photo_visibility')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('photo_visibility.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                    <div class="row g-2 align-items-end photo-row mb-2">
                        <div class="col-md-3">
                            <input type="file" name="photos[]" class="form-control-custom" accept="image/*">
                        </div>

                        <div class="col-md-3">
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
                    @error('institute_name')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('institute_name.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('exam_title')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('exam_title.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('subject')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('subject.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('result')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('result.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                    @php
                        $oldEducation = old('institute_name', ['']);
                    @endphp

                    @foreach ($oldEducation as $i => $institute)
                        <div class="row g-2 align-items-end education-row mb-2">

                            <div class="col-md-3">
                                <input type="text" name="institute_name[]" class="form-control-custom"
                                    placeholder="Institute Name" value="{{ $institute }}" required>
                            </div>

                            <div class="col-md-3">
                                <input type="text" name="exam_title[]" class="form-control-custom"
                                    placeholder="Exam Title" value="{{ old('exam_title.' . $i) }}" required>
                            </div>

                            <div class="col-md-2">
                                <input type="text" name="subject[]" class="form-control-custom" placeholder="Subject"
                                    value="{{ old('subject.' . $i) }}" required>
                            </div>

                            <div class="col-md-2">
                                <input type="text" name="result[]" class="form-control-custom" placeholder="Result"
                                    value="{{ old('result.' . $i) }}" required>
                            </div>

                            @if ($i > 0)
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger btn-sm remove-education">
                                        Remove
                                    </button>
                                </div>
                            @endif

                        </div>
                    @endforeach

                </div>

                <button type="button" id="addEducation" class="btn btn-success btn-sm mt-1">
                    + Add Education
                </button>
                <small class="text-muted d-block mt-1">Maximum 5 education.</small>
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

            // ==========================================
            // HELPER FUNCTIONS
            // ==========================================

            function createOption(value, text) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = text;
                return option;
            }

            async function loadDropdown(url, dropdown, placeholder, errorMessage) {

                dropdown.innerHTML = '<option value="">Loading...</option>';
                dropdown.disabled = true;

                try {
                    const response = await fetch(url);

                    if (!response.ok) {
                        throw new Error(`HTTP error: ${response.status}`);
                    }

                    const data = await response.json();

                    dropdown.innerHTML = '';
                    dropdown.appendChild(createOption('', placeholder));

                    data.forEach(item => {
                        dropdown.appendChild(createOption(item.id, item.name));
                    });

                    dropdown.disabled = false;

                } catch (error) {
                    dropdown.innerHTML = '';
                    dropdown.appendChild(createOption('', errorMessage));
                    console.error(error);
                }
            }


            // ==========================================
            // PHOTOS
            // ==========================================

            const photoContainer = document.getElementById('photoContainer');
            const addPhoto = document.getElementById('addPhoto');

            function updatePhotoValidation() {

                const photoInputs = photoContainer.querySelectorAll('input[type="file"]');

                const hasPhoto = Array.from(photoInputs).some(input => input.files.length > 0);

                // At least one photo must be selected
                photoInputs.forEach(input => {
                    input.required = !hasPhoto;
                });

                // Maximum 3 photo inputs
                addPhoto.disabled = photoInputs.length >= 3;
            }

            addPhoto.addEventListener('click', function() {

                if (photoContainer.querySelectorAll('.photo-row').length >= 3) {
                    alert('Maximum 3 photos allowed.');
                    return;
                }

                photoContainer.insertAdjacentHTML('beforeend', `
        <div class="row g-2 align-items-end photo-row mb-2">
            <div class="col-md-3">
                <input type="file" name="photos[]" class="form-control-custom" accept="image/*">
            </div>
            <div class="col-md-3">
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

                updatePhotoValidation();
            });

            photoContainer.addEventListener('change', function(e) {
                if (e.target.matches('input[type="file"]')) {
                    updatePhotoValidation();
                }
            });

            photoContainer.addEventListener('click', function(e) {
                if (e.target.closest('.remove-photo')) {
                    e.target.closest('.photo-row').remove();
                    updatePhotoValidation();
                }
            });

            // Initial validation
            updatePhotoValidation();


            // ==========================================
            // EDUCATION
            // ==========================================

            const educationContainer = document.getElementById('educationContainer');
            const addEducation = document.getElementById('addEducation');

            function updateEducationValidation() {

                const educationRows = educationContainer.querySelectorAll('.education-row');

                educationRows.forEach(row => {

                    const inputs = row.querySelectorAll('input');

                    const isComplete = Array.from(inputs).every(input => input.value.trim() !== '');

                    inputs.forEach(input => {
                        input.required = !isComplete;
                    });
                });
            }

            function updateEducationButton() {
                addEducation.disabled =
                    educationContainer.querySelectorAll('.education-row').length >= 5;
            }

            addEducation.addEventListener('click', function() {

                if (educationContainer.querySelectorAll('.education-row').length >= 5) {
                    alert('Maximum 5 education records allowed.');
                    return;
                }

                educationContainer.insertAdjacentHTML('beforeend', `
        <div class="row g-2 align-items-end education-row mb-2">

            <div class="col-md-3">
                <input type="text" name="institute_name[]" class="form-control-custom"
                    placeholder="Institute Name">
            </div>

            <div class="col-md-3">
                <input type="text" name="exam_title[]" class="form-control-custom"
                    placeholder="Exam Title">
            </div>

            <div class="col-md-2">
                <input type="text" name="subject[]" class="form-control-custom"
                    placeholder="Subject">
            </div>

            <div class="col-md-2">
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

                updateEducationValidation();
                updateEducationButton();
            });

            educationContainer.addEventListener('input', function(e) {
                if (e.target.matches('input')) {
                    updateEducationValidation();
                }
            });

            educationContainer.addEventListener('click', function(e) {

                if (e.target.closest('.remove-education')) {
                    e.target.closest('.education-row').remove();
                    updateEducationValidation();
                    updateEducationButton();
                }
            });

            updateEducationValidation();
            updateEducationButton();

            // ==========================================
            // RELIGION & SECT
            // ==========================================

            const religionDropdown = document.getElementById('religion_id');
            const sectDropdown = document.getElementById('sect_id');

            religionDropdown.addEventListener('change', function() {

                const religionId = this.value;

                if (!religionId) {
                    sectDropdown.innerHTML = '';
                    sectDropdown.appendChild(createOption('', 'Select Religion First'));
                    sectDropdown.disabled = true;
                    return;
                }

                loadDropdown(
                    `/get-sects/${religionId}`,
                    sectDropdown,
                    'Select Sect',
                    'Unable to load sects'
                );
            });


            // ==========================================
            // COUNTRY & DIVISION & DISTRICT
            // ==========================================

            const countryDropdown = document.getElementById('country_id');
            const divisionDropdown = document.getElementById('division_id');
            const districtDropdown = document.getElementById('district_id');

            countryDropdown.addEventListener('change', function() {

                const countryId = this.value;

                // Reset dependent dropdowns
                divisionDropdown.innerHTML = '';
                divisionDropdown.appendChild(createOption('', 'Select Country First'));

                districtDropdown.innerHTML = '';
                districtDropdown.appendChild(createOption('', 'Select Division First'));

                divisionDropdown.disabled = true;
                districtDropdown.disabled = true;

                if (!countryId) return;

                loadDropdown(
                    "{{ route('profiles.getDivisions', ':id') }}".replace(':id', countryId),
                    divisionDropdown,
                    'Select Division',
                    'Unable to load divisions'
                );
            });


            divisionDropdown.addEventListener('change', function() {

                const divisionId = this.value;

                districtDropdown.innerHTML = '';
                districtDropdown.appendChild(createOption('', 'Select Division First'));
                districtDropdown.disabled = true;

                if (!divisionId) return;

                loadDropdown(
                    "{{ route('profiles.getDistricts', ':id') }}".replace(':id', divisionId),
                    districtDropdown,
                    'Select District',
                    'Unable to load districts'
                );
            });

        });
    </script>
@endsection
