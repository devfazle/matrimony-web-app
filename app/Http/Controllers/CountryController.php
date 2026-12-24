<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::latest()->paginate(10);
        return view('admin.country.index-country', compact('countries'));
    }

    public function create()
    {
        return view('admin.country.create-country');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
        ]);

        Country::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('countries.index')
            ->with('success', 'Created successfully.');
    }

    public function show(Country $country)
    {
        return view('admin.country.view-country', compact('country'));
    }

    public function edit(Country $country)
    {
        return view('admin.country.edit-country', compact('country'));
    }

    public function update(Request $request, Country $country)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,' . $country->id,
        ]);

        $country->update([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('countries.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(Country $country)
    {
        $country->delete();
        
        return redirect()->route('countries.index')
            ->with('success', 'Deleted successfully.');
    }
}
