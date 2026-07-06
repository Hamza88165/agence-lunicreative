{{-- ══════════════════════════════════════════
     RÉALISATIONS — galerie avec filtres JS
══════════════════════════════════════════ --}}
<section id="realisations" class="section-py section-blanc">
    <div class="container">

        {{-- En-tête --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center anim-fade-up">
                <span class="section-label">Notre Travail</span>
                <h2 class="section-title mb-3">Nos Réalisations</h2>
                <div class="divider-rouge mx-auto mb-4"></div>
                <p class="section-subtitle mx-auto">
                    Nos dernières réalisations Graphique, Web, Application, Logo...
                </p>
            </div>
        </div>


        {{-- Grille --}}
        <div class="row g-3" id="grille-realisations">
            @forelse($realisations as $i => $realisation)
                <div class="col-6 col-md-4 realisation-item anim-fade-up anim-delay-{{ ($i % 4) + 1 }}"
                     data-categorie="{{ $realisation->categorie }}">

                    <div class="position-relative overflow-hidden rounded-3 shadow-sm"
                         style="aspect-ratio: 4/3; cursor: pointer;">

                        {{-- Image --}}
                        <img src="{{ $realisation->image_url }}"
                             alt="{{ $realisation->titre }}"
                             class="w-100 h-100 realisation-img"
                             style="object-fit: cover;
                                    transition: transform .45s ease;"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='{{ asset(\App\Models\Realisation::IMAGE_PLACEHOLDER) }}';">

                        {{-- Overlay rouge au hover --}}
                        <div class="position-absolute top-0 start-0 w-100 h-100
                                    d-flex flex-column align-items-center
                                    justify-content-center gap-2 realisation-overlay"
                             style="background: rgba(227,30,36,.90);
                                    opacity: 0;
                                    transition: opacity .3s ease;
                                    padding: 1rem;">

                            <span class="badge px-3 py-1"
                                  style="background: rgba(255,255,255,.2);
                                         color: #fff;
                                         font-size: .7rem;
                                         letter-spacing: .06em;">
                                {{ $realisation->categorie }}
                            </span>

                            <h4 class="text-white fw-bold text-center mb-0 px-2"
                                style="font-size: .9rem; line-height: 1.4;">
                                {{ $realisation->titre }}
                            </h4>

                            @if($realisation->url_client)
                                <a href="https://{{ $realisation->url_client }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-sm btn-light mt-1 px-3">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>
                                    Voir le site
                                </a>
                            @else
                                <div class="mt-1">
                                    <i class="bi bi-eye text-white"
                                       style="font-size: 1.4rem; opacity: .7;"></i>
                                </div>
                            @endif

                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-images text-rouge" style="font-size:3rem; opacity:.5;"></i>
                    <p class="mt-3" style="color:var(--texte-doux);">
                        Aucune réalisation à afficher pour le moment.
                    </p>
                </div>
            @endforelse
        <div class="text-center mt-5 anim-fade-up">
            <a href="{{ route('realisations') }}"
               class="btn btn-rouge btn-lg px-5">
                <i class="bi bi-images me-2"></i>
                Voir toutes nos réalisations
            </a>
        </div>

    </div>
</section>

@push('scripts')
<script>
(function () {
    const filtres = document.querySelectorAll('#filtres-realisations .filtre-btn');
    const items   = document.querySelectorAll('#grille-realisations .realisation-item');

    // ── Filtres ──
    filtres.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filtre = this.dataset.filtre;

            // Reset tous les boutons
            filtres.forEach(function (b) {
                b.classList.remove('active', 'btn-rouge');
                b.style.background = 'var(--gris-clair)';
                b.style.color      = 'var(--texte-doux)';
                b.style.border     = '1px solid var(--gris-border)';
            });

            // Activer le bouton cliqué
            this.classList.add('active', 'btn-rouge');
            this.style.background = '';
            this.style.color      = '';
            this.style.border     = '';

            // Filtrer les items avec animation
            items.forEach(function (item, idx) {
                const visible = filtre === 'tous' ||
                                item.dataset.categorie === filtre;

                if (visible) {
                    item.style.display = '';
                    // Réinitialise puis anime
                    item.style.opacity   = '0';
                    item.style.transform = 'scale(.94) translateY(12px)';
                    setTimeout(function () {
                        item.style.transition = 'opacity .35s ease, transform .35s ease';
                        item.style.opacity    = '1';
                        item.style.transform  = 'scale(1) translateY(0)';
                    }, 20 + (idx % 6) * 40);
                } else {
                    item.style.transition = 'opacity .2s ease';
                    item.style.opacity    = '0';
                    setTimeout(function () { item.style.display = 'none'; }, 220);
                }
            });
        });
    });

    // ── Hover overlay ──
    items.forEach(function (item) {
        const overlay = item.querySelector('.realisation-overlay');
        const img     = item.querySelector('.realisation-img');
        if (!overlay) return;

        item.addEventListener('mouseenter', function () {
            overlay.style.opacity = '1';
            if (img) img.style.transform = 'scale(1.08)';
        });
        item.addEventListener('mouseleave', function () {
            overlay.style.opacity = '0';
            if (img) img.style.transform = 'scale(1)';
        });
    });
})();
</script>
@endpush