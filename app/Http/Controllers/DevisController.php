<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\Service;
use Illuminate\Http\Request;

class DevisController extends Controller
{
    public function index()
    {
        $services = Service::actifs()->get();

        return view('public.devis', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'              => 'required|string|max:150',
            'email'            => 'required|email|max:150',
            'telephone'        => 'required|string|max:20',
            'service_souhaite' => 'required|string|max:100',
            'description'      => 'required|string|min:10|max:3000',
        ], [
            'nom.required'              => 'Le nom est obligatoire.',
            'email.required'            => "L'email est obligatoire.",
            'email.email'               => "L'email n'est pas valide.",
            'telephone.required'        => 'Le téléphone est obligatoire.',
            'service_souhaite.required' => 'Veuillez sélectionner un service.',
            'description.required'      => 'La description du projet est obligatoire.',
            'description.min'           => 'La description doit contenir au moins 10 caractères.',
        ]);

        Devis::create($validated);

        return redirect()
            ->route('devis')
            ->with('success', 'Votre demande de devis a bien été reçue. Nous vous contacterons sous 24h.');
    }
}