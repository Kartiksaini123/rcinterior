<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ProjectType;

class ProjectTypeController extends Controller
{
    public function index()
    {
        $types = ProjectType::all();
        return view('backend.projecttype.index', compact('types'));
    }

    public function create()
    {
        return view('backend.projecttype.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        ProjectType::create(['name' => $request->name]);

        return redirect()->route('admin.projecttype.index')
                         ->with('success', 'Project Type added successfully.');
    }

    public function edit(ProjectType $projecttype)
    {
        return view('backend.projecttype.edit', compact('projecttype'));
    }

    public function update(Request $request, ProjectType $projecttype)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $projecttype->update(['name' => $request->name]);

        return redirect()->route('admin.projecttype.index')
                         ->with('success', 'Project Type updated successfully.');
    }

    public function destroy(ProjectType $projecttype)
    {
        $projecttype->delete();
        return redirect()->route('admin.projecttype.index')
                         ->with('success', 'Project Type deleted successfully.');
    }
}