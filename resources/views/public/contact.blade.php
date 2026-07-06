@extends('layouts.public')
@section('title', config('agence.seo.contact.title'))
@section('meta_description', config('agence.seo.contact.description'))

@section('content')

<x-hero-interne
    titre="Contactez Nous"
    soustitre="Notre équipe est prête à répondre à toutes vos attentes."
    image="images/hero/creation-site-web.jpg"
    :breadcrumb="[['label'=>'Accueil','route'=>'home'],['label'=>'Contact']]"
/>

<section class="section-py section-blanc">
    <div class="container">
        <div class="row g-5">

            {{-- ════ FORMULAIRE ════ --}}
            <div class="col-lg-7 anim-fade-left">

                @if(session('success'))
                    <div class="alert rounded-3 mb-4 d-flex align-items-center gap-3 border-0"
                         style="background:rgba(25,135,84,.08);
                                border-left:4px solid #198754 !important;
                                color:#146c43;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <span class="section-label">Formulaire de contact</span>
                <h2 class="h3 fw-bold mb-4" style="color:var(--texte);">
                    Envoyez-nous un message
                </h2>
                <div class="divider-rouge mb-4"></div>

                <form action="{{ route('contact.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold"
                                   style="color:var(--texte);">
                                Nom <span class="text-rouge">*</span>
                            </label>
                            <input type="text" name="nom"
                                   value="{{ old('nom') }}"
                                   class="form-control form-control-clair
                                          @error('nom') is-invalid @enderror"
                                   placeholder="Votre nom">
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold"
                                   style="color:var(--texte);">Prénom</label>
                            <input type="text" name="prenom"
                                   value="{{ old('prenom') }}"
                                   class="form-control form-control-clair"
                                   placeholder="Votre prénom">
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

                        <div class="col-12">
                            <label class="form-label small fw-semibold"
                                   style="color:var(--texte);">
                                Message <span class="text-rouge">*</span>
                            </label>
                            <textarea name="message" rows="6"
                                      class="form-control form-control-clair
                                             @error('message') is-invalid @enderror"
                                      style="resize:vertical;"
                                      placeholder="Votre message...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button type="submit"
                                    class="btn btn-rouge btn-lg px-5 w-100">
                                <i class="bi bi-send me-2"></i>
                                Envoyer le message
                            </button>
                        </div>

                    </div>
                </form>
            </div>

            {{-- ════ INFOS + MAPS ════ --}}
            <div class="col-lg-5 anim-fade-right">

                <span class="section-label">Où nous trouver</span>
                <h2 class="h3 fw-bold mb-4" style="color:var(--texte);">
                    Visitez-nous
                </h2>
                <div class="divider-rouge mb-4"></div>

                {{-- Cards infos --}}
                <div class="d-flex flex-column gap-3 mb-4">
                    @foreach([
                        ['icone'=>'bi-geo-alt-fill',   'titre'=>'Adresse',
                         'valeur'=>setting('adresse'),   'lien'=>null],
                        ['icone'=>'bi-telephone-fill', 'titre'=>'Téléphone',
                         'valeur'=>setting('telephone'), 'lien'=>'tel:'.setting('telephone_intl')],
                        ['icone'=>'bi-envelope-fill',  'titre'=>'Email',
                         'valeur'=>setting('email'),     'lien'=>'mailto:'.setting('email')],
                        ['icone'=>'bi-whatsapp',       'titre'=>'WhatsApp',
                         'valeur'=>setting('whatsapp'),
                         'lien'=>'https://wa.me/'.ltrim(setting('whatsapp'),'+')],
                        ['icone'=>'bi-clock-fill',     'titre'=>'Horaires',
                         'valeur'=>setting('horaires'),  'lien'=>null],
                    ] as $i => $info)
                        <div class="d-flex gap-3 p-3 rounded-3 anim-fade-up
                                    anim-delay-{{ $i + 1 }}"
                             style="background:var(--gris-clair);
                                    border:1px solid var(--gris-border);
                                    transition:border-color .2s, box-shadow .2s;"
                             onmouseover="this.style.borderColor='rgba(227,30,36,.25)';
                                          this.style.boxShadow='0 4px 16px rgba(227,30,36,.08)'"
                             onmouseout="this.style.borderColor='var(--gris-border)';
                                         this.style.boxShadow='none'">
                            <div class="icone-badge flex-shrink-0"
                                 style="width:40px; height:40px;
                                        font-size:1rem; border-radius:10px;">
                                <i class="bi {{ $info['icone'] }}"></i>
                            </div>
                            <div>
                                <div class="small fw-semibold mb-1"
                                     style="color:var(--texte);">
                                    {{ $info['titre'] }}
                                </div>
                                @if($info['lien'])
                                    <a href="{{ $info['lien'] }}"
                                       style="color:var(--texte-doux); font-size:.9rem;"
                                       target="{{ str_starts_with($info['lien'],'http')
                                                  ? '_blank' : '_self' }}">
                                        {{ $info['valeur'] }}
                                    </a>
                                @else
                                    <span style="color:var(--texte-doux); font-size:.9rem;">
                                        {{ $info['valeur'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Google Maps --}}
                <div class="rounded-3 overflow-hidden shadow-sm anim-zoom-in"
                     style="height:260px;
                            border:1px solid var(--gris-border);">
                    <iframe
                        src="https://maps.google.com/maps?q={{ urlencode(setting('maps_query')) }}&z=17&output=embed"
                        width="100%" height="260"
                        style="border:0;"
                        allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Localisation L'unicreative Fès">
                    </iframe>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection