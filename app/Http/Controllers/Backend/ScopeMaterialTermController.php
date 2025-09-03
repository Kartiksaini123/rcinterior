<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScopeMaterialTerm;

class ScopeMaterialTermController extends Controller
{
    public function index()
    {
        $term = ScopeMaterialTerm::first();
        return view('backend.terms.scope-materials', compact('term'));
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

        $term = ScopeMaterialTerm::first();

        if ($term) {
            $term->update($data);
        } else {
            ScopeMaterialTerm::create($data);
        }

        return redirect()->back()->with('success', 'Scope & Materials Terms saved successfully.');
    }
}