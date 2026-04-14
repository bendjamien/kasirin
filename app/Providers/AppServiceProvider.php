<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Midtrans\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Pendaftaran manual untuk hosting (Fix Class Not Found)
        $this->app->register(\Maatwebsite\Excel\ExcelServiceProvider::class);
        $this->app->register(\Barryvdh\DomPDF\ServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Alias manual agar bisa dipanggil langsung di Controller/View
        $loader = \Illuminate\Foundation\AliasLoader::getInstance();
        $loader->alias('Excel', \Maatwebsite\Excel\Facades\Excel::class);
        $loader->alias('Pdf', \Barryvdh\DomPDF\Facade\Pdf::class);

        // GLOBAL FIX: SSL Certificate Bundle for XAMPP/Local
        if (config('app.env') === 'local') {
            $caPath = 'C:\xampp\php\extras\ssl\cacert.pem';
            if (file_exists($caPath)) {
                putenv("CURL_CA_BUNDLE=$caPath");
                putenv("SSL_CERT_FILE=$caPath");
                ini_set('curl.cainfo', $caPath);
                ini_set('openssl.cafile', $caPath);
            }
        }
    }
}
