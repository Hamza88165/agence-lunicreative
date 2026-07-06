<?php

namespace App\Http\Controllers;

use App\Models\Realisation;
use Illuminate\Http\Request;

class RealisationController extends Controller
{
    public function index(Request $request)
    {
        $categorie = $request->query('categorie', 'tous');

        $query = Realisation::actifs();

        if ($categorie !== 'tous') {
            $query->parCategorie($categorie);
        }

        $realisations = $query->get();
        $categories   = Realisation::categories();

        return view('public.realisations', compact(
            'realisations',
            'categories',
            'categorie'
        ));
    }
}