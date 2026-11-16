<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
    public function index()
    {
        return view('pages.contact');
    }


    public function contact()
    {
        $contacts = Contact::latest()->paginate(10); // Paginate with 10 contacts per page
        return view('Admin.contact', compact('contacts'));
    }

    public function store(Request $request)
    {
        \Log::info('Contact form submission received', $request->all());

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        try {
            $contact = Contact::create($validated);

            \Log::info('Contact created successfully', ['id' => $contact->id]);

            return redirect()->route('contact')->with('success', __('ui.contact_sent'));
        } catch (\Exception $e) {
            \Log::error('Failed to create contact', ['error' => $e->getMessage()]);
            return redirect()->route('contact')->with('error', 'Failed to submit contact form. Please try again.');
        }
    }


    public function destroy(Request $request, Contact $contact, $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', __('ui.contact_deleted'));
    }
}
