<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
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
        $divisions = Division::select('id', 'name')->where('status', 1)->get();
        return view('admin.district.create-district', compact('divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:districts,name',
            'division_id' => 'required|exists:divisions,id',
            'status' => 'required|boolean',
        ]);

        District::create([
            'name'   => $request->name,
            'division_id' => $request->division_id,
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
        $divisions = Division::select('id', 'name')->where('status', 1)->get();
        return view('admin.district.edit-district', compact('district', $divisions));
    }

    public function update(Request $request, District $district)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:districts,name,' . $district->id,
            'division_id' => 'required|exists:divisions,id',
            'status' => 'required|boolean',
        ]);

        $district->update([
            'name'   => $request->name,
            'division_id' => $request->division_id,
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
