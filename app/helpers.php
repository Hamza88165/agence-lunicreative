<?php

if (! function_exists('setting')) {
    function setting(string $cle, string $defaut = ''): string
    {
        try {
            $valeur = \App\Models\Setting::get($cle);
            if ($valeur !== '') {
                return $valeur;
            }
        } catch (\Exception $e) {
            // BDD pas encore seedée ou table inexistante → fallback
        }

        $map = [
            'nom_agence'       => config('agence.nom'),
            'slogan'           => config('agence.slogan'),
            'telephone'        => config('agence.telephone'),
            'telephone_intl'   => config('agence.telephone_intl'),
            'whatsapp'         => config('agence.whatsapp'),
            'email'            => config('agence.email'),
            'adresse'          => config('agence.adresse'),
            'facebook'         => config('agence.facebook'),
            'meta_description' => config('agence.seo.home.description'),
            'nb_projets'       => config('agence.stats.0.valeur', '+7000'),
            'nb_clients'       => config('agence.stats.1.valeur', '+300'),
            'nb_annees'        => config('agence.stats.2.valeur', '12'),
            'about_texte'      => config('agence.about_texte', ''),
            'horaires'         => is_array(config('agence.horaires'))
                ? collect(config('agence.horaires'))->map(fn ($v, $k) => "$k : $v")->implode(' | ')
                : (string) config('agence.horaires', ''),
            'maps_query'       => config('agence.maps_query'),
        ];

        $resolved = $map[$cle] ?? $defaut;

        return ($resolved === '' && $defaut !== '') ? $defaut : $resolved;
    }
}
