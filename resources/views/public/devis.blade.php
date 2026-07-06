@extends('layouts.public')
@section('title', config('agence.seo.devis.title'))
@section('meta_description', config('agence.seo.devis.description'))

@section('content')

<x-hero-interne
    titre="Demande de devis"
    soustitre="Afin de répondre au mieux à votre demande, merci de remplir le formulaire."
    image="images/devis/devis.jpg"
    :breadcrumb="[['label'=>'Accueil','route'=>'home'],['label'=>'Devis gratuit']]"
/>

<section class="section-py section-blanc">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 anim-fade-up">

                @if(session('success'))
                    <div class="alert rounded-3 mb-4 d-flex align-items-center gap-3 border-0"
                         style="background:rgba(25,135,84,.08);
                                border-left:4px solid #198754 !important;
                                color:#146c43;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Card formulaire --}}
                <div class="card-custom p-4 p-lg-5 rounded-3">

                    <div class="text-center mb-4">
                        <div class="icone-badge mx-auto mb-3"
                             style="width:58px; height:58px;
                                    font-size:1.5rem; border-radius:50%;">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h2 class="h4 fw-bold" style="color:var(--texte);">
                            Votre projet
                        </h2>
                        <p class="small mb-0" style="color:var(--texte-doux);">
                            Réponse garantie sous 24h — Devis 100% gratuit
                        </p>
                    </div>

                    <hr style="border-color:var(--gris-border);">

                    <form action="{{ route('devis.store') }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row g-4">

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Nom et Prénom <span class="text-rouge">*</span>
                                </label>
                                <input type="text" name="nom"
                                       value="{{ old('nom') }}"
                                       class="form-control form-control-clair
                                              @error('nom') is-invalid @enderror"
                                       placeholder="Votre nom complet">
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Email <span class="text-rouge">*</span>
                                </label>
                                <input type="email" name="email"
                                       value="{{ old('email') }}"
                                       class="form-control form-control-clair
                                              @error('email') is-invalid @enderror"
                                       placeholder="votre@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Téléphone <span class="text-rouge">*</span>
                                </label>
                                <input type="text" name="telephone"
                                       value="{{ old('telephone') }}"
                                       class="form-control form-control-clair
                                              @error('telephone') is-invalid @enderror"
                                       placeholder="06 XX XX XX XX">
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Service souhaité <span class="text-rouge">*</span>
                                </label>
                                <select name="service_souhaite"
                                        class="form-select form-control-clair
                                               @error('service_souhaite') is-invalid @enderror">
                                    <option value="">-- Sélectionner un service --</option>
                                    @foreach($services as $srv)
                                        <option value="{{ $srv->nom }}"
                                            {{ old('service_souhaite',
                                               request('service') === $srv->slug
                                               ? $srv->nom : '') === $srv->nom
                                               ? 'selected' : '' }}>
                                            {{ $srv->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_souhaite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold"
                                       style="color:var(--texte);">
                                    Description du projet <span class="text-rouge">*</span>
                                </label>
                                <textarea name="description" rows="6"
                                          class="form-control form-control-clair
                                                 @error('description') is-invalid @enderror"
                                          style="resize:vertical;"
                                          placeholder="Décrivez votre projet en détail : objectifs, délais, budget estimé...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Réassurances --}}
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-3 justify-content-center
                                            p-3 rounded-3"
                                     style="background:var(--gris-clair);">
                                    @foreach([
                                        'Réponse sous 24h',
                                        'Devis 100% gratuit',
                                        'Sans engagement',
                                    ] as $item)
                                        <span class="small" style="color:var(--texte-doux);">
                                            <i class="bi bi-check-circle-fill text-rouge me-1"></i>
                                            {{ $item }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit"
                                        class="btn btn-rouge btn-lg px-5 w-100">
                                    <i class="bi bi-send-fill me-2"></i>
                                    Envoyer ma demande de devis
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