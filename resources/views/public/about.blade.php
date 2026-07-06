@extends('layouts.public')
@section('title', config('agence.seo.about.title'))
@section('meta_description', config('agence.seo.about.description'))

@section('content')

{{-- ── HERO ── --}}
<x-hero-interne
    titre="Agence Web, publicité<br>et communication"
    soustitre="L'unicreative agence web, publicité et communication à Fès - Maroc."
    image="images/about/agence.jpg"
    :breadcrumb="[['label'=>'Accueil','route'=>'home'],['label'=>'À Propos']]"
/>

{{-- ── QUI SOMMES-NOUS ── --}}
<section class="section-py section-blanc">
    <div class="container">
        <div class="row g-5 align-items-center">

            <div class="col-lg-6 anim-fade-left">
                <span class="section-label">Qui sommes-nous</span>
                <h2 class="section-title mb-3">
                    L'unicreative —<br>
                    Votre partenaire créatif à <span class="text-rouge">Fès</span>
                </h2>
                <div class="divider-rouge mb-4"></div>
                <p class="mb-4" style="color:var(--texte-doux); line-height:1.9;">
                    {{ setting('about_texte') }}
                </p>

                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['icone'=>'bi-geo-alt-fill',   'valeur'=>setting('adresse'),   'lien'=>null],
                        ['icone'=>'bi-telephone-fill', 'valeur'=>setting('telephone'), 'lien'=>'tel:'.setting('telephone_intl')],
                        ['icone'=>'bi-envelope-fill',  'valeur'=>setting('email'),     'lien'=>'mailto:'.setting('email')],
                    ] as $info)
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi {{ $info['icone'] }} text-rouge mt-1 flex-shrink-0"></i>
                            @if($info['lien'])
                                <a href="{{ $info['lien'] }}"
                                   style="color:var(--texte-doux); font-size:.95rem;">
                                    {{ $info['valeur'] }}
                                </a>
                            @else
                                <span style="color:var(--texte-doux); font-size:.95rem;">
                                    {{ $info['valeur'] }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-6 anim-fade-right">
                <div class="position-relative">
                    <img src="{{ asset('images/about/agence.jpg') }}"
                         alt="L'unicreative agence à Fès"
                         class="w-100 rounded-3 shadow"
                         style="max-height:460px; object-fit:cover;">
                    {{-- Badge flottant --}}
                    <div class="position-absolute bottom-0 start-0 m-3 px-4 py-3 rounded-3"
                         style="background:var(--rouge); box-shadow:var(--shadow-rouge);">
                        <div class="text-white fw-800" style="font-size:1.6rem; line-height:1;">
                            {{ setting('nb_annees') }} ans
                        </div>
                        <div class="text-white small" style="opacity:.9;">
                            d'expérience
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── STATS ── --}}
@include('public.home._stats')

{{-- ── SERVICES ── --}}
<section class="section-py section-clair">
    <div class="container">
        <div class="text-center mb-5 anim-fade-up">
            <span class="section-label">Nos Expertises</span>
            <h2 class="section-title mb-3">Ce que nous faisons</h2>
            <div class="divider-rouge mx-auto"></div>
        </div>
        <div class="row g-4">
            @foreach($services as $i => $service)
                <div class="col-md-6 col-lg-4 anim-fade-up anim-delay-{{ $i + 1 }}">
                    <div class="card-custom p-4 h-100 rounded-3">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="icone-badge">
                                <i class="bi {{ $service->icone ?? 'bi-grid' }}"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-0">{{ $service->nom }}</h3>
                        </div>
                        <p class="small mb-3" style="color:var(--texte-doux); line-height:1.75;">
                            {{ $service->description_courte }}
                        </p>
                        <a href="{{ route('services.show', $service->slug) }}"
                           class="small text-rouge fw-semibold text-decoration-none">
                            En savoir plus <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── VALEURS ── --}}
<section class="section-py section-blanc">
    <div class="container">
        <div class="text-center mb-5 anim-fade-up">
            <span class="section-label">Notre philosophie</span>
            <h2 class="section-title mb-3">Nos Valeurs</h2>
            <div class="divider-rouge mx-auto"></div>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($valeurs as $i => $valeur)
                <div class="col-md-6 col-lg-3 anim-zoom-in anim-delay-{{ $i + 1 }}">
                    <div class="card-custom p-4 h-100 rounded-3 text-center">
                        <div class="icone-badge mx-auto mb-3"
                             style="border-radius:50%; width:58px; height:58px; font-size:1.5rem;">
                            <i class="bi {{ $valeur['icone'] }}"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-3">{{ $valeur['titre'] }}</h3>
                        <p class="small mb-0" style="color:var(--texte-doux); line-height:1.75;">
                            {{ $valeur['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection