<?php

namespace App\Http\Controllers;

use App\Models\Service;

class AboutController extends Controller
{
    public function index()
    {
        $services = Service::actifs()->get();
        $valeurs  = config('agence.valeurs');

        return view('public.about', compact('services', 'valeurs'));
    }
}