<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Page liste : /services
    public function index()
    {
        $services = Service::actifs()->get();

        return view('public.services.index', compact('services'));
    }

    // Page individuelle : /services/{slug}
    public function show(string $slug)
    {
        // findOrFail-like mais avec slug
        $service = Service::where('slug', $slug)
                          ->where('is_active', true)
                          ->firstOrFail();

        // Les autres services pour la sidebar
        $autresServices = Service::actifs()
                                 ->where('id', '!=', $service->id)
                                 ->get();

        return view('public.services.show', compact('service', 'autresServices'));
    }
}