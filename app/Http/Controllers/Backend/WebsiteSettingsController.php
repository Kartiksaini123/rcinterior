<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingsController extends Controller
{
    public function index()
    {
        // Get the first record or null
        $settings = WebsiteSetting::first();

        return view('backend.website-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048',
            'email1' => 'required|email',
            'email2' => 'nullable|email',
            'phone1' => 'required|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'address' => 'required|string|max:1000',
            'registration_number' => 'nullable|string|max:100',
            'footer_text' => 'nullable|string|max:500',
        ]);

        $settings = WebsiteSetting::first();

        if (!$settings) {
            $settings = new WebsiteSetting();
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
    $file = $request->file('logo');
    $filename = time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('logos'), $filename);

            // Save only filename to DB
            $settings->logo = $filename;
        }

        // Update other fields
        $settings->email1 = $request->email1;
        $settings->email2 = $request->email2;
        $settings->phone1 = $request->phone1;
        $settings->phone2 = $request->phone2;
        $settings->address = $request->address;
        $settings->registration_number = $request->registration_number;
        $settings->footer_text = $request->footer_text;

        $settings->save();

        session()->flash('success', 'Website settings updated successfully.');

        return redirect()->route('admin.website-settings.index');
    }
}
