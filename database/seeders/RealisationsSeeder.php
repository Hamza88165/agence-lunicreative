<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Realisation;

class RealisationsSeeder extends Seeder
{
    public function run(): void
    {
        Realisation::truncate();

        $realisations = [

            // ── Site Web (12) ────────────────────────────────────────
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.saraprocmaroc.com', 'image' => 'images/realisations/site-dynamique.jpg',  'ordre' => 1],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.oldy.ma',           'image' => 'images/realisations/site-ecommerce.jpg',   'ordre' => 2],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.revedorient.net',   'image' => 'images/realisations/site-internet.jpg',    'ordre' => 3],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.filalimaths.com',   'image' => 'images/realisations/site-vitrine.jpg',     'ordre' => 4],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.indh-ifrane.ma',    'image' => 'images/realisations/site-web.jpg',         'ordre' => 5],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.huilesdesaiss.com', 'image' => 'images/realisations/site.jpg',             'ordre' => 6],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.classcof.com',      'image' => 'images/realisations/web.jpg',              'ordre' => 7],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.anpma.ma',          'image' => 'images/realisations/website.jpg',          'ordre' => 8],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.indh-taounate.ma',  'image' => 'images/realisations/i6.jpg',               'ordre' => 9],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.indh-sefrou.ma',    'image' => 'images/realisations/i7.jpg',               'ordre' => 10],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.sarlat.ma',         'image' => 'images/realisations/i8.jpg',               'ordre' => 11],
            ['titre' => 'Site Web',  'categorie' => 'Site Web', 'url_client' => 'www.gip.ma',            'image' => 'images/realisations/i9.jpg',               'ordre' => 12],

            // ── Impression (12) ──────────────────────────────────────
            ['titre' => 'Conception étiquettes', 'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i3.jpg',  'ordre' => 13],
            ['titre' => 'Panneau Publicitaire',  'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i4.jpg',  'ordre' => 14],
            ['titre' => 'Panneau Publicitaire',  'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i5.jpg',  'ordre' => 15],
            ['titre' => 'Affiche Publicitaire',  'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i1.jpg',  'ordre' => 16],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i22.jpg', 'ordre' => 17],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i23.jpg', 'ordre' => 18],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i24.jpg', 'ordre' => 19],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i25.jpg', 'ordre' => 20],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i26.jpg', 'ordre' => 21],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i27.jpg', 'ordre' => 22],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i28.jpg', 'ordre' => 23],
            ['titre' => 'Impression',            'categorie' => 'Impression', 'url_client' => null, 'image' => 'images/realisations/i29.jpg', 'ordre' => 24],

            // ── Logo (12) ────────────────────────────────────────────
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i10.jpg', 'ordre' => 25],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i11.jpg', 'ordre' => 26],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i12.jpg', 'ordre' => 27],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i13.jpg', 'ordre' => 28],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i14.jpg', 'ordre' => 29],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i15.jpg', 'ordre' => 30],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i16.jpg', 'ordre' => 31],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i17.jpg', 'ordre' => 32],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i18.jpg', 'ordre' => 33],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i19.jpg', 'ordre' => 34],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i20.jpg', 'ordre' => 35],
            ['titre' => 'Logo', 'categorie' => 'Logo', 'url_client' => null, 'image' => 'images/realisations/i21.jpg', 'ordre' => 36],

            // ── Création Graphique (1) ───────────────────────────────
            ['titre' => 'Affiche Publicitaire', 'categorie' => 'Creation Graphique', 'url_client' => null, 'image' => 'images/realisations/i2.jpg', 'ordre' => 37],
        ];

        foreach ($realisations as $data) {
            // Génère un slug unique même si deux titres sont identiques
            $slug = Str::slug($data['titre']);
            $count = Realisation::where('slug', 'like', $slug . '%')->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }

            Realisation::create([
                'titre'       => $data['titre'],
                'slug'        => $slug,
                'description' => null,
                'categorie'   => $data['categorie'],
                'image'       => $data['image'],
                'url_client'  => $data['url_client'],
                'ordre'       => $data['ordre'],
                'is_active'   => true,
            ]);
        }
    }
}