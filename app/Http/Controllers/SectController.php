<?php

namespace App\Http\Controllers;

use App\Models\Sect;
use App\Models\Religion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SectController extends Controller
{
    public function index()
    {
        $sects = Sect::with('religion:id,name')->latest()->paginate(10);
        return view('admin.sect.index-sect', compact('sects'));
    }

    public function create()
    {
        $religions = Religion::select('id', 'name')->where('status', 1)->get();
        return view('admin.sect.create-sect', compact('religions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sects,name',
            'religion_id' => 'required|exists:religions,id',
            'status' => 'required|boolean',
        ]);

        Sect::create([
            'name'   => $request->name,
            'religion_id'   => $request->religion_id,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('sects.index')
            ->with('success', 'Created successfully.');
    }

    public function show(Sect $sect)
    {
        return view('admin.sect.view-sect', compact('sect'));
    }

    public function edit(Sect $sect)
    {
        $religions = Religion::select('id', 'name')->where('status', 1)->get();
        return view('admin.sect.edit-sect', compact('sect', 'religions'));
    }

    public function update(Request $request, Sect $sect)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sects,name,' . $sect->id,
            'religion_id' => 'required|exists:religions,id',
            'status' => 'required|boolean',
        ]);

        $sect->update([
            'name'   => $request->name,
            'religion_id' => $request->religion_id,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('sects.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(Sect $sect)
    {
        $sect->delete();

        return redirect()->route('sects.index')
            ->with('success', 'Deleted successfully.');
    }
}
