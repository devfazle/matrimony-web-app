<?php

namespace App\Http\Controllers;

use App\Models\MaritalStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MaritalStatusController extends Controller
{
    public function index()
    {
        $statuses = MaritalStatus::latest()->paginate(10);
        return view('marital-statuses.index', compact('statuses'));
    }

    public function create()
    {
        return view('marital-statuses.create');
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

        return redirect()->route('marital-statuses.index')
            ->with('success', 'Created successfully.');
    }

    public function edit(MaritalStatus $maritalStatus)
    {
        return view('marital-statuses.edit', compact('maritalStatus'));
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
