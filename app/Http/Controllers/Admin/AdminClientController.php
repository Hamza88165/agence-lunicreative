<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('ordre')->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:150',
            'logo'      => 'required|image|max:1024',
            'site_web'  => 'nullable|url|max:200',
            'ordre'     => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $validated['logo']      = $request->file('logo')
            ->store('images/clients', 'public');
        $validated['is_active'] = $request->boolean('is_active', true);

        Client::create($validated);

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client ajouté.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:150',
            'logo'      => 'nullable|image|max:1024',
            'site_web'  => 'nullable|url|max:200',
            'ordre'     => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            Storage::disk('public')->delete($client->logo);
            $validated['logo'] = $request->file('logo')
                ->store('images/clients', 'public');
        }

        $client->update($validated);

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client)
    {
        Storage::disk('public')->delete($client->logo);
        $client->delete();
        return redirect()->route('admin.clients.index')
            ->with('success', 'Client supprimé.');
    }
}