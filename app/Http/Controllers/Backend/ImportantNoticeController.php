<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ImportantNotice;

class ImportantNoticeController extends Controller
{
    public function index()
    {
        $notice = ImportantNotice::first();
        return view('backend.important-notice', compact('notice'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['heading', 'subheading']);

        $notice = ImportantNotice::first();

        if ($notice) {
            $notice->update($data);
        } else {
            ImportantNotice::create($data);
        }

        return redirect()->back()->with('success', 'Important Notice saved successfully.');
    }
}
