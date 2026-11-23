<?php

namespace App\Providers;

use App\Http\Controllers\LivewireFileUploadController;
use App\Models\Destination;
use App\Models\Page;
use App\Support\CookieConsent;
use App\Support\LivewireTemporaryUploads;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportFileUploads\FileUploadController;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FileUploadController::class, LivewireFileUploadController::class);
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Keep absolute URL generation (Livewire signed preview/upload routes)
        // on the host the browser actually used — not a stale APP_URL.
        if (! $this->app->runningInConsole()) {
            $this->app->booted(function (): void {
                $request = request();
                $host = $request?->getHost();

                if (! filled($host)) {
                    return;
                }

                $scheme = $this->app->environment('production')
                    ? 'https'
                    : $request->getScheme();

                URL::forceRootUrl($scheme.'://'.$host);
            });
        }

        LivewireTemporaryUploads::boot();

        foreach ([
            storage_path('app/private/livewire-tmp'),
            storage_path('app/public/destinations'),
            storage_path('app/public/destinations/badges'),
        ] as $directory) {
            if (! is_dir($directory)) {
                @mkdir($directory, 0755, true);
            }
        }

        View::composer('layouts.app', function ($view): void {
            $view->with([
                'navDestinations' => Destination::query()->published()->ordered()->get(),
                'sitePage' => Page::query()->where('slug', 'home')->first(),
                'cookieConsent' => app(CookieConsent::class)->publicConfig(),
            ]);
        });
    }
}
