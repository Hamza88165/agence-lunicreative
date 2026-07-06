{{-- ══════════════════════════════════════════
     VALEURS — 2 colonnes : texte gauche + cards droite
══════════════════════════════════════════ --}}
<section id="valeurs" class="section-py section-clair">
    <div class="container">
        <div class="row g-5 align-items-center">

            {{-- Colonne texte (gauche) --}}
            <div class="col-lg-5 anim-fade-left">

                <span class="section-label">Notre ADN</span>
                <h2 class="section-title mb-3">
                    Pourquoi choisir<br>
                    <span class="text-rouge">L'unicreative</span> ?
                </h2>
                <div class="divider-rouge mb-4"></div>

                <p class="mb-4" style="color: var(--texte-doux); line-height: 1.9;">
                    {{ setting('about_texte') }}
                </p>

                {{-- Mini-stats --}}
                <div class="row g-3 mb-4">
                    @foreach([
                        ['valeur' => setting('nb_projets','+7000'), 'label' => 'Projets'],
                        ['valeur' => setting('nb_clients','+300'),  'label' => 'Clients'],
                        ['valeur' => setting('nb_annees','12').'ans','label' => "Expérience"],
                    ] as $mini)
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3"
                                 style="background: var(--blanc);
                                        border: 1px solid var(--gris-border);">
                                <div class="fw-800 text-rouge"
                                     style="font-size: 1.4rem; font-weight: 800;">
                                    {{ $mini['valeur'] }}
                                </div>
                                <div class="small" style="color: var(--texte-doux);">
                                    {{ $mini['label'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('about') }}"
                   class="btn btn-rouge px-4 py-2">
                    <i class="bi bi-info-circle me-2"></i>En savoir plus
                </a>

            </div>

            {{-- Grille des 4 valeurs (droite) --}}
            <div class="col-lg-7">
                <div class="row g-4">
                    @foreach($valeurs as $i => $valeur)
                        <div class="col-sm-6 anim-zoom-in anim-delay-{{ $i + 1 }}">
                            <div class="card-custom p-4 h-100 rounded-3 valeur-card"
                                 style="position: relative; overflow: hidden;">

                                {{-- Numéro décoratif en arrière-plan --}}
                                <div class="position-absolute top-0 end-0"
                                     style="font-size: 5rem;
                                            font-weight: 900;
                                            line-height: 1;
                                            color: rgba(227,30,36,.05);
                                            right: 1rem !important;
                                            top: .5rem !important;
                                            user-select: none;
                                            transition: color .3s ease;"
                                     data-num="0{{ $i + 1 }}">
                                    0{{ $i + 1 }}
                                </div>

                                {{-- Icône --}}
                                <div class="icone-badge mb-3 valeur-icon"
                                     style="width: 50px; height: 50px;
                                            font-size: 1.3rem; border-radius: 14px;">
                                    <i class="bi {{ $valeur['icone'] }}"></i>
                                </div>

                                {{-- Titre --}}
                                <h3 class="h6 fw-bold mb-2"
                                    style="color: var(--texte);">
                                    {{ $valeur['titre'] }}
                                </h3>

                                {{-- Description --}}
                                <p class="small mb-0"
                                   style="color: var(--texte-doux); line-height: 1.75;">
                                    {{ $valeur['description'] }}
                                </p>

                                {{-- Trait bas --}}
                                <div class="valeur-bar"
                                     style="position: absolute;
                                            bottom: 0; left: 0;
                                            height: 3px; width: 0;
                                            background: var(--rouge);
                                            transition: width .4s ease;">
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

@push('styles')
<style>
    .valeur-card:hover .valeur-bar  { width: 100%; }
    .valeur-card:hover .valeur-icon {
        background: var(--rouge);
        color: #fff;
        transform: rotate(-8deg) scale(1.1);
    }
    .valeur-card:hover [data-num] {
        color: rgba(227,30,36,.12);
    }
</style>
@endpush