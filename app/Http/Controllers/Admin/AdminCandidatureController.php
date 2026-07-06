<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCandidatureController extends Controller
{
    public function index()
    {
        $candidatures = Candidature::with('offre')->latest()->paginate(20);
        return view('admin.candidatures.index', compact('candidatures'));
    }

    public function show(Candidature $candidature)
    {
        $candidature->load('offre');
        return view('admin.candidatures.show', compact('candidature'));
    }

    public function updateStatut(Request $request, Candidature $candidature)
    {
        $request->validate([
            'statut' => 'required|in:recu,en_etude,accepte,refuse',
        ]);
        $candidature->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Candidature $candidature)
    {
        if ($candidature->cv_path)
            Storage::disk('public')->delete($candidature->cv_path);
        $candidature->delete();
        return redirect()->route('admin.candidatures.index')
            ->with('success', 'Candidature supprimée.');
    }
}