<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Realisation;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DebugPublicDataCommand extends Command
{
    protected $signature = 'debug:public-data {--json : Output as JSON only}';

    protected $description = 'Dump public view data sources (settings, scopes, config fallbacks)';

    public function handle(): int
    {
        $keys = [
            'nom_agence', 'slogan', 'nb_projets', 'nb_clients', 'nb_annees',
            'about_texte', 'meta_description', 'telephone', 'email',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $db = Setting::get($key, '__MISSING__');
            $settings[$key] = [
                'db'      => $db,
                'helper'  => setting($key, '(default)'),
                'empty'   => $db === '' || $db === '__MISSING__',
            ];
        }

        $report = [
            'counts' => [
                'services_actifs'     => Service::actifs()->count(),
                'realisations_actifs' => Realisation::actifs()->count(),
                'clients_actifs'      => Client::actifs()->count(),
                'settings_total'      => Setting::count(),
            ],
            'settings'       => $settings,
            'config_agence'  => [
                'nom'        => config('agence.nom'),
                'slogan'     => config('agence.slogan'),
                'nb_projets' => config('agence.stats.0.valeur', null),
            ],
            'vite_manifest'  => $this->viteManifestStatus(),
            'globalServices' => Service::actifs()->get(['id', 'nom', 'slug', 'is_active'])->toArray(),
        ];

        if ($this->option('json')) {
            $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } else {
            $this->info('=== Public data diagnostic ===');
            $this->table(['Metric', 'Count'], collect($report['counts'])->map(fn ($v, $k) => [$k, $v]));
            $this->newLine();
            $this->info('Settings (DB vs helper):');
            $rows = collect($settings)->map(fn ($s, $k) => [
                $k,
                $s['db'],
                $s['helper'],
                $s['empty'] ? 'YES' : 'no',
            ]);
            $this->table(['Key', 'DB', 'setting()', 'Empty?'], $rows);
            $this->newLine();
            $this->warn('Vite manifest: ' . json_encode($report['vite_manifest']));
            $this->info('Active services: ' . count($report['globalServices']));
        }

        return self::SUCCESS;
    }

    private function viteManifestStatus(): array
    {
        $manifestPath = public_path('build/manifest.json');
        if (! File::exists($manifestPath)) {
            return ['exists' => false, 'entries' => []];
        }

        $manifest = json_decode(File::get($manifestPath), true) ?? [];

        return [
            'exists'           => true,
            'entries'          => array_keys($manifest),
            'has_sass_entry'   => isset($manifest['resources/sass/app.scss']),
            'has_css_entry'    => isset($manifest['resources/css/app.css']),
            'layout_expects'   => 'resources/sass/app.scss',
        ];
    }
}
