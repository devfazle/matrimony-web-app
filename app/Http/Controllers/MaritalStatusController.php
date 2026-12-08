<?php

namespace App\Http\Controllers;

use App\Models\MaritalStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MaritalStatusController extends Controller
{
    public function index()
    {
        $marital_statuses = MaritalStatus::latest()->paginate(10);
        // print_r($marital_statuses);
        return view('admin.marital-status.index-marital-status', compact('marital_statuses'));
    }

    public function create()
    {
        return view('admin.marital-status.create-marital-status');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marital_statuses,name',
        ]);

        MaritalStatus::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('admin.marital-status.create-marital-status')
            ->with('success', 'Created successfully.');
    }

    public function show(MaritalStatus $marital_status)
    {
        return view('admin.marital-status.view-marital-status', compact('marital_status'));
    }

    public function edit(MaritalStatus $marital_status)
    {
        return view('admin.marital-status.edit-marital-status', compact('marital_status'));
    }

    public function update(Request $request, MaritalStatus $maritalStatus)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marital_statuses,name,' . $maritalStatus->id,
        ]);

        $maritalStatus->update([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('marital-statuses.index')
            ->with('success', 'Updated successfully.');
    }

    public function destroy(MaritalStatus $maritalStatus)
    {
        $maritalStatus->delete();

        return redirect()->route('marital-statuses.index')
            ->with('success', 'Deleted successfully.');
    }
}
