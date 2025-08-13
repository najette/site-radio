<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $contactData = $request->only(['name', 'email', 'subject', 'message']);

        // Envoi de l'email
        Mail::to('najetteboukholda@gmail.com')->send(new ContactMessageMail($contactData));

        return back()->with('success', 'Votre message a été envoyé avec succès.');
    }
}
