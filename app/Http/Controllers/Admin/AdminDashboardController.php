<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Devis;
use App\Models\Service;
use App\Models\Realisation;
use App\Models\Client;
use App\Models\Candidature;
use App\Models\OffreEmploi;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'messages_non_lus'    => Message::nonLus()->count(),
            'messages_total'      => Message::count(),
            'devis_nouveaux'      => Devis::nouveaux()->count(),
            'devis_total'         => Devis::count(),
            'services'            => Service::count(),
            'realisations'        => Realisation::count(),
            'clients'             => Client::count(),
            'candidatures_recues' => Candidature::recues()->count(),
            'offres_actives'      => OffreEmploi::actifs()->count(),
        ];

        $derniersMessages = Message::latest()->limit(5)->get();
        $derniersDevis    = Devis::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'derniersMessages',
            'derniersDevis'
        ));
    }
}