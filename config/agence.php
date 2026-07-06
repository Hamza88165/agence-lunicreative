<?php

return [

    /*
    |--------------------------------------------------------------------------
    | IDENTITÉ
    |--------------------------------------------------------------------------
    */
    'nom'     => "L'unicreative",
    'slogan'  => "Plus vous êtes visible, plus vous attirez de clients",
    'ville'   => 'Fès, Maroc',
    'region'  => 'Fès-Meknès',

    /*
    |--------------------------------------------------------------------------
    | CONTACT
    |--------------------------------------------------------------------------
    */
    'telephone'           => '05 35 65 39 85',
    'telephone_intl'      => '+212535653985',
    'whatsapp'            => '+212661881553',
    'email'               => 'lunicreative.maroc@gmail.com',
    'adresse'             => 'Av Lalla Hasnae, Bureaux Ibn Yassin à côté de l\'institut français, Fès',
    'facebook'            => 'https://www.facebook.com/Imagin-Creative-399997584176202/',
    'maps_query'          => 'Avenue Lalla Hasnae, Fès',

    /*
    |--------------------------------------------------------------------------
    | HORAIRES
    |--------------------------------------------------------------------------
    */
    'horaires' => [
        'Lundi – Vendredi' => '9h00 – 19h00',
        'Samedi'           => '9h00 – 13h00',
    ],

    /*
    |--------------------------------------------------------------------------
    | STATS
    |--------------------------------------------------------------------------
    */
    'stats' => [
        ['label' => 'Projets Réalisés',  'valeur' => '+7000', 'icone' => 'bi-briefcase'],
        ['label' => 'Clients heureux',   'valeur' => '+300',  'icone' => 'bi-people'],
        ['label' => "Ans d'expérience",  'valeur' => '12',    'icone' => 'bi-calendar2-check'],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO PAR PAGE
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'home' => [
            'title'       => "L'unicreative à Fès - Agence web, communication et publicité",
            'description' => "Notre agence a Fes, spécialisé dans la création site web, communication et publicité. L'unicreative",
            'keywords'    => "agence communication, services informatiques, conception et création graphique, design et création 3D, impression numérique et offset, création site web",
            'og_title'    => "Agence web, publicité et communication à Fès - L'unicreative",
        ],
        'about' => [
            'title'       => "Qui sommes-nous ? A Propos L'unicreative Fès - Maroc",
            'description' => "L'unicreative : agence web, publicité et communication à Fes - Maroc. Spécialisè dans la création des sites web, la conception graphique, l'impression numérique et offset, la modélisation 3D",
            'keywords'    => "création site web, agence web, agence publicité, développement web, agence communication",
        ],
        'services' => [
            'title'       => "Services création site web, impression et conception graphique",
            'description' => "Agence web L'unicreative à Fès offre des services de développement site web ou application, conception graphique, impression numérique ou offset et événementielle.",
        ],
        'realisations' => [
            'title'       => "Nos Dernières Réalisations Graphique, Web - L'unicreative",
            'description' => "Nos dernières réalisations graphique, web, application, logo.",
        ],
        'contact' => [
            'title'       => "Contactez-nous pour obtenir de l'aide - L'unicreative",
            'description' => "Comment pouvons-nous vous aider ? Notre équipe est prête à répondre à toutes vos attentes.",
        ],
        'carriere' => [
            'title'       => "Rechercher des offres d'emploi ou stage - L'unicreative Carrières",
            'description' => "Trouvez des offres d'emploi chez L'unicreative et envoyez-nous votre candidature.",
        ],
        'devis' => [
            'title'       => "Demande Devis - L'unicreative",
            'description' => "Demande devis, afin de répondre au mieux à votre demande de devis, merci de remplir le formulaire ci-dessous.",
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SLIDER HERO (4 slides)
    |--------------------------------------------------------------------------
    */
    'slider' => [
        [
            'titre'     => 'Création site web',
            'sous_titre'=> 'site dynamique, eCommerce, vitrine...',
            'image'     => 'images/hero/creation-site-web.jpg',
            'lien'      => '/services/creation-site-web',
        ],
        [
            'titre'     => 'Impression',
            'sous_titre'=> 'Impression Numérique Et Offset petite et grande format.',
            'image'     => 'images/hero/impression-numerique.jpg',
            'lien'      => '/services/impression-numerique-offset',
        ],
        [
            'titre'     => 'Panneau publicitaire',
            'sous_titre'=> 'Conception et Création Graphique (cartes visite, flyers, logos...)',
            'image'     => 'images/hero/panneau-publicitaire.jpg',
            'lien'      => '/services/conception-creation-graphique',
        ],
        [
            'titre'     => 'Habillage voiture',
            'sous_titre'=> 'Habillage Véhicule Complet ou Partiel.',
            'image'     => 'images/hero/habillage-voiture.jpg',
            'lien'      => '/services/impression-numerique-offset',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | VALEURS / POURQUOI NOUS CHOISIR
    |--------------------------------------------------------------------------
    */
    'valeurs' => [
        [
            'titre'       => 'Engagement',
            'description' => "L'unicreative fait preuve d'implication constante dans les projets et les enjeux de réussite du client. Nous mettons un point d'honneur à réaliser les projets dans les délais impartis.",
            'image'       => 'images/about/engagement.png',
            'icone'       => 'bi-hand-thumbs-up',
        ],
        [
            'titre'       => 'Créativité',
            'description' => "Nos supports et contenus sont totalement personnalisés en phase de votre image, vos valeurs, vos objectifs et les tendances du moment.",
            'image'       => 'images/about/creativite.jpg',
            'icone'       => 'bi-lightbulb',
        ],
        [
            'titre'       => 'Performance',
            'description' => "Notre objectif, vous proposer le meilleur du web grâce à une veille permanente dans tous nos cœurs de métier pour satisfaire nos clients.",
            'image'       => 'images/about/performance.jpg',
            'icone'       => 'bi-graph-up-arrow',
        ],
        [
            'titre'       => 'Qualité',
            'description' => "Nous apportons par nos équipes expert des solutions pertinentes pour une communication ciblée de haute qualité à des tarifs très encourageants et abordable.",
            'image'       => 'images/about/qualite.jpg',
            'icone'       => 'bi-patch-check',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | TEXTE À PROPOS
    |--------------------------------------------------------------------------
    */
    'about' => [
        'h1'    => "Agence Web, publicité et communication",
        'intro' => "L'unicreative agence web, publicité et communication à Fes - Maroc. Spécialisè dans :",
        'texte' => "L'unicreative basé à Fès, agence de publicité, communication et tout services print et web, un spécialiste dans la création des sites web (dynamique, eCommerce, vitrine...), la conception Graphique (cartes visite, flyers, brochures, logos, chartes graphiques...), l'impression Numérique et Offset (bâches, affiches, habillage véhicule...), la Modélisation 3D (plans de masse...)",
        'image' => 'images/about/agence.jpg',
    ],

    /*
    |--------------------------------------------------------------------------
    | SERVICES (6) — données complètes
    |--------------------------------------------------------------------------
    */
    'services' => [
        [
            'nom'              => 'Création Site Web',
            'slug'             => 'creation-site-web',
            'description'      => "Nous allons vous aider à créer un site web (vitrine, e-Commerce, dynamique..) fiable, bien référencé (SEO) et optimisé pour les moteurs de recherche (Google, Bing..)",
            'image_cover'      => 'images/services/covers/creation-site-web-1.jpg',
            'image_thumbnail'  => 'images/services/thumbnails/site-web.jpg',
            'ordre'            => 1,
            'meta_title'       => "Conception et création site web à Fès - L'unicreative",
            'meta_description' => "L'unicreative, agence web basée a Fes, spécialisé dans la conception de site web. Créer votre site vitrine ou e-commerce.",
            'h1'               => 'Agence web Maroc',
            'h2'               => "Agence création site web à Fès - Maroc",
            'texte_long'       => "Vous êtes à la recherche d'une agence web capable de créer un site web d'excellence ou de concevoir un site internet professionnel ? L'unicreative, est une agence web basée à Fès, spécialisé dans la création de site web et le référencement SEO.\nNotre Agence de développement web Maroc vous offre des solutions et services de qualité afin d'aider les entreprises et particuliers à tirer le meilleur parti de la révolution digitale.",
            'liste'            => [
                'Cartes visite ou d\'invitation',
                'Logos, bannières web',
                'Flyers ou Brochures',
                'Chartes graphiques',
                'Dépliants, pochettes',
                'Conception Kakémono',
            ],
            'tags'             => ['Agence Web', 'site web dynamique', 'site WordPress', 'site eCommerce', 'référencement seo', 'site vitrine'],
        ],
        [
            'nom'              => 'Conception Graphique',
            'slug'             => 'conception-creation-graphique',
            'description'      => "Nous allons créer pour vous un logo, cartes visite, flyers... de qualité qui vous permettra d'attirer le regard (identité visuelle) de votre entreprise ou de votre marque.",
            'image_cover'      => 'images/services/covers/conception-graphique-1.jpg',
            'image_thumbnail'  => 'images/services/thumbnails/graphique.jpg',
            'ordre'            => 2,
            'meta_title'       => "Agence Conception et Création Graphique à Fès - L'unicreative",
            'meta_description' => "L'unicreative, agence publicité a Fes. Nous allons créer pour vous un logo, cartes visite, flyers, brochures, dépliants... de qualité.",
            'h1'               => 'Conception et Création Graphique',
            'h2'               => "Créez votre identité visuelle de communication",
            'texte_long'       => "Nous allons vous aider à créer un logo, chartes graphiques, bannières publicitaires, Cartes visite, Flyers et Brochures de qualité qui vous permettra d'attirer le regard de votre entreprise ou de votre marque.\nL'agence L'unicreative de publicité au Maroc, vous accompagne dans la conception, la création et l'analyse de vos attentes.",
            'liste'            => [
                "Cartes visite ou d'invitation",
                'Logos, bannières web',
                'Flyers ou Brochures',
                'Chartes graphiques',
                'Dépliants, pochettes',
                'Conception Kakémono',
                'Et bien d\'autres...',
            ],
            'tags'             => ["carte d'invitation", 'Cartes visite', 'chartes graphiques', 'Logos', 'Flyers', 'Brochures'],
        ],
        [
            'nom'              => 'Impression Numérique Et Offset',
            'slug'             => 'impression-numerique-offset',
            'description'      => "Réaliser et imprimer tous vos supports de communication petite et grande format : affiches, menus, habillage véhicule...",
            'image_cover'      => 'images/services/covers/impression-1.jpg',
            'image_thumbnail'  => 'images/services/thumbnails/impression.jpg',
            'ordre'            => 3,
            'meta_title'       => "Agence Impression Numerique Et Offset à Fès - L'unicreative",
            'meta_description' => "L'unicreative, agence communication a Fes. Réaliser tous vos supports de communication affiches, menus, habillage véhicule...",
            'h1'               => 'impression numerique et offset',
            'h2'               => 'Créez vos supports communication',
            'texte_long'       => "Notre agence communication au Maroc spécialisée dans tous les travaux d'impressions petite et grande format. Nous proposons la création des supports forts et valorisants pour atteindre vos objectifs et mener à bien vos projets.",
            'liste'            => [
                'Panneau publicitaire ou signalétique',
                'Habillage Véhicule',
                'Impression menus, étiquette',
                'Impression affiches, bâche',
                'Impression packaging, sérigraphie',
                'Et bien d\'autres...',
            ],
            'tags'             => ['packaging', 'panneau publicitaire', 'menus', 'habillage véhicule', 'sérigraphie', 'affiches', 'bâches'],
        ],
        [
            'nom'              => 'Création Des Applications',
            'slug'             => 'creation-application-logiciel',
            'description'      => "Notre agence web à Fès vous accompagne dans la conception et la création de votre application web ou desktop de qualité bien sécurisée.",
            'image_cover'      => 'images/services/covers/application-1.png',
            'image_thumbnail'  => 'images/services/thumbnails/application.jpg',
            'ordre'            => 4,
            'meta_title'       => "Agence Création des apps web ou bureau à Fès - L'unicreative",
            'meta_description' => "L'unicreative, agence web a Fes spécialisée dans la création des apps web ou desktop : application de gestion, dynamique, portail...",
            'h1'               => 'Création des applications',
            'h2'               => 'Créez votre application web ou bureau de gestion',
            'texte_long'       => "Notre agence web au Maroc vous propose une gamme de services professionnels en développement et création de tout types de logiciel et application web ou desktop fiable, bien sécurisée et rapide.",
            'liste'            => [
                'Disposer d\'une base de données bien développée pour s\'assurer que toutes les données sont gérées avec soin.',
                'Votre équipe peut planifier ses tâches de façon flexible en fonction de ses besoins.',
                'Modifier, personnaliser et ajouter tous les éléments que vous souhaitez à votre application facilement.',
                'Assurer la confidentialité des informations personnelles et la sécurité d\'application.',
                'Et bien d\'autres...',
            ],
            'tags'             => ['Applications de bureau', 'logiciel', 'application web', 'app de gestion', 'Développement logiciel'],
        ],
        [
            'nom'              => 'Événementielle',
            'slug'             => 'conception-evenementielle',
            'description'      => "L'unicreative à votre écoute pour réaliser vos projets de conception événementielle (Stands Design, Stands modulaires, foires, Cocktail d'entreprise...)",
            'image_cover'      => 'images/services/covers/evenementielle-1.jpg',
            'image_thumbnail'  => 'images/services/thumbnails/evenementielle.jpg',
            'ordre'            => 5,
            'meta_title'       => "Agence Conception événementielle à Fès - L'unicreative",
            'meta_description' => "L'unicreative, agence communication a Fes. Réaliser vos projets de conception événementielle : Stands Design, Stands modulaires, foires...",
            'h1'               => 'Conception événementielle',
            'h2'               => 'Créez votre événement sur mesure avec L\'unicreative',
            'texte_long'       => "L'unicreative vous offre une large gamme de services innovants. Une production technique, un service complet basé sur l'expertise et l'esprit créatif de nos spécialistes. Nous vous proposons des solutions innovantes adaptées à vos besoins pour garantir la réussite de vos événements.",
            'liste'            => [
                'Production Media',
                "Cocktail d'entreprise",
                'Fêtes et buffets',
                'Organisation salons et séminaires',
                'Foires',
                'Concerts',
                'Et bien d\'autres...',
            ],
            'tags'             => ['foires', 'Fêtes & buffets', 'salon', 'stands', "Cocktail d'entreprise", 'inauguration'],
        ],
        [
            'nom'              => 'Design Et Création 3D',
            'slug'             => 'design-creation-3d',
            'description'      => "L'unicreative, vous accompagne dans la création, conception et modélisation 3D. Notre agence conception 3d vous offre : Plans de Masse, Architecture...",
            'image_cover'      => 'images/services/covers/design-3d-1.jpg',
            'image_thumbnail'  => 'images/services/thumbnails/3d.jpg',
            'ordre'            => 6,
            'meta_title'       => "Agence Design Et Création 3D à Fès - L'unicreative",
            'meta_description' => "L'unicreative, vous accompagne dans la création, conception et modélisation 3D : Plans de masse, l'architecture...",
            'h1'               => 'Design Et Création 3D',
            'h2'               => 'Créez votre supports de communication 3d',
            'texte_long'       => "Notre agence 3D au Maroc vous propose des différents supports de communication promotionnels ou de présentation. Nous réalisons des illustrations 3D modernes et attractives de tous vos produits d'après vos attentes, vos désires et vos nécessités.",
            'liste'            => [
                'Immobilier',
                'Architecture',
                'Et bien d\'autres...',
            ],
            'tags'             => ['conception 3d', 'modélisation 3d', 'Publicité 3d', 'Architecture 3D', 'illustrations 3D', 'design 3d', 'Plans'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | RÉALISATIONS (34 projets)
    |--------------------------------------------------------------------------
    */
    'realisations' => [
        // --- Catégorie : Site Web ---
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.saraprocmaroc.com', 'image' => 'images/realisations/site-dynamique.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.oldy.ma',           'image' => 'images/realisations/site-ecommerce.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.revedorient.net',   'image' => 'images/realisations/site-internet.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.filalimaths.com',   'image' => 'images/realisations/site-vitrine.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.indh-ifrane.ma',    'image' => 'images/realisations/site-web.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.huilesdesaiss.com', 'image' => 'images/realisations/site.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.classcof.com',      'image' => 'images/realisations/web.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.anpma.ma',          'image' => 'images/realisations/website.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.indh-taounate.ma',  'image' => 'images/realisations/i6.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.indh-sefrou.ma',    'image' => 'images/realisations/i7.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.sarlat.ma',         'image' => 'images/realisations/i8.jpg'],
        ['titre' => 'Site Web', 'categorie' => 'Site Web', 'url_client' => 'www.gip.ma',            'image' => 'images/realisations/i9.jpg'],

        // --- Catégorie : Impression ---
        ['titre' => 'Conception étiquettes', 'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i3.jpg'],
        ['titre' => 'Panneau Publicitaire',  'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i4.jpg'],
        ['titre' => 'Panneau Publicitaire',  'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i5.jpg'],
        ['titre' => 'Affiche Publicitaire',  'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i1.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i22.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i23.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i24.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i25.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i26.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i27.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i28.jpg'],
        ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i29.jpg'],

        // --- Catégorie : Logo ---
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i10.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i11.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i12.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i13.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i14.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i15.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i16.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i17.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i18.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i19.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i20.jpg'],
        ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i21.jpg'],
        ['titre' => 'Affiche Publicitaire', 'categorie' => 'Creation Graphique', 'url_client' => null, 'image' => 'images/realisations/i2.jpg'],
    ],

    /*
    |--------------------------------------------------------------------------
    | CLIENTS (22 logos — gap au numéro 10)
    |--------------------------------------------------------------------------
    */
    'clients' => array_merge(
        array_map(fn($i) => ['nom' => "Client $i", 'logo' => "images/clients/client-$i.png"], range(1, 9)),
        array_map(fn($i) => ['nom' => "Client $i", 'logo' => "images/clients/client-$i.png"], range(11, 23))
    ),

];