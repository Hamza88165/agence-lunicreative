{{--
    Composant hero page interne
    Usage :
    <x-hero-interne
        titre="À Propos"
        soustitre="Notre équipe et notre vision"
        image="images/hero/creation-site-web.jpg"
        :breadcrumb="[['label'=>'Accueil','route'=>'home'], ['label'=>'À Propos']]"
    />
--}}
<section class="hero-interne">

    {{-- Fond image avec overlay magazine --}}
    <div class="hero-interne__bg"
         style="background-image: url('{{ asset($image ?? 'images/misc/hand.jpg') }}');">
    </div>

    {{-- Contenu --}}
    <div class="container hero-interne__content w-100">

        {{-- Breadcrumb --}}
        @if(!empty($breadcrumb))
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb breadcrumb-hero mb-0">
                    @foreach($breadcrumb as $i => $crumb)
                        @if($i < count($breadcrumb) - 1)
                            <li class="breadcrumb-item">
                                <a href="{{ route($crumb['route']) }}">{{ $crumb['label'] }}</a>
                            </li>
                        @else
                            <li class="breadcrumb-item active">{{ $crumb['label'] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif

        {{-- Titre --}}
        <h1 class="display-5 fw-800 text-white mb-2 anim-fade-up">
            {!! $titre !!}
        </h1>

        {{-- Sous-titre --}}
        @if(!empty($soustitre))
            <p class="lead mb-0 anim-fade-up anim-delay-1"
               style="color:rgba(255,255,255,.72); max-width:580px;">
                {{ $soustitre }}
            </p>
        @endif

        {{-- Slot optionnel (boutons, badges…) --}}
        @if($slot->isNotEmpty())
            <div class="mt-4 anim-fade-up anim-delay-2">
                {{ $slot }}
            </div>
        @endif

    </div>
</section>