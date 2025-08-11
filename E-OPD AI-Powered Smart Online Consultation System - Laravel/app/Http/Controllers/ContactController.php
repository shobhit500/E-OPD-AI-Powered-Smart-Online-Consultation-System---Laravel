<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        $obect = new Contact();
        $obect->name = $validated['name'];
        $obect->email = $validated['email'];
        $obect->message = $validated['message'];
        $obect->save();
        return redirect()->back()->with('success', 'We have received your message and will get back to you shortly.');
    }
}
