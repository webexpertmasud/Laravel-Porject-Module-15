<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    // Show the contact form
    public function index()
    {
        return view('templates.contact');
    }

    // Handle form submission
    public function submit(Request $request)
    {
        // Validate form input including optional file
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->only('name', 'email', 'phone', 'message');

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('uploads', 'public');
            $data['attachment'] = $filePath;
        }

        // Store form data in session
        $request->session()->put('contact', $data);

        // Flash success message
        $request->session()->flash('success', 'Your message has been submitted!');

        // Set a cookie if file was uploaded
        $response = redirect()->route('contact.confirmation');
        if (isset($data['attachment'])) {
            $response->withCookie(cookie('file_uploaded', true, 60)); // 60 minutes
        }

        return $response;
    }

    // Show confirmation page
    public function confirmation(Request $request)
    {
        $contact = $request->session()->get('contact');
        return view('templates.contact_confirmation', compact('contact'));
    }
}
