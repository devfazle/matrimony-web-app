<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::latest()->paginate(10);
        return view('admin.division.index-division', compact('divisions'));
    }

    public function create()
    {
        $countries = Country::select('id', 'name')->where('status', 1)->get();
        return view('admin.division.create-division', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name',
            'country_id' => 'required|exists:countries,id',
            'status' => 'required|boolean',
        ]);

        Division::create([
            'name'   => $request->name,
            'country_id' => $request->country_id,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('divisions.index')
            ->with('success', 'Created successfully.');
    }

    public function show(Division $division)
    {
        return view('admin.division.view-division', compact('division'));
    }

    public function edit(Division $division)
    {
        $countries = Country::select('id', 'name')->where('status', 1)->get();
        return view('admin.division.edit-division', compact('division', 'countries'));
    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name,' . $division->id,
            'country_id' => 'required|exists:countries,id',
            'status' => 'required|boolean',
        ]);

        $division->update([
            'name'   => $request->name,
            'country_id' => $request->country_id,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('divisions.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(Division $division)
    {
        $division->delete();

        return redirect()->route('divisions.index')
            ->with('success', 'Deleted successfully.');
    }
}
