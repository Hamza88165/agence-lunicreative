{{-- ══════════════════════════════════════════
     BANDE STATS — fond rouge, hover barre de progression
══════════════════════════════════════════ --}}
<section class="stats-band py-0">
    <div class="container-fluid px-0">
        <div class="row g-0 text-center text-white">

            @php
                $stats = [
                    ['valeur' => setting('nb_projets', '+7000'), 'label' => 'Projets Réalisés',  'icone' => 'bi-briefcase-fill',       'max' => 7000],
                    ['valeur' => setting('nb_clients',  '+300'), 'label' => 'Clients Heureux',   'icone' => 'bi-people-fill',          'max' => 300],
                    ['valeur' => setting('nb_annees',    '12'),  'label' => "Ans d'Expérience",  'icone' => 'bi-calendar2-check-fill', 'max' => 20],
                    ['valeur' => '6',                            'label' => 'Services Offerts',  'icone' => 'bi-grid-fill',            'max' => 6],
                ];
            @endphp

            @foreach($stats as $i => $stat)
                <div class="col-6 col-md-3 stat-item position-relative overflow-hidden"
                     style="padding: 2.5rem 1rem 2rem;
                            border-right: 1px solid rgba(255,255,255,.18);
                            cursor: default;
                            transition: background .3s ease;"
                     data-max="{{ $stat['max'] }}"
                     onmouseover="this.style.background='rgba(0,0,0,.12)'"
                     onmouseout="this.style.background='transparent'">

                    {{-- Icône --}}
                    <i class="bi {{ $stat['icone'] }} d-block mb-2"
                       style="font-size: 1.6rem;
                              opacity: .85;
                              transition: transform .3s ease;"
                       onmouseover="this.style.transform='scale(1.2) rotate(-8deg)'"
                       onmouseout="this.style.transform='scale(1) rotate(0)'">
                    </i>

                    {{-- Chiffre --}}
                    <div class="stat-valeur fw-800 lh-1 mb-1"
                         style="font-size: clamp(2rem, 4vw, 2.8rem);
                                font-weight: 800;
                                transition: transform .25s ease;">
                        {{ $stat['valeur'] }}
                    </div>

                    {{-- Label --}}
                    <div class="stat-label mb-3"
                         style="font-size: .85rem;
                                opacity: .88;
                                letter-spacing: .03em;">
                        {{ $stat['label'] }}
                    </div>

                    {{-- Barre de progression — apparaît au hover --}}
                    <div class="stat-progress-track"
                         style="position: absolute;
                                bottom: 0; left: 0;
                                width: 100%; height: 4px;
                                background: rgba(255,255,255,.15);">
                        <div class="stat-progress-bar"
                             style="height: 100%;
                                    width: 0%;
                                    background: #fff;
                                    border-radius: 0 2px 2px 0;
                                    transition: width .8s cubic-bezier(.4,0,.2,1);"
                             data-percent="{{ min(100, (intval(preg_replace('/\D/','',$stat['valeur'])) / $stat['max']) * 100) }}">
                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>

@push('styles')
<style>
    /* Supprime border-right sur le dernier item */
    .stat-item:last-child { border-right: none; }

    /* Sur mobile : retire le border au milieu */
    @media (max-width: 767px) {
        .stat-item:nth-child(2) { border-right: none; }
        .stat-item:nth-child(3) { border-right: 1px solid rgba(255,255,255,.18); }
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    const items = document.querySelectorAll('.stat-item');

    items.forEach(function (item) {
        const bar     = item.querySelector('.stat-progress-bar');
        const valeur  = item.querySelector('.stat-valeur');
        const percent = parseFloat(bar?.dataset.percent ?? 0);

        item.addEventListener('mouseenter', function () {
            // Barre de progression
            if (bar) bar.style.width = percent + '%';
            // Chiffre légèrement agrandi
            if (valeur) valeur.style.transform = 'scale(1.08)';
        });

        item.addEventListener('mouseleave', function () {
            if (bar) bar.style.width = '0%';
            if (valeur) valeur.style.transform = 'scale(1)';
        });
    });
})();
</script>
@endpush