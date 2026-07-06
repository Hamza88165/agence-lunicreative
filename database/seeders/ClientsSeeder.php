<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientsSeeder extends Seeder
{
    public function run(): void
    {
        Client::truncate();

        // 22 logos (gap au numéro 10 — fichier absent dans HTTrack)
        $numeros = array_merge(range(1, 9), range(11, 23));

        foreach ($numeros as $i) {
            Client::create([
                'nom'       => "Client $i",
                'logo'      => "images/clients/client-$i.png",
                'site_web'  => null,
                'ordre'     => $i,
                'is_active' => true,
            ]);
        }
    }
}