@extends('layouts.public')
@section('title', config('agence.seo.realisations.title'))
@section('meta_description', config('agence.seo.realisations.description'))

@section('content')

<x-hero-interne
    titre="Nos Réalisations"
    soustitre="Graphique, Web, Application, Logo — notre portfolio complet."
    image="images/realisations/realisations.avif"
    :breadcrumb="[['label'=>'Accueil','route'=>'home'],['label'=>'Réalisations']]"
/>

<section class="section-py section-blanc">
    <div class="container">

        {{-- En-tête --}}
        <div class="text-center mb-5 anim-fade-up">
            <span class="section-label">Notre portfolio</span>
            <h2 class="section-title mb-3">Nos dernières réalisations</h2>
            <div class="divider-rouge mx-auto"></div>
        </div>

        {{-- Filtres --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 anim-fade-up anim-delay-1">
            <a href="{{ route('realisations') }}"
               class="btn btn-sm px-4 rounded-pill
                      {{ $categorie === 'tous' ? 'btn-rouge' : 'btn-outline-secondary' }}">
                Tous
                <span class="badge ms-1 rounded-pill"
                      style="background:{{ $categorie === 'tous'
                             ? 'rgba(255,255,255,.25)' : 'rgba(0,0,0,.1)' }};">
                    {{ \App\Models\Realisation::actifs()->count() }}
                </span>
            </a>
            @foreach($categories as $cat)
                @php $count = \App\Models\Realisation::actifs()->parCategorie($cat)->count(); @endphp
                @if($count > 0)
                    <a href="{{ route('realisations', ['categorie' => $cat]) }}"
                       class="btn btn-sm px-4 rounded-pill
                              {{ $categorie === $cat ? 'btn-rouge' : 'btn-outline-secondary' }}">
                        {{ $cat }}
                        <span class="badge ms-1 rounded-pill"
                              style="background:{{ $categorie === $cat
                                     ? 'rgba(255,255,255,.25)' : 'rgba(0,0,0,.1)' }};">
                            {{ $count }}
                        </span>
                    </a>
                @endif
            @endforeach
        </div>

        {{-- Grille --}}
        @if($realisations->isEmpty())
            <div class="text-center py-5 anim-fade-up">
                <i class="bi bi-images text-rouge" style="font-size:3rem; opacity:.5;"></i>
                <p class="mt-3" style="color:var(--texte-doux);">
                    Aucune réalisation dans cette catégorie.
                </p>
            </div>
        @else
            <div class="row g-3">
                @foreach($realisations as $i => $realisation)
                    <div class="col-6 col-md-4 col-lg-3
                                anim-fade-up anim-delay-{{ ($i % 4) + 1 }}">
                        <div class="position-relative overflow-hidden rounded-3 shadow-sm"
                             style="aspect-ratio:4/3; cursor:pointer;">

                            <img src="{{ $realisation->image_url }}"
                                 alt="{{ $realisation->titre }}"
                                 class="w-100 h-100 realisation-img"
                                 style="object-fit:cover;
                                        transition:transform .4s ease;"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset(\App\Models\Realisation::IMAGE_PLACEHOLDER) }}';">

                            {{-- Overlay hover --}}
                            <div class="position-absolute top-0 start-0 w-100 h-100
                                        d-flex flex-column align-items-center
                                        justify-content-center realisation-overlay"
                                 style="background:rgba(227,30,36,.88);
                                        opacity:0;
                                        transition:opacity .3s ease;
                                        padding:1rem;">
                                <span class="badge mb-2 px-3 py-1"
                                      style="background:rgba(255,255,255,.2);
                                             color:#fff; font-size:.7rem;">
                                    {{ $realisation->categorie }}
                                </span>
                                <h3 class="text-white fw-bold text-center mb-2"
                                    style="font-size:.85rem; line-height:1.4;">
                                    {{ $realisation->titre }}
                                </h3>
                                @if($realisation->url_client)
                                    <a href="https://{{ $realisation->url_client }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-sm btn-light mt-1">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>
                                        Voir le site
                                    </a>
                                @endif
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.col-6').forEach(function (col) {
    const overlay = col.querySelector('.realisation-overlay');
    const img     = col.querySelector('.realisation-img');
    if (!overlay) return;
    col.addEventListener('mouseenter', () => {
        overlay.style.opacity = '1';
        if (img) img.style.transform = 'scale(1.08)';
    });
    col.addEventListener('mouseleave', () => {
        overlay.style.opacity = '0';
        if (img) img.style.transform = 'scale(1)';
    });
});
</script>
@endpush