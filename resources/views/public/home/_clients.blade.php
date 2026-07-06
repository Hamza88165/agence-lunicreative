{{-- ══════════════════════════════════════════
     CLIENTS — carousel infini CSS
══════════════════════════════════════════ --}}
<section id="clients" class="py-5 section-clair">
    <div class="container">

        {{-- En-tête --}}
        <div class="text-center mb-5 anim-fade-up">
            <span class="section-label">Ils nous font confiance</span>
            <h2 class="section-title mb-3">Nos Clients</h2>
            <div class="divider-rouge mx-auto"></div>
        </div>

    </div>

    {{-- Track pleine largeur --}}
    <div class="clients-track-wrapper position-relative overflow-hidden">

        {{-- Fondu gauche --}}
        <div class="position-absolute top-0 start-0 h-100"
             style="width: 140px; z-index: 2; pointer-events: none;
                    background: linear-gradient(to right,
                                var(--gris-clair), transparent);">
        </div>

        {{-- Fondu droit --}}
        <div class="position-absolute top-0 end-0 h-100"
             style="width: 140px; z-index: 2; pointer-events: none;
                    background: linear-gradient(to left,
                                var(--gris-clair), transparent);">
        </div>

        {{-- Track animé (logos dupliqués pour scroll infini) --}}
        <div class="clients-track d-flex align-items-center gap-5 py-3"
             style="width: max-content;
                    animation: scrollLogos 35s linear infinite;">

            @php $hasClients = $clients->isNotEmpty(); @endphp
            @if($hasClients)
            @foreach([$clients, $clients] as $groupe)
                @foreach($groupe as $client)
                    <div class="clients-logo-item flex-shrink-0"
                         style="width: 130px;">
                        <img src="{{ asset($client->logo) }}"
                             alt="{{ $client->nom }}"
                             title="{{ $client->nom }}"
                             class="w-100"
                             style="height: 55px;
                                    object-fit: contain;
                                    filter: grayscale(100%) opacity(.5);
                                    transition: filter .35s ease, transform .35s ease;"
                             onmouseover="this.style.filter='grayscale(0%) opacity(1)';
                                          this.style.transform='scale(1.12)'"
                             onmouseout="this.style.filter='grayscale(100%) opacity(.5)';
                                         this.style.transform='scale(1)'"
                             onerror="this.parentElement.style.display='none'">
                    </div>
                @endforeach
            @endforeach
            @else
                <div class="text-center py-4 w-100" style="color:var(--texte-doux);">
                    <i class="bi bi-building text-rouge d-block mb-2" style="font-size:2rem; opacity:.5;"></i>
                    Nos références clients seront bientôt disponibles.
                </div>
            @endif

        </div>
    </div>

</section>