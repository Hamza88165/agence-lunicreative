{{--
    Hero Slider Bootstrap 5 Carousel
    $slider : tableau de 4 slides depuis config('agence.slider')
--}}
<section id="hero" class="position-relative overflow-hidden" style="min-height: 92vh;">

    <div id="heroCarousel"
         class="carousel slide carousel-fade h-100"
         data-bs-ride="carousel"
         data-bs-interval="5000">

        {{-- ── Indicateurs ── --}}
        <div class="carousel-indicators">
            @foreach($slider as $i => $slide)
                <button type="button"
                        data-bs-target="#heroCarousel"
                        data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}"
                        aria-label="Slide {{ $i + 1 }}">
                </button>
            @endforeach
        </div>

        {{-- ── Slides ── --}}
        <div class="carousel-inner" style="min-height: 92vh;">
            @foreach($slider as $i => $slide)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}"
                     style="min-height: 92vh;">

                    {{-- Image de fond --}}
                    <div class="position-absolute top-0 start-0 w-100 h-100"
                         style="
                            background-image: url('{{ asset($slide['image']) }}');
                            background-size: cover;
                            background-position: center;
                            min-height: 92vh;
                         ">
                        {{-- Overlay sombre pour lisibilité du texte --}}
                        <div class="position-absolute top-0 start-0 w-100 h-100"
                             style="background: linear-gradient(
                                135deg,
                                rgba(28,28,28,0.88) 0%,
                                rgba(28,28,28,0.55) 50%,
                                rgba(227,30,36,0.15) 100%
                             );"></div>
                    </div>

                    {{-- Contenu texte --}}
                    <div class="position-relative d-flex align-items-center"
                         style="min-height: 92vh;">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-7 col-xl-6">

                                    {{-- Badge service --}}
                                    <span class="badge mb-3 px-3 py-2"
                                          style="background:rgba(227,30,36,.15);
                                                 color:#E31E24;
                                                 border:1px solid rgba(227,30,36,.3);
                                                 font-size:.8rem;
                                                 letter-spacing:.08em;">
                                        <i class="bi bi-circle-fill me-1"
                                           style="font-size:.4rem; vertical-align:middle;"></i>
                                        L'unicreative — Fès
                                    </span>

                                    {{-- Titre principal --}}
                                    <h1 class="display-3 fw-800 lh-1 mb-3"
                                        style="font-size: clamp(2.2rem, 6vw, 4rem);
                                               font-weight: 800;">
                                        {{ $slide['titre'] }}
                                    </h1>

                                    {{-- Sous-titre --}}
                                    <p class="lead mb-4"
                                       style="color:rgba(255,255,255,.75);
                                              font-size:clamp(1rem, 2.5vw, 1.2rem);
                                              max-width:520px;">
                                        {{ $slide['sous_titre'] }}
                                    </p>

                                    {{-- Slogan global --}}
                                    <p class="mb-4"
                                       style="color:rgba(255,255,255,.5);
                                              font-size:.95rem;
                                              font-style:italic;">
                                        "{{ setting('slogan') }}"
                                    </p>

                                    {{-- CTAs --}}
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="{{ $slide['lien'] }}"
                                           class="btn btn-rouge btn-lg px-5 py-3">
                                            <i class="bi bi-arrow-right-circle me-2"></i>
                                            Découvrir
                                        </a>
                                        <a href="{{ route('devis') }}"
                                           class="btn btn-outline-light btn-lg px-5 py-3">
                                            <i class="bi bi-send me-2"></i>
                                            Devis gratuit
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- ── Contrôles prev/next ── --}}
        <button class="carousel-control-prev" type="button"
                data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Précédent</span>
        </button>
        <button class="carousel-control-next" type="button"
                data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Suivant</span>
        </button>

    </div>

    {{-- ── Scroll indicator ── --}}
    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4
                d-none d-lg-flex flex-column align-items-center gap-1"
         style="z-index:10;">
        <span style="color:rgba(255,255,255,.4); font-size:.7rem; letter-spacing:.15em;">
            SCROLL
        </span>
        <div style="width:1px; height:40px;
                    background:linear-gradient(to bottom, rgba(255,255,255,.3), transparent);">
        </div>
    </div>

</section>