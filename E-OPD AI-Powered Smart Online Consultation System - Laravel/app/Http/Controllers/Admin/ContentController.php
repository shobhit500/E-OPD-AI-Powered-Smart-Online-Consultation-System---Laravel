<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content;

class ContentController extends Controller
{
    public function index()
    {
        $content = Content::first();
        return view('admin.content', compact('content'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'doctor_name' => 'required|string|max:255',
            'doctor_registration_no' => 'required|string|max:255',
            'doctor_qualification' => 'required|string|max:255',
            'doctor_contact' => 'required|string|max:20',
        ]);

        $content = Content::firstOrNew();
        $content->hospital_name = $validated['hospital_name'];
        $content->doctor_name = $validated['doctor_name'];
        $content->doctor_registration_no = $validated['doctor_registration_no'];
        $content->doctor_qualification = $validated['doctor_qualification'];
        $content->doctor_contact = $validated['doctor_contact'];
        $content->save();

        return redirect()->route('admin.content')->with('success', 'Doctor and Hospital details updated successfully.');
    }
}
