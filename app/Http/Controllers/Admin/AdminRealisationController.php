<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realisation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminRealisationController extends Controller
{
    public function index()
    {
        $realisations = Realisation::orderBy('ordre')->get();
        return view('admin.realisations.index', compact('realisations'));
    }

    public function create()
    {
        $categories = Realisation::categories();
        return view('admin.realisations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'categorie'   => 'required|string',
            'image'       => 'required|image|max:3072',
            'url_client'  => 'nullable|string|max:200',
            'ordre'       => 'nullable|integer',
            'is_active'   => 'boolean',
        ]);

        $validated['slug']      = $this->uniqueSlug($validated['titre']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['image']     = $request->file('image')
            ->store('images/realisations', 'public');

        Realisation::create($validated);

        return redirect()->route('admin.realisations.index')
            ->with('success', 'Réalisation ajoutée.');
    }

    public function edit(Realisation $realisation)
    {
        $categories = Realisation::categories();
        return view('admin.realisations.edit',
            compact('realisation', 'categories'));
    }

    public function update(Request $request, Realisation $realisation)
    {
        $validated = $request->validate([
            'titre'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'categorie'   => 'required|string',
            'image'       => 'nullable|image|max:3072',
            'url_client'  => 'nullable|string|max:200',
            'ordre'       => 'nullable|integer',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($realisation->image);
            $validated['image'] = $request->file('image')
                ->store('images/realisations', 'public');
        }

        $realisation->update($validated);

        return redirect()->route('admin.realisations.index')
            ->with('success', 'Réalisation mise à jour.');
    }

    public function destroy(Realisation $realisation)
    {
        $this->deleteStoredImage($realisation->image);
        $realisation->delete();
        return redirect()->route('admin.realisations.index')
            ->with('success', 'Réalisation supprimée.');
    }

    /**
     * Supprime uniquement les fichiers uploadés via Storage (pas les assets seedés dans public/).
     */
    private function deleteStoredImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $path = ltrim($path, '/');

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function uniqueSlug(string $titre): string
    {
        $slug  = Str::slug($titre);
        $count = Realisation::where('slug', 'like', $slug.'%')->count();
        return $count ? $slug.'-'.($count + 1) : $slug;
    }
}