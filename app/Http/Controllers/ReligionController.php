<?php

namespace App\Http\Controllers;

use App\Models\Religion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReligionController extends Controller
{
    public function index()
    {
        $religions = Religion::latest()->paginate(10);
        return view('admin.religion.index-religion', compact('religions'));
    }

    public function create()
    {
        return view('admin.religion.create-religion');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:religions,name',
        ]);

        Religion::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('religions.index')
            ->with('success', 'Created successfully.');
    }

    public function show(Religion $religion)
    {
        return view('admin.religion.view-religion', compact('religion'));
    }

    public function edit(Religion $religion)
    {
        // print_r($religion);
        return view('admin.religion.edit-religion', compact('religion'));
    }

    public function update(Request $request, Religion $religion)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:religions,name,' . $religion->id,
        ]);

        $religion->update([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('religions.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(Religion $religion)
    {
        $religion->delete();

        return redirect()->route('religiones.index')
            ->with('success', 'Deleted successfully.');
    }
}
