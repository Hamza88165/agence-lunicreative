@extends('layouts.public')
@section('title', config('agence.seo.services.title'))
@section('meta_description', config('agence.seo.services.description'))

@section('content')

<x-hero-interne
    titre="Nos Services"
    soustitre="Une multitude de services créatifs au Maroc — web, graphisme, impression, 3D et événementiel."
    image="images/misc/nos-services.jpg"
    :breadcrumb="[['label'=>'Accueil','route'=>'home'],['label'=>'Nos Services']]"
/>

<section class="section-py section-blanc">
    <div class="container">

        {{-- En-tête --}}
        <div class="text-center mb-5 anim-fade-up">
            <span class="section-label">Ce que nous faisons</span>
            <h2 class="section-title mb-3">Tous nos services</h2>
            <div class="divider-rouge mx-auto mb-3"></div>
            <p class="section-subtitle mx-auto">
                L'unicreative, agence web, publicité et communication à Fès offre
                une multitude de services au Maroc.
            </p>
        </div>

        {{-- Grille --}}
        <div class="row g-4">
            @foreach($services as $i => $service)
                <div class="col-md-6 col-lg-4 anim-fade-up anim-delay-{{ ($i % 6) + 1 }}">
                    <div class="card-custom h-100 rounded-3 overflow-hidden">

                        {{-- Image --}}
                        <div class="overflow-hidden" style="height:220px;">
                            <img src="{{ asset($service->image ?? 'images/misc/nos-services.jpg') }}"
                                 alt="{{ $service->nom }}"
                                 class="w-100 h-100"
                                 style="object-fit:cover;
                                        transition:transform .4s ease;"
                                 onmouseover="this.style.transform='scale(1.06)'"
                                 onmouseout="this.style.transform='scale(1)'">
                        </div>

                        <div class="p-4">
                            {{-- Icône + titre --}}
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="icone-badge">
                                    <i class="bi {{ $service->icone ?? 'bi-grid' }}"></i>
                                </div>
                                <h2 class="h6 fw-bold mb-0"
                                    style="color:var(--texte);">
                                    {{ $service->nom }}
                                </h2>
                            </div>

                            <p class="small mb-4"
                               style="color:var(--texte-doux); line-height:1.75;">
                                {{ $service->description_courte }}
                            </p>

                            <a href="{{ route('services.show', $service->slug) }}"
                               class="btn btn-rouge btn-sm px-4">
                                Découvrir <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- CTA --}}
<section class="py-5 section-clair">
    <div class="container text-center anim-fade-up">
        <h3 class="h4 fw-bold mb-3" style="color:var(--texte);">
            Un projet en tête ?
        </h3>
        <p class="mb-4" style="color:var(--texte-doux);">
            Contactez-nous pour un devis gratuit et sans engagement.
        </p>
        <a href="{{ route('devis') }}" class="btn btn-rouge btn-lg px-5">
            <i class="bi bi-send me-2"></i>Demander un devis gratuit
        </a>
    </div>
</section>

@endsection