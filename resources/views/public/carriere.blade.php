@extends('layouts.public')
@section('title', config('agence.seo.carriere.title'))
@section('meta_description', config('agence.seo.carriere.description'))

@section('content')

<x-hero-interne
    titre="Carrière"
    soustitre="Rejoignez notre équipe créative à Fès — emploi et stages disponibles."
    image="images/about/carriere.png"
    :breadcrumb="[['label'=>'Accueil','route'=>'home'],['label'=>'Carrière']]"
/>

<section class="section-py section-blanc">
    <div class="container">
        <div class="row g-5">

            {{-- ════ OFFRES D'EMPLOI ════ --}}
            <div class="col-lg-4 anim-fade-left">

                <span class="section-label">Opportunités</span>
                <h2 class="h4 fw-bold mb-4" style="color:var(--texte);">
                    Offres disponibles
                </h2>
                <div class="divider-rouge mb-4"></div>

                @if($offres->isEmpty())
                    <div class="card-custom p-4 rounded-3 text-center">
                        <i class="bi bi-inbox text-rouge"
                           style="font-size:2.5rem; opacity:.5;"></i>
                        <p class="mt-3 mb-0 small" style="color:var(--texte-doux);">
                            Pas d'offres actuellement.<br>
                            Envoyez une candidature spontanée.
                        </p>
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($offres as $i => $offre)
                            <div class="card-custom p-4 rounded-3
                                        anim-fade-up anim-delay-{{ $i + 1 }}">
                                <div class="d-flex justify-content-between
                                            align-items-start mb-2 gap-2">
                                    <h3 class="h6 fw-bold mb-0"
                                        style="color:var(--texte);">
                                        {{ $offre->titre }}
                                    </h3>
                                    <span class="badge flex-shrink-0"
                                          style="background:rgba(227,30,36,.1);
                                                 color:var(--rouge);">
                                        {{ \App\Models\OffreEmploi::typeLabels()[$offre->type] ?? $offre->type }}
                                    </span>
                                </div>
                                <p class="small mb-3" style="color:var(--texte-doux);">
                                    {{ Str::limit($offre->description, 100) }}
                                </p>
                                @if($offre->date_limite)
                                    <div class="small mb-3"
                                         style="color:var(--texte-muted);">
                                        <i class="bi bi-calendar3 me-1 text-rouge"></i>
                                        Limite : {{ $offre->date_limite->format('d/m/Y') }}
                                    </div>
                                @endif
                                <button type="button"
                                        class="btn btn-rouge btn-sm w-100 btn-postuler"
                                        data-offre-id="{{ $offre->id }}"
                                        data-offre-titre="{{ $offre->titre }}">
                                    <i class="bi bi-send me-1"></i>Postuler
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

            {{-- ════ FORMULAIRE CANDIDATURE ════ --}}
            <div class="col-lg-8 anim-fade-right">

                @if(session('success'))
                    <div class="alert rounded-3 mb-4 d-flex align-items-center gap-3 border-0"
                         style="background:rgba(25,135,84,.08);
                                border-left:4px solid #198754 !important;
                                color:#146c43;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <div class="card-custom p-4 p-lg-5 rounded-3">

                    <div class="mb-4">
                        <span class="section-label">Postuler</span>
                        <h2 class="h4 fw-bold" style="color:var(--texte);">
                            Formulaire de candidature
                        </h2>
                        <p class="small mb-0" style="color:var(--texte-doux);">
                            Merci de remplir le formulaire ci-dessous.
                        </p>
                    </div>

                    <hr style="border-color:var(--gris-border);">

                    <form action="{{ route('carriere.store') }}" method="POST"
                          enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <input type="hidden" name="offre_id" id="offre_id" value="">

                        <div class="row g-4">

                            {{-- Objectif --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Objectif <span class="text-rouge">*</span>
                                </label>
                                <select name="objectif"
                                        class="form-select form-control-clair
                                               @error('objectif') is-invalid @enderror">
                                    <option value="emploi"
                                        {{ old('objectif')==='emploi' ? 'selected' : '' }}>
                                        Demande d'emploi
                                    </option>
                                    <option value="stage"
                                        {{ old('objectif')==='stage' ? 'selected' : '' }}>
                                        Demande de stage
                                    </option>
                                </select>
                                @error('objectif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Civilité --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">Civilité</label>
                                <div class="d-flex gap-4 mt-2">
                                    @foreach(['Femme','Homme'] as $civ)
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="radio" name="civilite"
                                                   value="{{ $civ }}"
                                                   id="civ_{{ $civ }}"
                                                   {{ old('civilite')===$civ ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                   style="color:var(--texte);"
                                                   for="civ_{{ $civ }}">
                                                {{ $civ }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Nom --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Nom et Prénom <span class="text-rouge">*</span>
                                </label>
                                <input type="text" name="nom"
                                       value="{{ old('nom') }}"
                                       class="form-control form-control-clair
                                              @error('nom') is-invalid @enderror">
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Email <span class="text-rouge">*</span>
                                </label>
                                <input type="email" name="email"
                                       value="{{ old('email') }}"
                                       class="form-control form-control-clair
                                              @error('email') is-invalid @enderror">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Téléphone --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">Téléphone</label>
                                <input type="text" name="telephone"
                                       value="{{ old('telephone') }}"
                                       class="form-control form-control-clair">
                            </div>

                            {{-- École --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    École / Établissement
                                </label>
                                <input type="text" name="ecole"
                                       value="{{ old('ecole') }}"
                                       class="form-control form-control-clair"
                                       placeholder="ex : OFPPT">
                            </div>

                            {{-- Niveau --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">Niveau scolaire</label>
                                <select name="niveau_scolaire"
                                        class="form-select form-control-clair">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach(['Bac','Bac+2','Bac+3','Bac+5'] as $niv)
                                        <option value="{{ $niv }}"
                                            {{ old('niveau_scolaire')===$niv ? 'selected' : '' }}>
                                            {{ $niv }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Spécialité --}}
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">Spécialité</label>
                                <input type="text" name="specialite"
                                       value="{{ old('specialite') }}"
                                       class="form-control form-control-clair">
                            </div>

                            {{-- Lettre --}}
                            <div class="col-12">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Lettre de motivation
                                </label>
                                <textarea name="lettre" rows="4"
                                          class="form-control form-control-clair"
                                          style="resize:vertical;"
                                          placeholder="Présentez-vous brièvement...">{{ old('lettre') }}</textarea>
                            </div>

                            {{-- CV --}}
                            <div class="col-12">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    CV (PDF) <span class="text-rouge">*</span>
                                </label>
                                <input type="file" name="cv" accept=".pdf"
                                       class="form-control form-control-clair
                                              @error('cv') is-invalid @enderror">
                                <div class="form-text" style="color:var(--texte-muted);">
                                    Format PDF uniquement — 5 Mo maximum
                                </div>
                                @error('cv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit"
                                        class="btn btn-rouge btn-lg px-5 w-100">
                                    <i class="bi bi-send me-2"></i>
                                    Envoyer ma candidature
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-postuler').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('offre_id').value = this.dataset.offreId;
        document.querySelector('.card-custom form')
                .scrollIntoView({ behavior:'smooth', block:'start' });
    });
});
</script>
@endpush