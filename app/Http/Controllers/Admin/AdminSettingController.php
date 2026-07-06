<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('cle')->get()->keyBy('cle');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $cle => $valeur) {
            Setting::updateOrCreate(
                ['cle'    => $cle],
                ['valeur' => $valeur ?? '']
            );
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Paramètres sauvegardés.');
    }
}