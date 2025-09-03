<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WarrantyLegalTerm;

class WarrantyLegalTermController extends Controller
{
    public function index()
    {
        $term = WarrantyLegalTerm::first();
        return view('backend.terms.warranty-legal', compact('term'));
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

        $term = WarrantyLegalTerm::first();

        if ($term) {
            $term->update($data);
        } else {
            WarrantyLegalTerm::create($data);
        }

        return redirect()->back()->with('success', 'Warranty & Legal Terms saved successfully.');
    }
}