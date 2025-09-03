<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ForceMajeureTerm;

class ForceMajeureTermController extends Controller
{
    public function index()
    {
        $term = ForceMajeureTerm::first();
        return view('backend.terms.force-majeure', compact('term'));
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'title',
            'heading1', 'subheading1',
            'heading2', 'subheading2',
        ]);

        $term = ForceMajeureTerm::first();

        if ($term) {
            $term->update($data);
        } else {
            ForceMajeureTerm::create($data);
        }

        return redirect()->back()->with('success', 'Force Majeure & Agreement Terms saved successfully.');
    }
}