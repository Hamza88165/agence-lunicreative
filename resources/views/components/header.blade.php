{{--
    Header — Navbar sticky Bootstrap 5
    $globalServices est injecté automatiquement par ViewServiceProvider
--}}
<header>
    <nav class="navbar navbar-agence navbar-expand-lg sticky-top"
         aria-label="Navigation principale">
        <div class="container">

            {{-- ===== LOGO ===== --}}
            <a class="navbar-brand d-flex align-items-center gap-2"
               href="{{ route('home') }}">
                <img src="{{ asset('images/logo/logo.png') }}"
                     alt="{{ setting('nom_agence') }}"
                     height="42"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline'">
                {{-- Fallback texte si le logo n'est pas encore copié --}}
                <span style="display:none; color:#E31E24; font-weight:800; font-size:1.2rem;">
                    L'uni<span style="color:#fff;">creative</span>
                </span>
            </a>

            {{-- ===== BURGER MOBILE ===== --}}
            <button class="navbar-toggler border-0 p-1"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMain"
                    aria-controls="navbarMain"
                    aria-expanded="false"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- ===== LIENS ===== --}}
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 py-2 py-lg-0">

                    {{-- Accueil --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            Accueil
                        </a>
                    </li>

                    {{-- À Propos --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                           href="{{ route('about') }}">
                            À Propos
                        </a>
                    </li>

                    {{-- Services — Dropdown --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('services*') ? 'active' : '' }}"
                           href="{{ route('services.index') }}"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Nos Services
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item fw-semibold text-rouge"
                                   href="{{ route('services.index') }}">
                                    <i class="bi bi-grid me-2"></i>Tous les services
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color: rgba(255,255,255,.08);"></li>
                            @forelse($globalServices as $srv)
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('services.show') && request()->route('slug') === $srv->slug ? 'active' : '' }}"
                                       href="{{ route('services.show', $srv->slug) }}">
                                        {{ $srv->nom }}
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted small">Aucun service actif</span></li>
                            @endforelse
                        </ul>
                    </li>

                    {{-- Réalisations --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('realisations') ? 'active' : '' }}"
                           href="{{ route('realisations') }}">
                            Réalisations
                        </a>
                    </li>

                    {{-- Carrière --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('carriere') ? 'active' : '' }}"
                           href="{{ route('carriere') }}">
                            Carrière
                        </a>
                    </li>

                    {{-- Contact --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                           href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                    {{-- CTA Devis --}}
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-rouge px-4 py-2"
                           href="{{ route('devis') }}">
                            <i class="bi bi-send me-1"></i>
                            Devis gratuit
                        </a>
                    </li>

                </ul>
            </div>
            {{-- fin collapse --}}

        </div>
    </nav>
</header>