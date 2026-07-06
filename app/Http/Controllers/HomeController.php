<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Realisation;
use App\Models\Client;

class HomeController extends Controller
{
    public function index()
    {
        // Toutes les données nécessaires à la homepage
        $services = Service::actifs()->get();

        // 6 réalisations en aperçu (les premières de chaque catégorie)
        $realisations = Realisation::actifs()
            ->limit(6)
            ->get();

        // Clients pour le carousel
        $clients = Client::actifs()->get();

        // Slider hero depuis config (statique — géré via Filament en Phase 8)
        $slider = config('agence.slider');

        // Valeurs / Pourquoi nous choisir
        $valeurs = config('agence.valeurs');

        return view('public.home', compact(
            'services',
            'realisations',
            'clients',
            'slider',
            'valeurs'
        ));
    }
}