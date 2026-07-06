<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('ordre')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:150',
            'description_courte'=> 'required|string|max:255',
            'description'       => 'required|string',
            'texte_long'        => 'nullable|string',
            'icone'             => 'nullable|string|max:60',
            'image'             => 'nullable|image|max:2048',
            'image_thumbnail'   => 'nullable|image|max:1024',
            'meta_title'        => 'nullable|string|max:160',
            'meta_description'  => 'nullable|string|max:320',
            'h1'                => 'nullable|string|max:150',
            'h2'                => 'nullable|string|max:150',
            'ordre'             => 'nullable|integer',
            'is_active'         => 'boolean',
            'liste_prestations' => 'nullable|string',
        ]);

        $validated['slug']      = Str::slug($validated['nom']);
        $validated['is_active'] = $request->boolean('is_active', true);

        // Upload image principale
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('images/services/covers', 'public');
        }

        // Upload thumbnail
        if ($request->hasFile('image_thumbnail')) {
            $validated['image_thumbnail'] = $request->file('image_thumbnail')
                ->store('images/services/thumbnails', 'public');
        }

        // Convertir liste_prestations (une ligne = un item)
        if (!empty($validated['liste_prestations'])) {
            $validated['liste_prestations'] = array_filter(
                explode("\n", $validated['liste_prestations'])
            );
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service créé avec succès.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:150',
            'description_courte'=> 'required|string|max:255',
            'description'       => 'required|string',
            'texte_long'        => 'nullable|string',
            'icone'             => 'nullable|string|max:60',
            'image'             => 'nullable|image|max:2048',
            'image_thumbnail'   => 'nullable|image|max:1024',
            'meta_title'        => 'nullable|string|max:160',
            'meta_description'  => 'nullable|string|max:320',
            'h1'                => 'nullable|string|max:150',
            'h2'                => 'nullable|string|max:150',
            'ordre'             => 'nullable|integer',
            'is_active'         => 'boolean',
            'liste_prestations' => 'nullable|string',
        ]);

        $validated['slug']      = Str::slug($validated['nom']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($service->image) Storage::disk('public')->delete($service->image);
            $validated['image'] = $request->file('image')
                ->store('images/services/covers', 'public');
        }

        if ($request->hasFile('image_thumbnail')) {
            if ($service->image_thumbnail)
                Storage::disk('public')->delete($service->image_thumbnail);
            $validated['image_thumbnail'] = $request->file('image_thumbnail')
                ->store('images/services/thumbnails', 'public');
        }

        if (!empty($validated['liste_prestations'])) {
            $validated['liste_prestations'] = array_filter(
                explode("\n", $validated['liste_prestations'])
            );
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service)
    {
        if ($service->image) Storage::disk('public')->delete($service->image);
        $service->delete();
        return redirect()->route('admin.services.index')
            ->with('success', 'Service supprimé.');
    }
}