<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;
use League\Flysystem\Filesystem;
use Spatie\Dropbox\Client as DropboxClient;
use Spatie\FlysystemDropbox\DropboxAdapter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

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
        Storage::extend('dropbox', function ($app, $config) {
            $client = new DropboxClient($config['authorization_token']);
            $adapter = new DropboxAdapter($client);
            $filesystem = new Filesystem($adapter);

            // Wrap in Laravel's FilesystemAdapter
            return new FilesystemAdapter($filesystem, $adapter, [
                'driver' => 'dropbox',
            ]);
        });

        // Forgot Password Rate Limiter (e.g. 3 attempts per hour)
       RateLimiter::for('forgot-password', function (Request $request) {
           $key = 'forgot-password|' . strtolower($request->email) . '|' . $request->ip();
           return Limit::perHour(3)->by($key);
       });

       RateLimiter::for('login', function (Request $request) {
           $key = strtolower($request->email) . '|' . $request->ip();
           $maxAttempts = 5;
           $decaySeconds = 60 * 60 * 24; // Lock user for 24 hours

           return Limit::perMinutes(1440, $maxAttempts)
               ->by($key)
               ->response(function () use ($decaySeconds) {
                   return response()->json([
                       'message' => 'Too many login attempts. Please try again in ' . $decaySeconds . ' seconds.'
                   ], Response::HTTP_TOO_MANY_REQUESTS);
               });
       });


    }
}
