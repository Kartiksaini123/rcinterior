<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectExecutionTerm;

class ProjectExecutionTermController extends Controller
{
    public function index()
    {
        $term = ProjectExecutionTerm::first();
        return view('backend.terms.project-execution', compact('term'));
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'title',
            'heading1', 'subheading1',
            'heading2', 'subheading2',
            'heading3', 'subheading3',
            'heading4', 'subheading4',
        ]);

        $term = ProjectExecutionTerm::first();

        if ($term) {
            $term->update($data);
        } else {
            ProjectExecutionTerm::create($data);
        }

        return redirect()->back()->with('success', 'Project Execution Terms saved successfully.');
    }
}
