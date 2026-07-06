@extends('layouts.public')
@section('title', $service->meta_title ?? $service->nom . " - L'unicreative Fès")
@section('meta_description', $service->meta_description ?? $service->description_courte)

@section('content')

{{-- ── HERO ── --}}
<x-hero-interne
    :titre="$service->h1 ?? $service->nom"
    :soustitre="$service->description_courte"
    :image="$service->image ?? 'images/misc/nos-services.jpg'"
    :breadcrumb="[
        ['label'=>'Accueil',  'route'=>'home'],
        ['label'=>'Services', 'route'=>'services.index'],
        ['label'=>$service->nom]
    ]"
/>

{{-- ── CONTENU PRINCIPAL ── --}}
<section class="section-py section-blanc">
    <div class="container">
        <div class="row g-5">

            {{-- ════ COLONNE PRINCIPALE (gauche) ════ --}}
            <div class="col-lg-8">

                {{-- Image cover --}}
                @if($service->image)
                    <div class="rounded-3 overflow-hidden mb-5 shadow-sm anim-zoom-in"
                         style="max-height:420px;">
                        <img src="{{ asset($service->image) }}"
                             alt="{{ $service->nom }}"
                             class="w-100"
                             style="object-fit:cover; max-height:420px;
                                    transition:transform .6s ease;"
                             onmouseover="this.style.transform='scale(1.03)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                @endif

                {{-- H2 --}}
                @if($service->h2)
                    <h2 class="h3 fw-bold mb-4 anim-fade-up"
                        style="color:var(--texte);">
                        {{ $service->h2 }}
                    </h2>
                @endif

                {{-- Texte long --}}
                <div class="anim-fade-up anim-delay-1"
                     style="color:var(--texte-doux); line-height:1.9; font-size:1.05rem;">
                    {!! nl2br(e($service->texte_long ?? $service->description)) !!}
                </div>

                {{-- Liste des prestations --}}
                @if($service->liste_prestations && count($service->liste_prestations))
                    <div class="mt-5 anim-fade-up anim-delay-2">
                        <h3 class="h5 fw-bold mb-4" style="color:var(--texte);">
                            <i class="bi bi-check2-all text-rouge me-2"></i>
                            Nos prestations
                        </h3>
                        <div class="row g-3">
                            @foreach($service->liste_prestations as $i => $item)
                                <div class="col-md-6 anim-fade-up anim-delay-{{ $i + 1 }}">
                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                                         style="background:var(--gris-clair);
                                                border:1px solid var(--gris-border);
                                                transition:border-color .2s ease,
                                                           box-shadow .2s ease;"
                                         onmouseover="this.style.borderColor='rgba(227,30,36,.3)';
                                                      this.style.boxShadow='0 4px 16px rgba(227,30,36,.08)'"
                                         onmouseout="this.style.borderColor='var(--gris-border)';
                                                     this.style.boxShadow='none'">
                                        <i class="bi bi-check-circle-fill text-rouge
                                                   flex-shrink-0 mt-1"></i>
                                        <span style="color:var(--texte-doux); font-size:.95rem;">
                                            {{ $item }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif


                {{-- CTA devis --}}
                <div class="mt-5 p-4 p-lg-5 rounded-3 anim-fade-up"
                     style="background:var(--gris-clair);
                            border:1px solid var(--gris-border);
                            border-left:4px solid var(--rouge);">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <h3 class="h5 fw-bold mb-2" style="color:var(--texte);">
                                Intéressé par ce service ?
                            </h3>
                            <p class="mb-0" style="color:var(--texte-doux);">
                                Pour valoriser votre image et augmenter votre
                                chiffre d'affaires, contactez-nous.
                            </p>
                        </div>
                        <div class="col-lg-5">
                            <div class="d-flex flex-column gap-2">
                                <a href="{{ route('devis') }}?service={{ $service->slug }}"
                                   class="btn btn-rouge px-4 py-2 w-100">
                                    <i class="bi bi-send me-2"></i>Demander un devis
                                </a>
                                <a href="tel:{{ setting('telephone_intl') }}"
                                   class="btn btn-outline-rouge px-4 py-2 w-100">
                                    <i class="bi bi-telephone me-2"></i>
                                    {{ setting('telephone') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ════ SIDEBAR (droite) ════ --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:90px;">

                    {{-- Autres services --}}
                    <div class="card-custom p-4 rounded-3 mb-4 anim-fade-left">
                        <h4 class="h6 fw-bold mb-3 pb-2"
                            style="color:var(--texte);
                                   border-bottom:2px solid var(--gris-border);">
                            <i class="bi bi-grid text-rouge me-2"></i>
                            Autres services
                        </h4>
                        <ul class="list-unstyled mb-0">
                            @foreach($autresServices as $autre)
                                <li style="border-bottom:1px solid var(--gris-border);">
                                    <a href="{{ route('services.show', $autre->slug) }}"
                                       class="d-flex align-items-center gap-3 py-2
                                              text-decoration-none"
                                       style="color:var(--texte-doux);
                                              transition:color .2s ease,
                                                         padding-left .15s ease;"
                                       onmouseover="this.style.color='var(--rouge)';
                                                    this.style.paddingLeft='6px'"
                                       onmouseout="this.style.color='var(--texte-doux)';
                                                   this.style.paddingLeft='0'">
                                        <div class="icone-badge flex-shrink-0"
                                             style="width:34px; height:34px;
                                                    font-size:.95rem; border-radius:8px;">
                                            <i class="bi {{ $autre->icone ?? 'bi-arrow-right-short' }}"></i>
                                        </div>
                                        <span style="font-size:.9rem; font-weight:500;">
                                            {{ $autre->nom }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Contact rapide --}}
                    <div class="rounded-3 overflow-hidden anim-fade-left anim-delay-1">
                        <div class="p-4" style="background:var(--rouge);">
                            <h4 class="h6 fw-bold text-white mb-3">
                                <i class="bi bi-headset me-2"></i>
                                Contactez-nous
                            </h4>
                            <div class="d-flex flex-column gap-3">
                                <a href="tel:{{ setting('telephone_intl') }}"
                                   class="d-flex align-items-center gap-2 text-white
                                          text-decoration-none small fw-semibold">
                                    <i class="bi bi-telephone-fill"></i>
                                    {{ setting('telephone') }}
                                </a>
                                <a href="mailto:{{ setting('email') }}"
                                   class="d-flex align-items-center gap-2 text-white
                                          text-decoration-none small fw-semibold">
                                    <i class="bi bi-envelope-fill"></i>
                                    {{ setting('email') }}
                                </a>
                                <a href="https://wa.me/{{ ltrim(setting('whatsapp'),'+') }}"
                                   target="_blank"
                                   class="d-flex align-items-center gap-2 text-white
                                          text-decoration-none small fw-semibold">
                                    <i class="bi bi-whatsapp"></i>
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                        <div class="p-3 text-center"
                             style="background:#c0181d;">
                            <a href="{{ route('devis') }}"
                               class="text-white text-decoration-none small fw-bold">
                                <i class="bi bi-send me-1"></i>
                                Devis gratuit →
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection