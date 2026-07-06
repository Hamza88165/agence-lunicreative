@extends('layouts.admin')
@section('title','Paramètres')
@section('page_title','Paramètres du site')
@section('content')

<div class="page-header">
    <h1>Paramètres du site</h1>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf

    <div class="row g-4">

        {{-- Identité --}}
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-building text-danger"></i>Identité
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['cle'=>'nom_agence',  'label'=>'Nom de l\'agence'],
                        ['cle'=>'slogan',      'label'=>'Slogan'],
                        ['cle'=>'ville',       'label'=>'Ville'],
                    ] as $s)
                        <div>
                            <label class="admin-label">{{ $s['label'] }}</label>
                            <input type="text" name="{{ $s['cle'] }}"
                                   value="{{ $settings[$s['cle']]->valeur ?? '' }}"
                                   class="admin-form-control">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-telephone text-danger"></i>Contact
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['cle'=>'telephone',     'label'=>'Téléphone',          'type'=>'text'],
                        ['cle'=>'telephone_intl','label'=>'Téléphone intl.',     'type'=>'text'],
                        ['cle'=>'whatsapp',      'label'=>'WhatsApp',            'type'=>'text'],
                        ['cle'=>'email',         'label'=>'Email',               'type'=>'email'],
                    ] as $s)
                        <div>
                            <label class="admin-label">{{ $s['label'] }}</label>
                            <input type="{{ $s['type'] }}" name="{{ $s['cle'] }}"
                                   value="{{ $settings[$s['cle']]->valeur ?? '' }}"
                                   class="admin-form-control">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Adresse --}}
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-geo-alt text-danger"></i>Adresse &amp; Maps
                </div>
                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="admin-label">Adresse complète</label>
                        <textarea name="adresse" rows="2"
                                  class="admin-form-control">{{ $settings['adresse']->valeur ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="admin-label">Google Maps query</label>
                        <input type="text" name="maps_query"
                               value="{{ $settings['maps_query']->valeur ?? '' }}"
                               class="admin-form-control">
                    </div>
                    <div>
                        <label class="admin-label">Horaires</label>
                        <input type="text" name="horaires"
                               value="{{ $settings['horaires']->valeur ?? '' }}"
                               class="admin-form-control">
                    </div>
                </div>
            </div>
        </div>

        {{-- Réseaux sociaux --}}
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-share text-danger"></i>Réseaux sociaux
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['cle'=>'facebook',  'label'=>'Facebook',  'icone'=>'bi-facebook'],
                        ['cle'=>'instagram', 'label'=>'Instagram', 'icone'=>'bi-instagram'],
                        ['cle'=>'linkedin',  'label'=>'LinkedIn',  'icone'=>'bi-linkedin'],
                    ] as $s)
                        <div>
                            <label class="admin-label">
                                <i class="bi {{ $s['icone'] }} me-1"></i>
                                {{ $s['label'] }}
                            </label>
                            <input type="url" name="{{ $s['cle'] }}"
                                   value="{{ $settings[$s['cle']]->valeur ?? '' }}"
                                   class="admin-form-control"
                                   placeholder="https://...">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-bar-chart text-danger"></i>
                    Statistiques homepage
                </div>
                <div class="row g-3">
                    @foreach([
                        ['cle'=>'nb_projets', 'label'=>'Projets réalisés'],
                        ['cle'=>'nb_clients', 'label'=>'Clients heureux'],
                        ['cle'=>'nb_annees',  'label'=>"Années d'expérience"],
                    ] as $s)
                        <div class="col-4">
                            <label class="admin-label">{{ $s['label'] }}</label>
                            <input type="text" name="{{ $s['cle'] }}"
                                   value="{{ $settings[$s['cle']]->valeur ?? '' }}"
                                   class="admin-form-control">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-search text-danger"></i>SEO global
                </div>
                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="admin-label">Meta description</label>
                        <textarea name="meta_description" rows="3"
                                  class="admin-form-control">{{ $settings['meta_description']->valeur ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="admin-label">À propos — texte court</label>
                        <textarea name="about_texte" rows="4"
                                  class="admin-form-control">{{ $settings['about_texte']->valeur ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Bouton save --}}
    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn-admin-rouge px-5 py-2"
                style="font-size:1rem;">
            <i class="bi bi-check-lg me-2"></i>
            Sauvegarder tous les paramètres
        </button>
    </div>

</form>
@endsection