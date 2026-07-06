<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OffreEmploi;
use Illuminate\Http\Request;

class AdminOffreController extends Controller
{
    public function index()
    {
        $offres = OffreEmploi::latest()->get();
        return view('admin.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('admin.offres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'        => 'required|string|max:150',
            'type'         => 'required|in:cdi,cdd,stage,freelance',
            'description'  => 'required|string',
            'competences'  => 'nullable|string',
            'date_limite'  => 'nullable|date',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        OffreEmploi::create($validated);

        return redirect()->route('admin.offres.index')
            ->with('success', "Offre d'emploi créée.");
    }

    public function edit(OffreEmploi $offre)
    {
        return view('admin.offres.edit', compact('offre'));
    }

    public function update(Request $request, OffreEmploi $offre)
    {
        $validated = $request->validate([
            'titre'       => 'required|string|max:150',
            'type'        => 'required|in:cdi,cdd,stage,freelance',
            'description' => 'required|string',
            'competences' => 'nullable|string',
            'date_limite' => 'nullable|date',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $offre->update($validated);

        return redirect()->route('admin.offres.index')
            ->with('success', 'Offre mise à jour.');
    }

    public function destroy(OffreEmploi $offre)
    {
        $offre->delete();
        return redirect()->route('admin.offres.index')
            ->with('success', 'Offre supprimée.');
    }
}