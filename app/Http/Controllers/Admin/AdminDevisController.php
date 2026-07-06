<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devis;
use Illuminate\Http\Request;

class AdminDevisController extends Controller
{
    public function index()
    {
        $devis = Devis::latest()->paginate(20);
        return view('admin.devis.index', compact('devis'));
    }

    public function show(Devis $devis)
    {
        return view('admin.devis.show', compact('devis'));
    }

    public function updateStatut(Request $request, Devis $devis)
    {
        $request->validate([
            'statut' => 'required|in:nouveau,en_cours,traite,annule',
        ]);
        $devis->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Devis $devis)
    {
        $devis->delete();
        return redirect()->route('admin.devis.index')
            ->with('success', 'Devis supprimé.');
    }
}