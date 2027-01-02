 @extends('layouts.app')

 @section('content')
     <div class="page-header">
         <div>
             <h1 class="page-title">Edit Profile</h1>
             <p class="page-subtitle">Update your matrimony profile.</p>
         </div>

         <nav aria-label="breadcrumb">
             <ol class="breadcrumb mb-0">
                 <li class="breadcrumb-item">
                     <a href="{{ route('profiles.index') }}" class="text-decoration-none text-muted-green">Home</a>
                 </li>
                 <li class="breadcrumb-item">Profile</li>
                 <li class="breadcrumb-item active">Edit</li>
             </ol>
         </nav>
     </div>

     <form action="{{ route('profiles.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
         @csrf
         @method('PUT')

         <div class="row g-4 mb-4">

             {{-- BASIC INFORMATION --}}
             <div class="col-12">
                 <div class="card border-light shadow-sm p-4">
                     <h5 class="card-title mb-4">Basic Information</h5>

                     <div class="row g-3">

                         <div class="col-md-6">
                             <label class="form-label-custom">Full Name</label>
                             <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}"
                                 class="form-control-custom" placeholder="Enter full name">
                             @error('full_name')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Date of Birth</label>
                             <input type="date" name="date_of_birth"
                                 value="{{ old('date_of_birth', $profile->date_of_birth?->format('Y-m-d')) }}"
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
                                     <option value="{{ $gender->id }}" @selected(old('gender_id', $profile->gender_id) == $gender->id)>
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
                                     <option value="{{ $status->id }}" @selected(old('marital_status_id', $profile->marital_status_id) == $status->id)>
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
                             <input type="number" step="0.01" name="height"
                                 value="{{ old('height', $profile->height) }}" class="form-control-custom"
                                 placeholder="Example: 170">
                             @error('height')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Mother Tongue</label>
                             <select name="mother_tongue_id" class="form-select-custom">
                                 <option value="">Select Mother Tongue</option>
                                 @foreach ($motherTongues as $tongue)
                                     <option value="{{ $tongue->id }}" @selected(old('mother_tongue_id', $profile->mother_tongue_id) == $tongue->id)>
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
                                     <option value="{{ $religion->id }}" @selected(old('religion_id', $profile->religion_id) == $religion->id)>
                                         {{ $religion->name }}
                                     </option>
                                 @endforeach
                             </select>
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Sect</label>
                             <select name="sect_id" id="sect_id" class="form-select-custom">
                                 <option value="">Select Sect</option>
                                 @foreach ($sects->where('religion_id', old('religion_id', $profile->religion_id)) as $sect)
                                     <option value="{{ $sect->id }}" @selected(old('sect_id', $profile->sect_id) == $sect->id)>
                                         {{ $sect->name }}
                                     </option>
                                 @endforeach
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
                             <input type="text" name="occupation" value="{{ old('occupation', $profile->occupation) }}"
                                 class="form-control-custom" placeholder="Enter occupation">
                             @error('occupation')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-4">
                             <label class="form-label-custom">Company Name</label>
                             <input type="text" name="company_name"
                                 value="{{ old('company_name', $profile->company_name) }}" class="form-control-custom"
                                 placeholder="Enter company name">
                             @error('company_name')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-4">
                             <label class="form-label-custom">Annual Income (in Taka)</label>
                             <input type="number" step="0.01" name="annual_income"
                                 value="{{ old('annual_income', $profile->annual_income) }}" class="form-control-custom"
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
                             <input type="text" name="guardian_number"
                                 value="{{ old('guardian_number', $profile->guardian_number) }}"
                                 class="form-control-custom">
                             @error('guardian_number')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Emergency Contact Number</label>
                             <input type="text" name="emergency_contact_number"
                                 value="{{ old('emergency_contact_number', $profile->emergency_contact_number) }}"
                                 class="form-control-custom">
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
                             <select name="country_id" id="country_id" class="form-select-custom">
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                     <option value="{{ $country->id }}" @selected(old('country_id', $profile->country_id) == $country->id)>
                                         {{ $country->name }}
                                     </option>
                                 @endforeach
                             </select>
                         </div>

                         <div class="col-md-4">
                             <label class="form-label-custom">Division</label>
                             <select name="division_id" id="division_id" class="form-select-custom">
                                 <option value="">Select Division</option>
                                 @foreach ($divisions->where('country_id', old('country_id', $profile->country_id)) as $division)
                                     <option value="{{ $division->id }}" @selected(old('division_id', $profile->division_id) == $division->id)>
                                         {{ $division->name }}
                                     </option>
                                 @endforeach
                             </select>
                         </div>

                         <div class="col-md-4">
                             <label class="form-label-custom">District</label>
                             <select name="district_id" id="district_id" class="form-select-custom">
                                 <option value="">Select District</option>
                                 @foreach ($districts->where('division_id', old('division_id', $profile->division_id)) as $district)
                                     <option value="{{ $district->id }}" @selected(old('district_id', $profile->district_id) == $district->id)>
                                         {{ $district->name }}
                                     </option>
                                 @endforeach
                             </select>
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Upazila / Thana</label>
                             <input type="text" name="upazila_or_thana"
                                 value="{{ old('upazila_or_thana', $profile->upazila_or_thana) }}"
                                 class="form-control-custom">
                             @error('upazila_or_thana')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Postal Code</label>
                             <input type="text" name="postal_code"
                                 value="{{ old('postal_code', $profile->postal_code) }}" class="form-control-custom">
                             @error('postal_code')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Present Address</label>
                             <textarea name="present_address" class="form-control-custom" rows="3">{{ old('present_address', $profile->present_address) }}</textarea>
                             @error('present_address')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6">
                             <label class="form-label-custom">Permanent Address</label>
                             <textarea name="permanent_address" class="form-control-custom" rows="3">{{ old('permanent_address', $profile->permanent_address) }}</textarea>
                             @error('permanent_address')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-12">
                             <label class="form-label-custom">About Me</label>
                             <textarea name="about_me" class="form-control-custom" rows="4">{{ old('about_me', $profile->about_me) }}</textarea>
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
                     <h5 class="card-title mb-3">Photos</h5>

                     <div class="row g-3 mb-3">
                         @forelse ($profile->photos as $photo)
                             <div class="col-md-4 existing-photo">
                                 <div class="border rounded p-2">
                                     <img src="{{ asset('storage/' . $photo->photo_url) }}" alt="Profile photo"
                                         class="img-fluid rounded mb-2"
                                         style="width: 100%; height: 160px; object-fit: cover;">

                                     <label class="form-label-custom">Visibility</label>
                                     <select name="existing_photo_visibility[{{ $photo->id }}]"
                                         class="form-select-custom mb-2">
                                         <option value="public" @selected(old("existing_photo_visibility.{$photo->id}", $photo->photo_visibility) == 'public')>
                                             Public
                                         </option>
                                         <option value="private" @selected(old("existing_photo_visibility.{$photo->id}", $photo->photo_visibility) == 'private')>
                                             Private
                                         </option>
                                         <option value="hidden" @selected(old("existing_photo_visibility.{$photo->id}", $photo->photo_visibility) == 'hidden')>
                                             Hidden
                                         </option>
                                     </select>

                                     {{-- <label class="text-danger small">
                                         <input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}"
                                             class="remove-existing-photo">
                                         Remove this photo
                                     </label> --}}

                                     <div class="form-check-custom">
                                         <input name="remove_photos[]"
                                             class="form-check-input-custom remove-existing-photo" type="checkbox"
                                             value="{{ $photo->id }}">
                                         <label class="form-check-label text-main small" for="check1">Remove this
                                             photo</label>
                                     </div>
                                 </div>
                             </div>
                         @empty
                             <div class="col-12 text-muted">No photos uploaded yet.</div>
                         @endforelse
                     </div>

                     <label class="form-label-custom">Upload New Photos</label>

                     <div id="photoContainer">
                         @if ($profile->photos->count() < 3)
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
                         @endif
                     </div>

                     <div>
                         <button type="button" id="addPhoto" class="btn btn-success btn-sm mt-1">
                             + Add Photo
                         </button>
                     </div>

                     <small class="text-muted d-block mt-1">Maximum 3 photos in total.</small>
                     @error('photos')
                         <div class="text-danger small mt-2">{{ $message }}</div>
                     @enderror

                     @error('photos.*')
                         <div class="text-danger">{{ $message }}</div>
                     @enderror
                 </div>
             </div>

             {{-- EDUCATION --}}
             <div class="col-12">
                 <div class="card border-light shadow-sm p-4">
                     <h5 class="card-title mb-3">Education</h5>

                     <div id="educationContainer">

                         @if (old('institute_name') !== null)
                             @foreach (old('institute_name') as $key => $institute)
                                 <div class="row g-2 align-items-end education-row mb-2">

                                     <input type="hidden" name="education_id[]"
                                         value="{{ old('education_id.' . $key) }}">

                                     <div class="col-md-3">
                                         <input type="text" name="institute_name[]" value="{{ $institute }}"
                                             class="form-control-custom" placeholder="Institute Name">
                                     </div>

                                     <div class="col-md-3">
                                         <input type="text" name="exam_title[]" value="{{ $exam_title }}"
                                             class="form-control-custom" placeholder="Exam Title">
                                     </div>

                                     <div class="col-md-2">
                                         <input type="text" name="subject[]" value="{{ old('subject.' . $key) }}"
                                             class="form-control-custom" placeholder="Subject">
                                     </div>

                                     <div class="col-md-2">
                                         <input type="text" name="result[]" value="{{ old('result.' . $key) }}"
                                             class="form-control-custom" placeholder="Result">
                                     </div>

                                     <div class="col-md-2">
                                         @if ($key !== array_key_first(old('institute_name', [])))
                                             <button type="button" class="btn btn-danger btn-sm remove-education">
                                                 Remove
                                             </button>
                                         @endif
                                     </div>
                                 </div>
                             @endforeach
                         @else
                             @forelse ($profile->educations as $education)
                                 <div class="row g-2 align-items-end education-row mb-2">

                                     <input type="hidden" name="education_id[]" value="{{ $education->id }}">

                                     <div class="col-md-3">
                                         <input type="text" name="institute_name[]"
                                             value="{{ $education->institute_name }}" class="form-control-custom"
                                             placeholder="Institute Name">
                                     </div>

                                     <div class="col-md-3">
                                         <input type="text" name="exam_title[]" value="{{ $education->exam_title }}"
                                             class="form-control-custom" placeholder="Exam Title">
                                     </div>

                                     <div class="col-md-2">
                                         <input type="text" name="subject[]" value="{{ $education->subject }}"
                                             class="form-control-custom" placeholder="Subject">
                                     </div>

                                     <div class="col-md-2">
                                         <input type="text" name="result[]" value="{{ $education->result }}"
                                             class="form-control-custom" placeholder="Result">
                                     </div>

                                     <div class="col-md-2">
                                         @if (!$loop->first)
                                             <button type="button" class="btn btn-danger btn-sm remove-education">
                                                 Remove
                                             </button>
                                         @endif
                                     </div>
                                 </div>
                             @empty
                                 <div class="row g-2 align-items-end education-row mb-2">
                                     <input type="hidden" name="education_id[]" value="">

                                     <div class="col-md-3">
                                         <input type="text" name="institute_name[]" class="form-control-custom"
                                             placeholder="Institute Name">
                                     </div>

                                     <div class="col-md-3">
                                         <input type="text" name="exam_title[]" class="form-control-custom"
                                             placeholder="Institute Name">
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
                             @endforelse
                         @endif

                     </div>
                     <div>
                         <button type="button" id="addEducation" class="btn btn-success btn-sm mt-1">
                             + Add Education
                         </button>
                     </div>
                     @error('institute_name')
                         <div class="text-danger small mt-2">{{ $message }}</div>
                     @enderror
                 </div>
             </div>

             {{-- BUTTONS --}}
             <div class="col-12">
                 <div class="d-flex gap-2">
                     <button type="submit" class="btn-custom btn-custom-primary">
                         Update Profile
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

             // PHOTOS
             const photoContainer = document.getElementById('photoContainer');
             const addPhoto = document.getElementById('addPhoto');

             function updatePhotoButton() {
                 const existingPhotos = document.querySelectorAll('.existing-photo');
                 let activeExisting = 0;

                 existingPhotos.forEach(photo => {
                     const checkbox = photo.querySelector('.remove-existing-photo');

                     if (!checkbox.checked) {
                         activeExisting++;
                     }
                 });

                 const newPhotoRows = photoContainer.querySelectorAll('.photo-row').length;
                 const totalSlots = activeExisting + newPhotoRows;

                 addPhoto.disabled = totalSlots >= 3;
             }

             addPhoto.addEventListener('click', function() {
                 updatePhotoButton();

                 const existingPhotos = document.querySelectorAll('.existing-photo');
                 let activeExisting = 0;

                 existingPhotos.forEach(photo => {
                     if (!photo.querySelector('.remove-existing-photo').checked) {
                         activeExisting++;
                     }
                 });

                 if (activeExisting + photoContainer.querySelectorAll('.photo-row').length >= 3) {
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

                 updatePhotoButton();
             });

             photoContainer.addEventListener('click', function(e) {
                 if (e.target.classList.contains('remove-photo')) {
                     e.target.closest('.photo-row').remove();
                     updatePhotoButton();
                 }
             });

             document.querySelectorAll('.remove-existing-photo').forEach(checkbox => {
                 checkbox.addEventListener('change', updatePhotoButton);
             });

             updatePhotoButton();


             // EDUCATION
             const educationContainer = document.getElementById('educationContainer');
             const addEducation = document.getElementById('addEducation');

             addEducation.addEventListener('click', function() {
                 educationContainer.insertAdjacentHTML('beforeend', `
                    <div class="row g-2 align-items-end education-row mb-2">

                        <input type="hidden" name="education_id[]" value="">

                        <div class="col-md-3">
                            <input type="text" name="institute_name[]"
                                class="form-control-custom" placeholder="Institute Name">
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="exam_title[]"
                                class="form-control-custom" placeholder="Exam Title">
                        </div>

                        <div class="col-md-2">
                            <input type="text" name="subject[]"
                                class="form-control-custom" placeholder="Subject">
                        </div>

                        <div class="col-md-2">
                            <input type="text" name="result[]"
                                class="form-control-custom" placeholder="Result">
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

                     const rows = educationContainer.querySelectorAll('.education-row');
                     const currentRow = e.target.closest('.education-row');

                     // Prevent removing the first education row
                     if (rows[0] === currentRow) {
                         return;
                     }

                     currentRow.remove();
                 }

             });


             // RELIGION AND SECT
             const religionDropdown = document.getElementById('religion_id');
             const sectDropdown = document.getElementById('sect_id');

             religionDropdown.addEventListener('change', function() {
                 const religionId = this.value;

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
                             const option = document.createElement('option');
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


             // COUNTRY, DIVISION AND DISTRICT
             const countryDropdown = document.getElementById('country_id');
             const divisionDropdown = document.getElementById('division_id');
             const districtDropdown = document.getElementById('district_id');

             countryDropdown.addEventListener('change', function() {
                 const countryId = this.value;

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
             // FORM VALIDATION
             const form = photoContainer.closest('form');

             form.addEventListener('submit', function(e) {

                 // Check remaining existing photos
                 let existingPhotos = 0;

                 document.querySelectorAll('.existing-photo').forEach(photo => {
                     const checkbox = photo.querySelector('.remove-existing-photo');

                     if (!checkbox.checked) {
                         existingPhotos++;
                     }
                 });

                 // Check newly selected photos
                 let newPhotos = 0;

                 photoContainer.querySelectorAll('input[type="file"]').forEach(input => {
                     if (input.files.length > 0) {
                         newPhotos++;
                     }
                 });

                 if (existingPhotos + newPhotos < 1) {
                     e.preventDefault();
                     alert('At least one photo is required.');
                     return;
                 }


                 // Check education records
                 let educationCount = 0;

                 educationContainer.querySelectorAll('input[name="institute_name[]"]').forEach(input => {
                     if (input.value.trim() !== '') {
                         educationCount++;
                     }
                 });

                 if (educationCount < 1) {
                     e.preventDefault();
                     alert('At least one education record is required.');
                     return;
                 }

             });
         });
     </script>
 @endsection
