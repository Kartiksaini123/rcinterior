<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FinancialTerm;

class FinancialTermController extends Controller
{
    public function index()
    {
        $term = FinancialTerm::first();
        return view('backend.terms.financial-terms', compact('term'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'heading1' => 'nullable|string|max:255',
            'subheading1' => 'nullable|string|max:255',
            'heading2' => 'nullable|string|max:255',
            'subheading2' => 'nullable|string|max:255',
        ]);

        $term = FinancialTerm::first();

        if ($term) {
            $term->update($request->all());
        } else {
            FinancialTerm::create($request->all());
        }

        return redirect()->back()->with('success', 'Financial Terms saved successfully.');
    }
}