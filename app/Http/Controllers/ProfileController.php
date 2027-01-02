<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Gender;
use App\Models\Religion;
use App\Models\Sect;
use App\Models\MotherTongue;
use App\Models\MaritalStatus;
use App\Models\Country;
use App\Models\Division;
use App\Models\District;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::with([
            'gender',
            'maritalStatus',
            'religion',
            'sect',
            'motherTongue',
            'country',
            'division',
            'district',
            'photos',
            'educations',
        ])
            ->where('user_id', Auth::id())
            ->first();

        return view('admin.profile.index-profile', compact('profile'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('admin.profile.create-profile');

        // One profile per user
        if (auth()->user()->profile) {
            return redirect()->route('profiles.index');
        }

        $genders = Gender::all();
        $religions = Religion::all();
        $sects = Sect::all();
        $motherTongues = MotherTongue::all();
        $maritalStatuses = MaritalStatus::all();
        $countries = Country::all();
        $divisions = Division::all();
        $districts = District::all();

        return view('admin.profile.create-profile', compact(
            'genders',
            'religions',
            'sects',
            'motherTongues',
            'maritalStatuses',
            'countries',
            'divisions',
            'districts'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        // 1. Validate form data
        $validated = $request->validate([

            // Basic Information
            'full_name' => 'required|string|max:100',
            'date_of_birth' => 'required|date|before:today',
            'gender_id' => 'required|exists:genders,id',
            'marital_status_id' => 'required|exists:marital_statuses,id',
            'height' => 'nullable|numeric|min:1|max:300',
            'mother_tongue_id' => 'nullable|exists:mother_tongues,id',

            // Religious Information
            'religion_id' => 'nullable|exists:religions,id',
            'sect_id' => 'nullable|exists:sects,id',

            // Professional Information
            'occupation' => 'nullable|string|max:100',
            'company_name' => 'nullable|string|max:100',
            'annual_income' => 'nullable|numeric|min:0',

            // Contact Information
            'guardian_number' => 'nullable|string|max:20',
            'emergency_contact_number' => 'nullable|string|max:20',

            // Address Information
            'country_id' => 'nullable|exists:countries,id',
            'division_id' => 'nullable|exists:divisions,id',
            'district_id' => 'nullable|exists:districts,id',
            'upazila_or_thana' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'about_me' => 'nullable|string',

            // Photos
            'photos' => 'nullable|array|max:3',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'photo_visibility' => 'nullable|array',
            'photo_visibility.*' => 'required|in:public,private,hidden',

            // Education
            'institute_name' => 'nullable|array',
            'institute_name.*' => 'nullable|string|max:150',
            'subject' => 'nullable|array',
            'subject.*' => 'nullable|string|max:100',
            'result' => 'nullable|array',
            'result.*' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request, $validated) {

            // 2. Create Profile
            $profile = Profile::create([

                'user_id' => Auth::id(),

                // Basic Information
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender_id' => $validated['gender_id'],
                'marital_status_id' => $validated['marital_status_id'],
                'height' => $validated['height'] ?? null,
                'mother_tongue_id' => $validated['mother_tongue_id'] ?? null,

                // Religious Information
                'religion_id' => $validated['religion_id'] ?? null,
                'sect_id' => $validated['sect_id'] ?? null,

                // Professional Information
                'occupation' => $validated['occupation'] ?? null,
                'company_name' => $validated['company_name'] ?? null,
                'annual_income' => $validated['annual_income'] ?? null,

                // Contact Information
                'guardian_number' => $validated['guardian_number'] ?? null,
                'emergency_contact_number' => $validated['emergency_contact_number'] ?? null,

                // Address Information
                'country_id' => $validated['country_id'] ?? null,
                'division_id' => $validated['division_id'] ?? null,
                'district_id' => $validated['district_id'] ?? null,
                'upazila_or_thana' => $validated['upazila_or_thana'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'present_address' => $validated['present_address'] ?? null,
                'permanent_address' => $validated['permanent_address'] ?? null,

                'about_me' => $validated['about_me'] ?? null,
            ]);


            // 3. Save Photos
            if ($request->hasFile('photos')) {

                foreach ($request->file('photos') as $key => $photo) {

                    if (!$photo) {
                        continue;
                    }

                    $path = $photo->store('profiles/photos', 'public');

                    $profile->photos()->create([
                        'photo_url' => $path,
                        'upload_date' => now(),
                        'is_verified' => false,
                        'visibility' => $request->input("photo_visibility.$key", 'public'),
                    ]);
                }
            }


            // 4. Save Education
            if ($request->filled('institute_name')) {

                foreach ($request->institute_name as $key => $institute) {

                    if (empty($institute)) {
                        continue;
                    }

                    $profile->educations()->create([
                        'institute_name' => $institute,
                        'subject' => $request->subject[$key] ?? null,
                        'result' => $request->result[$key] ?? null,
                    ]);
                }
            }
        });

        return redirect()
            ->route('profiles.index')
            ->with('success', 'Profile created successfully!');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $profile = Profile::with([
            'photos',
            'educations'
        ])->findOrFail($id);

        // Make sure the profile belongs to the logged-in user
        if ($profile->user_id !== Auth::id()) {
            abort(403);
        }

        $genders = Gender::all();
        $religions = Religion::all();
        $sects = Sect::all();
        $motherTongues = MotherTongue::all();
        $maritalStatuses = MaritalStatus::all();
        $countries = Country::all();
        $divisions = Division::all();
        $districts = District::all();

        return view('admin.profile.edit-profile', compact(
            'profile',
            'genders',
            'religions',
            'sects',
            'motherTongues',
            'maritalStatuses',
            'countries',
            'divisions',
            'districts'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $profile = Profile::findOrFail($id);

    //     // Check ownership
    //     if ($profile->user_id !== Auth::id()) {
    //         abort(403);
    //     }

    //     // 1. Validate
    //     $validated = $request->validate([

    //         // Basic Information
    //         'full_name' => 'required|string|max:100',
    //         'date_of_birth' => 'required|date|before:today',
    //         'gender_id' => 'required|exists:genders,id',
    //         'marital_status_id' => 'required|exists:marital_statuses,id',
    //         'height' => 'nullable|numeric|min:1|max:300',
    //         'mother_tongue_id' => 'nullable|exists:mother_tongues,id',

    //         // Religious Information
    //         'religion_id' => 'nullable|exists:religions,id',
    //         'sect_id' => 'nullable|exists:sects,id',

    //         // Professional Information
    //         'occupation' => 'nullable|string|max:100',
    //         'company_name' => 'nullable|string|max:100',
    //         'annual_income' => 'nullable|numeric|min:0',

    //         // Contact Information
    //         'guardian_number' => 'nullable|string|max:20',
    //         'emergency_contact_number' => 'nullable|string|max:20',

    //         // Address Information
    //         'country_id' => 'nullable|exists:countries,id',
    //         'division_id' => 'nullable|exists:divisions,id',
    //         'district_id' => 'nullable|exists:districts,id',
    //         'upazila_or_thana' => 'nullable|string|max:100',
    //         'postal_code' => 'nullable|string|max:20',
    //         'present_address' => 'nullable|string',
    //         'permanent_address' => 'nullable|string',
    //         'about_me' => 'nullable|string',

    //         // Photos
    //         'photos' => 'nullable|array',
    //         'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

    //         'photo_visibility' => 'nullable|array',
    //         'photo_visibility.*' => 'required|in:public,private,hidden',

    //         'existing_photo_visibility' => 'nullable|array',
    //         'existing_photo_visibility.*' => 'required|in:public,private,hidden',

    //         // Remove Photos
    //         'remove_photos' => 'nullable|array',
    //         'remove_photos.*' => 'integer|exists:photos,id',

    //         // Education
    //         'education_id' => 'nullable|array',
    //         'education_id.*' => 'nullable|integer|exists:education,id',

    //         'institute_name' => 'nullable|array',
    //         'institute_name.*' => 'nullable|string|max:150',

    //         'subject' => 'nullable|array',
    //         'subject.*' => 'nullable|string|max:100',

    //         'result' => 'nullable|array',
    //         'result.*' => 'nullable|string|max:50',
    //     ]);

    //     $photosToDelete = [];

    //     DB::transaction(function () use ($request, $profile, $validated, &$photosToDelete) {

    //         // 2. Update Profile
    //         $profile->update([

    //             // Basic Information
    //             'full_name' => $validated['full_name'],
    //             'date_of_birth' => $validated['date_of_birth'],
    //             'gender_id' => $validated['gender_id'],
    //             'marital_status_id' => $validated['marital_status_id'],
    //             'height' => $validated['height'] ?? null,
    //             'mother_tongue_id' => $validated['mother_tongue_id'] ?? null,

    //             // Religious Information
    //             'religion_id' => $validated['religion_id'] ?? null,
    //             'sect_id' => $validated['sect_id'] ?? null,

    //             // Professional Information
    //             'occupation' => $validated['occupation'] ?? null,
    //             'company_name' => $validated['company_name'] ?? null,
    //             'annual_income' => $validated['annual_income'] ?? null,

    //             // Contact Information
    //             'guardian_number' => $validated['guardian_number'] ?? null,
    //             'emergency_contact_number' => $validated['emergency_contact_number'] ?? null,

    //             // Address Information
    //             'country_id' => $validated['country_id'] ?? null,
    //             'division_id' => $validated['division_id'] ?? null,
    //             'district_id' => $validated['district_id'] ?? null,
    //             'upazila_or_thana' => $validated['upazila_or_thana'] ?? null,
    //             'postal_code' => $validated['postal_code'] ?? null,
    //             'present_address' => $validated['present_address'] ?? null,
    //             'permanent_address' => $validated['permanent_address'] ?? null,

    //             'about_me' => $validated['about_me'] ?? null,
    //         ]);


    //         // 3. Update Existing Photo Visibility
    //         if ($request->filled('existing_photo_visibility')) {

    //             foreach ($request->existing_photo_visibility as $photoId => $visibility) {

    //                 $profile->photos()
    //                     ->where('id', $photoId)
    //                     ->update(['photo_visibility' => $visibility]);
    //             }
    //         }

    //         //4. Remove photos
    //         if (!empty($validated['remove_photos'])) {

    //             $photos = $profile->photos()
    //                 ->whereIn('id', $validated['remove_photos'])
    //                 ->get();

    //             foreach ($photos as $photo) {
    //                 $photosToDelete[] = $photo->getRawOriginal('photo_url');
    //                 $photo->delete();
    //             }
    //         }

    //         // 5. Upload New Photos
    //         if ($request->hasFile('photos')) {

    //             foreach ($request->file('photos') as $key => $photo) {

    //                 if (!$photo) {
    //                     continue;
    //                 }

    //                 // Maximum 3 photos in total
    //                 if ($profile->photos()->count() >= 3) {
    //                     break;
    //                 }

    //                 $path = $photo->store('profiles/photos', 'public');

    //                 $profile->photos()->create([
    //                     'photo_url' => $path,
    //                     'upload_date' => now(),
    //                     'is_verified' => false,
    //                     'visibility' => $request->input("photo_visibility.$key", 'public'),
    //                 ]);
    //             }
    //         }



    //         // 6. Delete Removed Education Records

    //         $submittedEducationIds = collect($request->education_id ?? [])
    //             ->filter()
    //             ->map(fn($id) => (int) $id);

    //         $profile->educations()
    //             ->whereNotIn('id', $submittedEducationIds)
    //             ->delete();


    //         // 7. Update / Create Education

    //         if ($request->filled('institute_name')) {

    //             foreach ($request->institute_name as $key => $institute) {

    //                 if (empty($institute)) {
    //                     continue;
    //                 }

    //                 $educationId = $request->education_id[$key] ?? null;

    //                 if ($educationId) {

    //                     // Update existing education
    //                     $profile->educations()
    //                         ->where('id', $educationId)
    //                         ->update([
    //                             'institute_name' => $institute,
    //                             'subject' => $request->subject[$key] ?? null,
    //                             'result' => $request->result[$key] ?? null,
    //                         ]);
    //                 } else {

    //                     // Create new education
    //                     $profile->educations()->create([
    //                         'institute_name' => $institute,
    //                         'subject' => $request->subject[$key] ?? null,
    //                         'result' => $request->result[$key] ?? null,
    //                     ]);
    //                 }
    //             }
    //         }
    //     });

    //     Storage::disk('public')->delete($photosToDelete);

    //     return redirect()
    //         ->route('profiles.index')
    //         ->with('success', 'Profile updated successfully!');
    // }


    public function update(Request $request, string $id)
    {
        $profile = Profile::findOrFail($id);

        // Check ownership
        abort_if($profile->user_id !== Auth::id(), 403);

        // 1. Validate request
        $validated = $request->validate([

            // Basic Information
            'full_name' => 'required|string|max:100',
            'date_of_birth' => 'required|date|before:today',
            'gender_id' => 'required|exists:genders,id',
            'marital_status_id' => 'required|exists:marital_statuses,id',
            'height' => 'nullable|numeric|min:1|max:300',
            'mother_tongue_id' => 'nullable|exists:mother_tongues,id',

            // Religious Information
            'religion_id' => 'nullable|exists:religions,id',
            'sect_id' => 'nullable|exists:sects,id',

            // Professional Information
            'occupation' => 'nullable|string|max:100',
            'company_name' => 'nullable|string|max:100',
            'annual_income' => 'nullable|numeric|min:0',

            // Contact Information
            'guardian_number' => 'nullable|string|max:20',
            'emergency_contact_number' => 'nullable|string|max:20',

            // Address Information
            'country_id' => 'nullable|exists:countries,id',
            'division_id' => 'nullable|exists:divisions,id',
            'district_id' => 'nullable|exists:districts,id',
            'upazila_or_thana' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'about_me' => 'nullable|string',

            // Photos
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'photo_visibility' => 'nullable|array',
            'photo_visibility.*' => 'required|in:public,private,hidden',

            'existing_photo_visibility' => 'nullable|array',
            'existing_photo_visibility.*' => 'required|in:public,private,hidden',

            'remove_photos' => 'nullable|array',
            'remove_photos.*' => 'integer|exists:photos,id',

            // Education
            'education_id' => 'nullable|array',
            'education_id.*' => 'nullable|integer|exists:education,id',

            'institute_name' => 'nullable|array',
            'institute_name.*' => 'nullable|string|max:150',

            'subject' => 'nullable|array',
            'subject.*' => 'nullable|string|max:100',

            'result' => 'nullable|array',
            'result.*' => 'nullable|string|max:50',
        ]);

        $photosToDelete = [];

        DB::transaction(function () use ($request, $profile, $validated, &$photosToDelete) {

            // 2. Update Profile Information
            $profile->update([
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender_id' => $validated['gender_id'],
                'marital_status_id' => $validated['marital_status_id'],
                'height' => $validated['height'] ?? null,
                'mother_tongue_id' => $validated['mother_tongue_id'] ?? null,

                'religion_id' => $validated['religion_id'] ?? null,
                'sect_id' => $validated['sect_id'] ?? null,

                'occupation' => $validated['occupation'] ?? null,
                'company_name' => $validated['company_name'] ?? null,
                'annual_income' => $validated['annual_income'] ?? null,

                'guardian_number' => $validated['guardian_number'] ?? null,
                'emergency_contact_number' => $validated['emergency_contact_number'] ?? null,

                'country_id' => $validated['country_id'] ?? null,
                'division_id' => $validated['division_id'] ?? null,
                'district_id' => $validated['district_id'] ?? null,
                'upazila_or_thana' => $validated['upazila_or_thana'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'present_address' => $validated['present_address'] ?? null,
                'permanent_address' => $validated['permanent_address'] ?? null,
                'about_me' => $validated['about_me'] ?? null,
            ]);

            // 3. Update Existing Photo Visibility
            if (!empty($validated['existing_photo_visibility'])) {

                foreach ($validated['existing_photo_visibility'] as $photoId => $visibility) {

                    $profile->photos()
                        ->whereKey($photoId)
                        ->update(['photo_visibility' => $visibility]);
                }
            }

            // 4. Remove Selected Photos
            if (!empty($validated['remove_photos'])) {

                $photos = $profile->photos()
                    ->whereIn('id', $validated['remove_photos'])
                    ->get();

                foreach ($photos as $photo) {
                    $photosToDelete[] = $photo->getRawOriginal('photo_url');
                    $photo->delete();
                }
            }

            // 5. Upload New Photos
            if ($request->hasFile('photos')) {

                foreach ($request->file('photos') as $key => $photo) {

                    if (!$photo) {
                        continue;
                    }

                    // Maximum 3 photos per profile
                    if ($profile->photos()->count() >= 3) {
                        break;
                    }

                    $path = $photo->store('profiles/photos', 'public');

                    $profile->photos()->create([
                        'photo_url' => $path,
                        'photo_visibility' => $validated['photo_visibility'][$key] ?? 'public',
                        'upload_date' => now(),
                        'is_verified' => false,
                    ]);
                }
            }

            // 6. Delete Removed Education Records
            $submittedEducationIds = collect($validated['education_id'] ?? [])
                ->filter()
                ->map(fn($id) => (int) $id);

            $profile->educations()
                ->whereNotIn('id', $submittedEducationIds)
                ->delete();

            // 7. Update or Create Education Records
            foreach ($validated['institute_name'] ?? [] as $key => $institute) {

                if (blank($institute)) {
                    continue;
                }

                $educationId = $validated['education_id'][$key] ?? null;

                $profile->educations()->updateOrCreate(
                    ['id' => $educationId],
                    [
                        'institute_name' => $institute,
                        'subject' => $validated['subject'][$key] ?? null,
                        'result' => $validated['result'][$key] ?? null,
                    ]
                );
            }
        });

        // 8. Delete Physical Photo Files After Transaction
        if (!empty($photosToDelete)) {
            Storage::disk('public')->delete($photosToDelete);
        }

        return redirect()
            ->route('profiles.index')
            ->with('success', 'Profile updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getSects(string $religionId)
    {
        $sects = Sect::where('religion_id', $religionId)
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($sects);
    }

    public function getDivisions($countryId)
    {
        $divisions = Division::where('country_id', $countryId)
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($divisions);
    }

    public function getDistricts($divisionId)
    {
        $districts = District::where('division_id', $divisionId)
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($districts);
    }
}
