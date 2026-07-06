<?php

namespace App\Http\Controllers;

use App\Models\OffreEmploi;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarriereController extends Controller
{
    public function index()
    {
        $offres = OffreEmploi::actifs()->get();

        return view('public.carriere', compact('offres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'civilite'       => 'nullable|in:Femme,Homme',
            'objectif'       => 'required|in:emploi,stage',
            'nom'            => 'required|string|max:150',
            'email'          => 'required|email|max:150',
            'telephone'      => 'nullable|string|max:20',
            'ecole'          => 'nullable|string|max:150',
            'niveau_scolaire'=> 'nullable|in:Bac,Bac+2,Bac+3,Bac+5',
            'specialite'     => 'nullable|string|max:150',
            'lettre'         => 'nullable|string|max:3000',
            'cv'             => 'required|file|mimes:pdf|max:5120',
            'offre_id'       => 'nullable|exists:offres_emploi,id',
        ], [
            'nom.required'       => 'Le nom est obligatoire.',
            'email.required'     => "L'email est obligatoire.",
            'email.email'        => "L'email n'est pas valide.",
            'objectif.required'  => "L'objectif est obligatoire.",
            'cv.required'        => 'Le CV est obligatoire.',
            'cv.mimes'           => 'Le CV doit être au format PDF.',
            'cv.max'             => 'Le CV ne doit pas dépasser 5 Mo.',
        ]);

        // Stocker le CV dans storage/app/public/cvs/
        $cvPath = $request->file('cv')->store('cvs', 'public');

        Candidature::create([
            ...$validated,
            'cv_path' => $cvPath,
        ]);

        return redirect()
            ->route('carriere')
            ->with('success', 'Votre candidature a bien été reçue. Merci de votre intérêt !');
    }
}