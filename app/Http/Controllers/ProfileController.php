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

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        echo "this is profile index";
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
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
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
}
