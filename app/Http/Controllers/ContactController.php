<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom'     => 'required|string|max:255',
            'email'   => 'required|email',
            'sujet'   => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Hna momkin tzid send email f l'avenir
        // Mail::to('contact@educonnect.com')->send(new ContactMail($request->all()));

        return back()->with('success', 'Message envoyé avec succès ! Nous vous répondrons bientôt.');
    }
}