{{--
    Footer 4 colonnes
    $globalServices injecté par ViewServiceProvider
    setting() helper depuis app/helpers.php
--}}
<footer class="footer-agence mt-auto">
    <div class="container py-5">
        <div class="row g-5">

            {{-- ===== COL 1 — Logo + Description + Réseaux ===== --}}
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="d-inline-block mb-3">
                    <img src="{{ asset('images/logo/logo.png') }}"
                         alt="{{ setting('nom_agence') }}"
                         height="40"
                         onerror="this.style.display='none'">
                </a>
                <p class="small mb-4" style="color:rgba(255,255,255,.6); line-height:1.75;">
                    Agence web, publicité et communication à Fès.
                    Spécialisée dans la création de sites web, la conception graphique,
                    l'impression et la modélisation 3D.
                </p>

                {{-- Réseaux sociaux --}}
                <div class="d-flex gap-2">
                    @if(setting('facebook'))
                        <a href="{{ setting('facebook') }}"
                           class="social-icon"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    <a href="https://wa.me/{{ ltrim(setting('whatsapp'), '+') }}"
                       class="social-icon"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="mailto:{{ setting('email') }}"
                       class="social-icon"
                       aria-label="Email">
                        <i class="bi bi-envelope"></i>
                    </a>
                </div>
            </div>

            {{-- ===== COL 2 — Nos Services ===== --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-title">Nos Services</h6>
                <ul class="list-unstyled small">
                    @forelse($globalServices as $srv)
                        <li class="mb-2">
                            <a href="{{ route('services.show', $srv->slug) }}">
                                {{ $srv->nom }}
                            </a>
                        </li>
                    @empty
                        <li class="mb-2 text-muted">Services bientôt disponibles</li>
                    @endforelse
                </ul>
            </div>

            {{-- ===== COL 3 — Liens rapides ===== --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-title">Liens rapides</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}">À Propos</a></li>
                    <li class="mb-2"><a href="{{ route('realisations') }}">Réalisations</a></li>
                    <li class="mb-2"><a href="{{ route('carriere') }}">Carrière</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}">Contact</a></li>
                    <li class="mb-2">
                        <a href="{{ route('devis') }}" class="text-rouge fw-semibold">
                            Demande de devis
                        </a>
                    </li>
                </ul>
            </div>

            {{-- ===== COL 4 — Contact ===== --}}
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Contact</h6>
                <ul class="list-unstyled small">

                    <li class="mb-3 d-flex gap-3">
                        <i class="bi bi-geo-alt-fill text-rouge mt-1 flex-shrink-0"></i>
                        <span style="color:rgba(255,255,255,.7);">
                            {{ setting('adresse') }}
                        </span>
                    </li>

                    <li class="mb-3 d-flex align-items-center gap-3">
                        <i class="bi bi-telephone-fill text-rouge flex-shrink-0"></i>
                        <a href="tel:{{ setting('telephone_intl') }}">
                            {{ setting('telephone') }}
                        </a>
                    </li>

                    <li class="mb-3 d-flex align-items-center gap-3">
                        <i class="bi bi-envelope-fill text-rouge flex-shrink-0"></i>
                        <a href="mailto:{{ setting('email') }}">
                            {{ setting('email') }}
                        </a>
                    </li>

                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-clock-fill text-rouge flex-shrink-0"></i>
                        <span style="color:rgba(255,255,255,.7);">
                            Lun–Ven : 9h00–19h00<br>
                            Samedi : 9h00–13h00
                        </span>
                    </li>

                </ul>
            </div>

        </div>
    </div>

    {{-- ===== Barre copyright ===== --}}
    <div class="footer-bottom">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-center gap-2">
                <span>
                    &copy; {{ date('Y') }} {{ setting('nom_agence') }}.
                    Tous droits réservés.
                </span>
                <span>
                    Fès, Maroc
                    <span class="mx-2" style="color:rgba(255,255,255,.2);">|</span>
                    <a href="{{ route('devis') }}" class="text-rouge">
                        Demande de devis
                    </a>
                </span>
            </div>
        </div>
    </div>

</footer>