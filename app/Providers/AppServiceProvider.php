<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

  // Jangan jalankan saat di CLI (migrate, artisan tinker, dll.)
    if (App::runningInConsole()) {
        return;
    }

    // Jangan jalankan kalau tabel settings belum ada
    if (! Schema::hasTable('settings')) {
        return;
    }

    // Baru ambil settings
    $settings = \DB::table('settings')->pluck('value','name')->all();
    view()->share('settings', $settings);
    }
}
