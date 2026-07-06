<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(
            ['components.header', 'components.footer'],
            function (\Illuminate\View\View $view) {
                try {
                    $services = \App\Models\Service::actifs()->get();
                } catch (\Exception $e) {
                    $services = collect(config('agence.services'))
                        ->map(fn ($s) => (object) $s);
                }

                $view->with('globalServices', $services);
            }
        );
    }
}