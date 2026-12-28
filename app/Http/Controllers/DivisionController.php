<?php

namespace App\Http\Controllers;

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
        return view('admin.division.create-division');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name',
        ]);

        Division::create([
            'name'   => $request->name,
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
        return view('admin.division.edit-division', compact('division'));
    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name,' . $division->id,
        ]);

        $division->update([
            'name'   => $request->name,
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
