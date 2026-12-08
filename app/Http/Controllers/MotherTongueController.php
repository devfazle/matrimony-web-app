<?php

namespace App\Http\Controllers;

use App\Models\MotherTongue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MotherTongueController extends Controller
{
    public function index()
    {
        $motherTongues = MotherTongue::latest()->paginate(10);
        return view('admin.mother-tongue.index-mother-tongue', compact('motherTongues'));
    }

    public function create()
    {
        return view('admin.mother-tongue.create-mother-tongue');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marital_statuses,name',
        ]);

        MotherTongue::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('mother-tongues.index')
            ->with('success', 'Created successfully.');
    }

    public function show(MotherTongue $motherTongue)
    {
        return view('admin.mother-tongue.view-mother-tongue', compact('motherTongue'));
    }

    public function edit(MotherTongue $motherTongue)
    {
        return view('admin.mother-tongue.edit-mother-tongue', compact('motherTongue'));
    }

    public function update(Request $request, MotherTongue $motherTongue)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marital_statuses,name,' . $motherTongue->id,
        ]);

        $motherTongue->update([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('mother-tongues.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(MotherTongue $motherTongue)
    {
        $motherTongue->delete();

        return redirect()->route('mother-tongues.index')
            ->with('success', 'Deleted successfully.');
    }
}
