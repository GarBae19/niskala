<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Atribut non-fillable yang dipakai di create()/update() akan melempar
        // exception (bukan hilang diam-diam). Hanya di non-production.
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        // Limiter ucapan: per (IP + undangan) dan total per undangan
        RateLimiter::for('wishes', function (Request $request) {
            $token = (string) $request->route('token');

            return [
                Limit::perMinute(5)->by($request->ip() . '|' . $token),
                Limit::perHour(60)->by('wishes-token|' . $token),
            ];
        });

        Paginator::useBootstrapFive();

        RateLimiter::for('preview-render', fn(Request $r) => [
            Limit::perMinute(20)->by('pr-m|' . $r->user()?->id),
            Limit::perDay(300)->by('pr-d|' . $r->user()?->id),
        ]);
    }
}
