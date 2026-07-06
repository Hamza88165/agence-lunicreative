{{--
    6 cards services
    $services : Collection Eloquent depuis Service::actifs()->get()
--}}
<section id="services" class="section-py section-clair">
    <div class="container">

        {{-- En-tête de section --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center">
                <span class="text-rouge fw-semibold small text-uppercase
                             letter-spacing-wide mb-2 d-block">
                    Ce que nous faisons
                </span>
                <h2 class="section-title mb-3">Nos Services</h2>
                <div class="divider-rouge mx-auto mb-4"></div>
                <p class="section-subtitle mx-auto">
                    L'unicreative, agence web, publicité et communication à Fès offre
                    une multitude de services au Maroc.
                </p>
            </div>
        </div>

        {{-- Grille des 6 services --}}
        <div class="row g-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card-custom h-100 rounded-3 overflow-hidden">

                        {{-- Image du service --}}
                        @if($service->image)
                            <div class="overflow-hidden" style="height:200px;">
                                <img src="{{ asset($service->image) }}"
                                     alt="{{ $service->nom }}"
                                     class="w-100 h-100"
                                     style="object-fit:cover;
                                            transition:transform .4s ease;"
                                     onerror="this.parentElement.style.background='#2A2A2A'"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </div>
                        @else
                            {{-- Placeholder icône si pas d'image --}}
                            <div class="d-flex align-items-center justify-content-center"
                                 style="height:200px; background:#1C1C1C;">
                                <div class="icone-badge">
                                    <i class="bi {{ $service->icone ?? 'bi-grid' }}"></i>
                                </div>
                            </div>
                        @endif

                        {{-- Corps de la card --}}
                        <div class="p-4">

                            {{-- Icône + titre --}}
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="d-flex align-items-center justify-content-center
                                            flex-shrink-0 rounded-2"
                                     style="width:42px; height:42px;
                                            background:rgba(227,30,36,.12);">
                                    <i class="bi {{ $service->icone ?? 'bi-grid' }} text-rouge"
                                       style="font-size:1.2rem;"></i>
                                </div>
                                <h3 class="h6 fw-700 mb-0">
                                    {{ $service->nom }}
                                </h3>
                            </div>

                            {{-- Description courte --}}
                            <p class="small mb-4" style="color:var(--texte-doux); line-height:1.7;">
                                {{ Str::limit($service->description_courte, 120) }}
                            </p>

                            {{-- Lien --}}
                            <a href="{{ route('services.show', $service->slug) }}"
                               class="d-inline-flex align-items-center gap-2
                                      text-rouge small fw-semibold text-decoration-none"
                               style="transition: gap .2s ease;"
                               onmouseover="this.style.gap='.6rem'"
                               onmouseout="this.style.gap='.5rem'">
                                En savoir plus
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                        {{-- Barre accent bas au hover (CSS) --}}
                        <div class="position-absolute bottom-0 start-0 w-100"
                             style="height:3px;
                                    background:linear-gradient(90deg, #E31E24, transparent);
                                    opacity:0;
                                    transition:opacity .3s ease;"
                             data-hover-bar></div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 rounded-3" style="background:var(--blanc); border:1px dashed var(--gris-border);">
                        <i class="bi bi-grid text-rouge" style="font-size:2.5rem; opacity:.5;"></i>
                        <p class="mt-3 mb-0" style="color:var(--texte-doux);">
                            Aucun service disponible pour le moment. Revenez bientôt.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- CTA vers page services --}}
        <div class="text-center mt-5">
            <a href="{{ route('services.index') }}"
               class="btn btn-outline-rouge btn-lg px-5">
                <i class="bi bi-grid me-2"></i>
                Voir tous nos services
            </a>
        </div>

    </div>
</section>