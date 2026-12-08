<?php

namespace App\Http\Controllers;

use App\Models\Caste;
use App\Models\Religion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CasteController extends Controller
{
    public function index()
    {
        $castes = Caste::with('religion:id,name')->latest()->paginate(10);
        return view('admin.caste.index-caste', compact('castes'));
    }

    public function create()
    {
        $religions = Religion::select('id', 'name')->where('status', 1)->get();
        return view('admin.caste.create-caste', compact('religions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:castes,name',
            'religion_id' => 'required|exists:religions,id',
            'status' => 'required|boolean',
        ]);

        Caste::create([
            'name'   => $request->name,
            'religion_id'   => $request->religion_id,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('castes.index')
            ->with('success', 'Created successfully.');
    }

    public function show(Caste $caste)
    {
        return view('admin.caste.view-caste', compact('caste'));
    }

    public function edit(Caste $caste)
    {
        $religions = Religion::select('id', 'name')->where('status', 1)->get();
        return view('admin.caste.edit-caste', compact('caste', 'religions'));
    }

    public function update(Request $request, Caste $caste)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:castes,name,' . $caste->id,
            'religion_id' => 'required|exists:religions,id',
            'status' => 'required|boolean',
        ]);

        $caste->update([
            'name'   => $request->name,
            'religion_id' => $request->religion_id,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('castes.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(Caste $caste)
    {
        $caste->delete();

        return redirect()->route('castes.index')
            ->with('success', 'Deleted successfully.');
    }
}
