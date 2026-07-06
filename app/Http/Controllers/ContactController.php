<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('public.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'nullable|string|max:100',
            'email'     => 'required|email|max:150',
            'telephone' => 'required|string|max:20',
            'message'   => 'required|string|min:10|max:2000',
        ], [
            'nom.required'       => 'Le nom est obligatoire.',
            'email.required'     => "L'email est obligatoire.",
            'email.email'        => "L'adresse email n'est pas valide.",
            'telephone.required' => 'Le téléphone est obligatoire.',
            'message.required'   => 'Le message est obligatoire.',
            'message.min'        => 'Le message doit contenir au moins 10 caractères.',
        ]);

        Message::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Votre message a bien été envoyé. Nous vous répondrons sous 24h.');
    }
}