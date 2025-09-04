<?php

namespace App\Http\Controllers\User;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ContactController extends Controller
{
    
        public function create()
        {
            return view("user.contact");
        }
    public function store(Request $request)
    {

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($request->only(['name', 'email', 'subject', 'message']));

        return back()->with('success', 'Your message has been sent successfully!');
    }


}
