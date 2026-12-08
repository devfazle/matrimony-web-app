<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Http\Requests\StoreGenderRequest;
use App\Http\Requests\UpdateGenderRequest;

class GenderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $genders = Gender::with('religion:name')->latest()->paginate(10);
        return view('admin.gender.index-gender', compact('genders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.gender.create-gender');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGenderRequest $request)
    {
        Gender::create($request->validated());

        return redirect()->route('genders.index')
            ->with('success', 'Gender created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gender $gender)
    {
        return view('admin.gender.view-gender', compact('gender'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gender $gender)
    {
        return view('admin.gender.edit-gender', compact('gender'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGenderRequest $request, Gender $gender)
    {
        $gender->update($request->validated());

        return redirect()->route('genders.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gender $gender)
    {
        $gender->delete();

        return redirect()->route('genders.index')
            ->with('success', 'Gender deleted successfully!');
    }
}
