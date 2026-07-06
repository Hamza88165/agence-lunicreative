<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- SEO --}}
    <title>@yield('title', setting('nom_agence') . ' à Fès - Agence web, communication et publicité')</title>
    <meta name="description" content="@yield('meta_description', setting('meta_description'))">
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @endif
    <meta property="og:title"       content="@yield('og_title', setting('nom_agence'))">
    <meta property="og:description" content="@yield('meta_description', setting('meta_description'))">
    <meta property="og:type"        content="website">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo/favicon.png') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Assets compilés par Vite (Bootstrap CSS + JS) --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    {{-- CSS additionnel injecté par certaines pages --}}
    @stack('styles')
</head>
<body>

    {{-- Barre de navigation --}}
    @include('components.header')

    {{-- Contenu principal de la page --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    @include('components.footer')

{{-- ══════════════════════════════════════════
     BOUTONS FLOTTANTS (droite)
══════════════════════════════════════════ --}}
    <div class="floating-actions" id="floatingActions">

        {{-- WhatsApp --}}
        <a href="https://wa.me/{{ ltrim(setting('whatsapp'), '+') }}"
        target="_blank" rel="noopener noreferrer"
        class="floating-btn floating-whatsapp"
        aria-label="WhatsApp"
        title="WhatsApp">
            <i class="bi bi-whatsapp"></i>
            <span class="floating-label">WhatsApp</span>
        </a>

        {{-- Facebook --}}
        <a href="{{ setting('facebook') }}"
        target="_blank" rel="noopener noreferrer"
        class="floating-btn floating-facebook"
        aria-label="Facebook"
        title="Facebook">
            <i class="bi bi-facebook"></i>
            <span class="floating-label">Facebook</span>
        </a>

        {{-- Email --}}
        <a href="mailto:{{ setting('email') }}"
        class="floating-btn floating-email"
        aria-label="Email"
        title="{{ setting('email') }}">
            <i class="bi bi-envelope-fill"></i>
            <span class="floating-label">{{ setting('email') }}</span>
        </a>

        {{-- Back to top — visible seulement après scroll --}}
        <button class="floating-btn floating-top" id="backToTop"
                aria-label="Retour en haut"
                title="Retour en haut"
                style="opacity: 0; pointer-events: none;"
                onclick="window.scrollTo({ top: 0, behavior: 'smooth' })">
            <i class="bi bi-chevron-up"></i>
        </button>

    </div>

    {{-- JS additionnel injecté par certaines pages --}}
    @stack('scripts')

    {{-- Script navbar scroll effect --}}
    <script>
        // Ajoute la classe .scrolled à la navbar quand on descend
        const navbar = document.querySelector('.navbar-agence');
        if (navbar) {
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('scrolled', window.scrollY > 40);
            }, { passive: true });
        }
    </script>

</body>
</html>