{{--
    Call To Action final — incite à demander un devis
--}}
<section id="cta-final" class="py-5 position-relative overflow-hidden section-clair">

    {{-- Cercle décoratif en arrière-plan --}}
    <div class="position-absolute"
         style="width:500px; height:500px; border-radius:50%;
                border:1px solid rgba(227,30,36,.08);
                top:50%; left:60%;
                transform:translate(-50%,-50%);
                pointer-events:none;">
    </div>
    <div class="position-absolute"
         style="width:300px; height:300px; border-radius:50%;
                background:rgba(227,30,36,.04);
                top:50%; left:65%;
                transform:translate(-50%,-50%);
                pointer-events:none;">
    </div>

    <div class="container position-relative">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">

                <span class="text-rouge fw-semibold small text-uppercase mb-3 d-block">
                    Passons à l'action
                </span>

                <h2 class="section-title mb-3">
                    Prêt à donner vie à<br>votre projet ?
                </h2>

                <p class="mb-5" style="color:var(--texte-doux); font-size:1.1rem;">
                    "{{ setting('slogan') }}"
                </p>

                <div class="d-flex flex-column flex-sm-row
                            justify-content-center gap-3">

                    <a href="{{ route('devis') }}"
                       class="btn btn-rouge btn-lg px-5 py-3">
                        <i class="bi bi-send-fill me-2"></i>
                        Demander un devis gratuit
                    </a>

                    <a href="tel:{{ setting('telephone_intl') }}"
                       class="btn btn-outline-light btn-lg px-5 py-3" style="color:var(--rouge); border-color:var(--rouge);">
                        <i class="bi bi-telephone-fill me-2"></i>
                        {{ setting('telephone') }}
                    </a>

                </div>

                {{-- Réassurance --}}
                <div class="d-flex flex-wrap justify-content-center gap-4 mt-4">
                    @foreach([
                        ['icone' => 'bi-check-circle', 'texte' => 'Réponse sous 24h'],
                        ['icone' => 'bi-check-circle', 'texte' => 'Devis 100% gratuit'],
                        ['icone' => 'bi-check-circle', 'texte' => 'Sans engagement'],
                    ] as $item)
                        <span style="color:var(--texte-doux); font-size:.85rem;">
                            <i class="bi {{ $item['icone'] }} text-rouge me-1"></i>
                            {{ $item['texte'] }}
                        </span>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

</section>