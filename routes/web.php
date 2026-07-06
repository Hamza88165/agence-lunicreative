<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\RealisationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\CarriereController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminRealisationController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminDevisController;
use App\Http\Controllers\Admin\AdminOffreController;
use App\Http\Controllers\Admin\AdminCandidatureController;
use App\Http\Controllers\Admin\AdminSettingController;

// ─── ROUTES PUBLIQUES ───



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/a-propos', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/realisations', [RealisationController::class, 'index'])->name('realisations');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/devis', [DevisController::class, 'index'])->name('devis');
Route::post('/devis', [DevisController::class, 'store'])->name('devis.store');
Route::get('/carriere', [CarriereController::class, 'index'])->name('carriere');
Route::post('/carriere', [CarriereController::class, 'store'])->name('carriere.store');

if (config('app.debug')) {
    Route::get('/_debug/public-data', function () {
        $keys = ['nom_agence', 'slogan', 'nb_projets', 'nb_clients', 'nb_annees', 'about_texte', 'meta_description'];
        $settings = collect($keys)->mapWithKeys(fn ($k) => [
            $k => ['db' => \App\Models\Setting::get($k, '__MISSING__'), 'helper' => setting($k, '(default)')],
        ]);

        return response()->json([
            'counts' => [
                'services_actifs'     => \App\Models\Service::actifs()->count(),
                'realisations_actifs' => \App\Models\Realisation::actifs()->count(),
                'clients_actifs'      => \App\Models\Client::actifs()->count(),
            ],
            'settings' => $settings,
            'globalServices' => \App\Models\Service::actifs()->get(['nom', 'slug', 'is_active']),
            'vite_manifest' => file_exists(public_path('build/manifest.json'))
                ? array_keys(json_decode(file_get_contents(public_path('build/manifest.json')), true) ?? [])
                : [],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    })->name('debug.public-data');
}


// ─── DASHBOARD UTILISATEUR LAMBDA (BREEZE) ───

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ─── PROFIL UTILISATEUR CONFIG (BREEZE) ───

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ══════════════════════════════════════════
// PANEL ADMIN — Protégé par auth
// ══════════════════════════════════════════

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin (Ex: /admin)
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    // Services CRUD
    Route::resource('services', AdminServiceController::class);

    // Réalisations CRUD
    Route::resource('realisations', AdminRealisationController::class);

    // Clients CRUD
    Route::resource('clients', AdminClientController::class);

    // Messages de contact
    Route::get('messages',                [AdminMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}',      [AdminMessageController::class, 'show'])->name('messages.show');
    Route::patch('messages/{message}/lu', [AdminMessageController::class, 'marquerLu'])->name('messages.lu');
    Route::delete('messages/{message}',   [AdminMessageController::class, 'destroy'])->name('messages.destroy');

    // Demandes de Devis
    Route::get('devis',                  [AdminDevisController::class, 'index'])->name('devis.index');
    Route::get('devis/{devis}',          [AdminDevisController::class, 'show'])->name('devis.show');
    Route::patch('devis/{devis}/statut', [AdminDevisController::class, 'updateStatut'])->name('devis.statut');
    Route::delete('devis/{devis}',       [AdminDevisController::class, 'destroy'])->name('devis.destroy');

    // Offres d'emploi CRUD
    Route::resource('offres', AdminOffreController::class);

    // Candidatures reçues
    Route::get('candidatures',                        [AdminCandidatureController::class, 'index'])->name('candidatures.index');
    Route::get('candidatures/{candidature}',          [AdminCandidatureController::class, 'show'])->name('candidatures.show');
    Route::patch('candidatures/{candidature}/statut', [AdminCandidatureController::class, 'updateStatut'])->name('candidatures.statut');
    Route::delete('candidatures/{candidature}',       [AdminCandidatureController::class, 'destroy'])->name('candidatures.destroy');

    // Paramètres du site
    Route::get('settings',  [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');
});

// Inclut les routes d'authentification modifiées précédemment (login, logout, etc.)
require __DIR__.'/auth.php';