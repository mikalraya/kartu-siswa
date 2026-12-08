<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        // Nama hari & bulan dalam bahasa Indonesia (Senin, Desember, ...)
        Carbon::setLocale(config('app.locale'));

        // @aset('css/app.css'): link file di public/ plus ?v=waktu-ubah, supaya browser langsung memakai CSS/JS terbaru setelah file diubah.
        Blade::directive('aset', fn (string $path): string => "<?php echo e(asset({$path}).'?v='.@filemtime(public_path({$path}))); ?>");

        // Satu kelas login bersamaan dari WiFi sekolah (IP sama), jadi batasnya per akun + IP, bukan per IP saja.
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(
            Str::lower(trim((string) $request->input('login'))).'|'.$request->ip()
        ));
    }
}
