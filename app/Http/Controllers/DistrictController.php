<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::latest()->paginate(10);
        return view('admin.district.index-district', compact('districts'));
    }

    public function create()
    {
        return view('admin.district.create-district');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:districts,name',
        ]);

        District::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('districts.index')
            ->with('success', 'Created successfully.');
    }

    public function show(District $district)
    {
        return view('admin.district.view-district', compact('district'));
    }

    public function edit(District $district)
    {
        // print_r($district);
        return view('admin.district.edit-district', compact('district'));
    }

    public function update(Request $request, District $district)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:districts,name,' . $district->id,
        ]);

        $district->update([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('districts.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(District $district)
    {
        $district->delete();

        return redirect()->route('districts.index')
            ->with('success', 'Deleted successfully.');
    }
}
