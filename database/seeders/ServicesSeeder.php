<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Service;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        // truncate() vide la table proprement avant de réinsérer
        Service::truncate();

        $services = [

            // ── 1. Création Site Web ─────────────────────────────────
            [
                'nom'               => 'Création Site Web',
                'slug'              => 'creation-site-web',
                'description_courte'=> "Nous allons vous aider à créer un site web (vitrine, e-Commerce, dynamique..) fiable, bien référencé (SEO) et optimisé pour les moteurs de recherche.",
                'description'       => "Vous êtes à la recherche d'une agence web capable de créer un site web d'excellence ou de concevoir un site internet professionnel ? L'unicreative, est une agence web basée à Fès, spécialisé dans la création de site web et le référencement SEO.\n\nNotre Agence de développement web Maroc vous offre des solutions et services de qualité afin d'aider les entreprises et particuliers à tirer le meilleur parti de la révolution digitale. Créer le site web dont vous avez toujours rêvé (site e-commerce, site vitrine, WordPress, blogs…) avec un design moderne entièrement réactif pour tous les appareils.",
                'texte_long'        => "Vous êtes à la recherche d'une agence web capable de créer un site web d'excellence ou de concevoir un site internet professionnel ? L'unicreative, est une agence web basée à Fès, spécialisé dans la création de site web et le référencement SEO.",
                'liste_prestations' => [
                    'Nous construisons des sites web puissants',
                    'Site web sécurisé et plus rapide',
                    'Design moderne et responsive',
                    'Référencement SEO On-Site inclus',
                    'Hébergement et nom de domaine',
                    'Vous êtes le patron — chaque décision vous appartient',
                ],
                'icone'             => 'bi bi-globe',
                'image'             => 'images/services/covers/creation-site-web-1.jpg',
                'image_thumbnail'   => 'images/services/thumbnails/site-web.jpg',
                'meta_title'        => "Conception et création site web à Fès - L'unicreative",
                'meta_description'  => "L'unicreative, agence web basée a Fes, spécialisé dans la conception de site web. Créer votre site vitrine ou e-commerce. Creation site web et référencement seo.",
                'h1'                => 'Agence web Maroc',
                'h2'                => "Agence création site web à Fès - Maroc",
                'ordre'             => 1,
                'is_active'         => true,
            ],

            // ── 2. Conception Graphique ──────────────────────────────
            [
                'nom'               => 'Conception Graphique',
                'slug'              => 'conception-creation-graphique',
                'description_courte'=> "Nous allons créer pour vous un logo, cartes visite, flyers... de qualité qui vous permettra d'attirer le regard de votre entreprise ou de votre marque.",
                'description'       => "Nous allons vous aider à créer un logo, chartes graphiques, bannières publicitaires, Cartes visite, Flyers et Brochures de qualité qui vous permettra d'attirer le regard de votre entreprise ou de votre marque.\n\nL'agence L'unicreative de publicité au Maroc, vous accompagne dans la conception, la création et l'analyse de vos attentes, vos désires et vos nécessités pour adapter votre identité visuelle et réussir votre présence dans le marché. La création graphique est le pilier de votre communication visuelle.",
                'texte_long'        => "Nous allons vous aider à créer un logo, chartes graphiques, bannières publicitaires, Cartes visite, Flyers et Brochures de qualité qui vous permettra d'attirer le regard de votre entreprise ou de votre marque.",
                'liste_prestations' => [
                    "Cartes visite ou d'invitation",
                    'Logos et bannières web',
                    'Flyers ou Brochures',
                    'Chartes graphiques',
                    'Dépliants, pochettes',
                    'Conception Kakémono',
                    'Et bien d\'autres...',
                ],
                'icone'             => 'bi bi-palette',
                'image'             => 'images/services/covers/conception-graphique-1.jpg',
                'image_thumbnail'   => 'images/services/thumbnails/graphique.jpg',
                'meta_title'        => "Agence Conception et Création Graphique à Fès - L'unicreative",
                'meta_description'  => "L'unicreative, agence publicité a Fes. Nous allons créer pour vous un logo, cartes visite, flyers, brochures, dépliants... de qualité.",
                'h1'                => 'Conception et Création Graphique',
                'h2'                => 'Créez votre identité visuelle de communication',
                'ordre'             => 2,
                'is_active'         => true,
            ],

            // ── 3. Impression Numérique Et Offset ────────────────────
            [
                'nom'               => 'Impression Numérique Et Offset',
                'slug'              => 'impression-numerique-offset',
                'description_courte'=> "Réaliser et imprimer tous vos supports de communication petite et grande format : affiches, menus, habillage véhicule...",
                'description'       => "Notre agence communication au Maroc spécialisée dans tous les travaux d'impressions petite et grande format. Nous proposons la création des supports forts et valorisants pour atteindre vos objectifs et mener à bien vos projets.\n\nNotre studio graphique met son expertise au service de vos projets de communication visuelle, quels que soient votre secteur d'activité et vos problématiques de communication.",
                'texte_long'        => "Notre agence communication au Maroc spécialisée dans tous les travaux d'impressions petite et grande format. Nous proposons la création des supports forts et valorisants pour atteindre vos objectifs.",
                'liste_prestations' => [
                    'Panneau publicitaire ou signalétique',
                    'Habillage Véhicule',
                    'Impression menus, étiquette',
                    'Impression affiches, bâche',
                    'Impression packaging, sérigraphie',
                    'Et bien d\'autres...',
                ],
                'icone'             => 'bi bi-printer',
                'image'             => 'images/services/covers/impression-1.jpg',
                'image_thumbnail'   => 'images/services/thumbnails/impression.jpg',
                'meta_title'        => "Agence Impression Numerique Et Offset à Fès - L'unicreative",
                'meta_description'  => "L'unicreative, agence communication a Fes. Réaliser tous vos supports de communication affiches, menus, habillage véhicule... Impression petit ou grand format.",
                'h1'                => 'Impression Numérique Et Offset',
                'h2'                => 'Créez vos supports communication',
                'ordre'             => 3,
                'is_active'         => true,
            ],

            // ── 4. Création Des Applications ─────────────────────────
            [
                'nom'               => 'Création Des Applications',
                'slug'              => 'creation-application-logiciel',
                'description_courte'=> "Notre agence web à Fès vous accompagne dans la conception et la création de votre application web ou desktop de qualité bien sécurisée.",
                'description'       => "Notre agence web au Maroc vous propose une gamme de services professionnels en développement et création de tout types de logiciel et application web ou desktop fiable, bien sécurisée et rapide.\n\nNous allons vous aider à créer une app web ou app desktop de qualité d'après vos attentes, vos désires et vos nécessités. Notre équipe de développement Web utilise les dernières normes techniques pour s'assurer que votre app soit conçue pour la rapidité et la fiabilité.",
                'texte_long'        => "Notre agence web au Maroc vous propose une gamme de services professionnels en développement et création de tout types de logiciel et application web ou desktop fiable, bien sécurisée et rapide.",
                'liste_prestations' => [
                    "Disposer d'une base de données bien développée pour s'assurer que toutes les données sont gérées avec soin.",
                    'Votre équipe peut planifier ses tâches de façon flexible en fonction de ses besoins.',
                    'Modifier, personnaliser et ajouter tous les éléments que vous souhaitez à votre application facilement.',
                    "Assurer la confidentialité des informations personnelles et la sécurité d'application.",
                    'Et bien d\'autres...',
                ],
                'icone'             => 'bi bi-phone',
                'image'             => 'images/services/covers/application-1.png',
                'image_thumbnail'   => 'images/services/thumbnails/application.jpg',
                'meta_title'        => "Agence Création des apps web ou bureau à Fès - L'unicreative",
                'meta_description'  => "L'unicreative, agence web a Fes spécialisée dans la création des apps web ou desktop : application de gestion, dynamique, portail...",
                'h1'                => 'Création des applications',
                'h2'                => 'Créez votre application web ou bureau de gestion',
                'ordre'             => 4,
                'is_active'         => true,
            ],

            // ── 5. Événementielle ────────────────────────────────────
            [
                'nom'               => 'Événementielle',
                'slug'              => 'conception-evenementielle',
                'description_courte'=> "L'unicreative à votre écoute pour réaliser vos projets de conception événementielle (Stands Design, Stands modulaires, foires, Cocktail d'entreprise...)",
                'description'       => "L'unicreative vous offre une large gamme de services innovants. Une production technique, un service complet basé sur l'expertise et l'esprit créatif de nos spécialistes. Nous vous proposons des solutions innovantes adaptées à vos besoins pour garantir la réussite de vos événements.\n\nNotre mission est de faire de vos rêves une réalité à travers l'image, le son et les thèmes de votre choix. Faites confiance à notre équipe pour faire passer votre message, remodeler votre image de marque, ou tout simplement éblouir vos invités.",
                'texte_long'        => "L'unicreative vous offre une large gamme de services innovants. Une production technique, un service complet basé sur l'expertise et l'esprit créatif de nos spécialistes.",
                'liste_prestations' => [
                    'Production Media',
                    "Cocktail d'entreprise",
                    'Fêtes et buffets',
                    'Organisation salons et séminaires',
                    'Foires',
                    'Concerts',
                    'Et bien d\'autres...',
                ],
                'icone'             => 'bi bi-calendar-event',
                'image'             => 'images/services/covers/evenementielle-1.jpg',
                'image_thumbnail'   => 'images/services/thumbnails/evenementielle.jpg',
                'meta_title'        => "Agence Conception événementielle à Fès - L'unicreative",
                'meta_description'  => "L'unicreative, agence communication a Fes. Réaliser vos projets de conception événementielle : Stands Design, Stands modulaires, foires...",
                'h1'                => 'Conception événementielle',
                'h2'                => "Créez votre événement sur mesure avec L'unicreative",
                'ordre'             => 5,
                'is_active'         => true,
            ],

            // ── 6. Design Et Création 3D ─────────────────────────────
            [
                'nom'               => 'Design Et Création 3D',
                'slug'              => 'design-creation-3d',
                'description_courte'=> "L'unicreative, vous accompagne dans la création, conception et modélisation 3D. Plans de Masse, Architecture...",
                'description'       => "Notre agence 3D au Maroc vous propose des différents supports de communication promotionnels ou de présentation. Nous réalisons des illustrations 3D modernes et attractives de tous vos produits d'après vos attentes, vos désires et vos nécessités. Notre expertise couvre de nombreux secteurs d'activités et s'adapte aux spécificités de chaque Entreprise, chaque Industrie, et chaque Produit.\n\nLa modélisation 3D permet d'illustrer vos catalogues, vos plaquettes commerciales et vos différents supports de communication. L'image architecture en 3D est un excellent outil de présentation à la fois esthétique et efficace afin d'attirer vos clients.",
                'texte_long'        => "Notre agence 3D au Maroc vous propose des différents supports de communication promotionnels ou de présentation. Nous réalisons des illustrations 3D modernes et attractives de tous vos produits.",
                'liste_prestations' => [
                    'Plans de masse hyper réalistes',
                    'Modélisation architecturale 3D',
                    'Illustrations 3D produits',
                    'Supports communication 3D',
                    'Secteur immobilier et architecture',
                    'Et bien d\'autres...',
                ],
                'icone'             => 'bi bi-box',
                'image'             => 'images/services/covers/design-3d-1.jpg',
                'image_thumbnail'   => 'images/services/thumbnails/3d.jpg',
                'meta_title'        => "Agence Design Et Création 3D à Fès - L'unicreative",
                'meta_description'  => "L'unicreative, vous accompagne dans la création, conception et modélisation 3D : Plans de masse, l'architecture...",
                'h1'                => 'Design Et Création 3D',
                'h2'                => 'Créez votre supports de communication 3d',
                'ordre'             => 6,
                'is_active'         => true,
            ],
        ];

        foreach ($services as $data) {
            Service::create($data);
        }
    }
}