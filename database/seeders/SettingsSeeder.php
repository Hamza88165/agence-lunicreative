<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            // ── Identité ────────────────────────────────────────────
            ['cle' => 'nom_agence',      'valeur' => "L'unicreative"],
            ['cle' => 'slogan',          'valeur' => "Plus vous êtes visible, plus vous attirez de clients"],
            ['cle' => 'ville',           'valeur' => 'Fès, Maroc'],
            ['cle' => 'region',          'valeur' => 'Fès-Meknès'],

            // ── Contact ─────────────────────────────────────────────
            ['cle' => 'telephone',       'valeur' => '05 35 65 39 85'],
            ['cle' => 'telephone_intl',  'valeur' => '+212535653985'],
            ['cle' => 'whatsapp',        'valeur' => '+212661881553'],
            ['cle' => 'email',           'valeur' => 'lunicreative.maroc@gmail.com'],
            ['cle' => 'adresse',         'valeur' => "Av Lalla Hasnae, Bureaux Ibn Yassin à côté de l'institut français, Fès"],

            // ── Réseaux sociaux ─────────────────────────────────────
            ['cle' => 'facebook',        'valeur' => 'https://www.facebook.com/Imagin-Creative-399997584176202/'],
            ['cle' => 'instagram',       'valeur' => ''],
            ['cle' => 'linkedin',        'valeur' => ''],

            // ── Horaires ────────────────────────────────────────────
            ['cle' => 'horaires',        'valeur' => "Lun–Ven : 9h00–19h00 | Samedi : 9h00–13h00"],

            // ── Stats homepage ──────────────────────────────────────
            ['cle' => 'nb_projets',      'valeur' => '+7000'],
            ['cle' => 'nb_clients',      'valeur' => '+300'],
            ['cle' => 'nb_annees',       'valeur' => '12'],

            // ── SEO global ──────────────────────────────────────────
            ['cle' => 'meta_description','valeur' => "Notre agence a Fes, spécialisé dans la création site web, communication et publicité. L'unicreative"],
            ['cle' => 'meta_keywords',   'valeur' => "agence communication, services informatiques, conception et création graphique, design et création 3D, impression numérique et offset, création site web, réalisation site internet, création des applications, agence publicité, référencement seo"],
            ['cle' => 'og_title',        'valeur' => "Agence web, publicité et communication à Fès - L'unicreative"],

            // ── Texte À Propos ──────────────────────────────────────
            ['cle' => 'about_h1',        'valeur' => "Agence Web, publicité et communication"],
            ['cle' => 'about_intro',     'valeur' => "L'unicreative agence web, publicité et communication à Fes - Maroc. Spécialisè dans :"],
            ['cle' => 'about_texte',     'valeur' => "L'unicreative basé à Fès, agence de publicité, communication et tout services print et web, un spécialiste dans la création des sites web (dynamique, eCommerce, vitrine...), la conception Graphique (cartes visite, flyers, brochures, logos, chartes graphiques...), l'impression Numérique et Offset (bâches, affiches, habillage véhicule...), la Modélisation 3D (plans de masse...)"],

            // ── Google Maps ─────────────────────────────────────────
            ['cle' => 'maps_query',      'valeur' => 'Avenue Lalla Hasnae, Fès'],
            ['cle' => 'maps_embed_url',  'valeur' => 'https://maps.google.com/maps?q=Avenue+Lalla+Hasnae+Fès&z=17&output=embed'],
        ];

        foreach ($settings as $setting) {
            // updateOrCreate : évite les doublons si on reseed
            Setting::updateOrCreate(
                ['cle' => $setting['cle']],
                ['valeur' => $setting['valeur']]
            );
        }
    }
}