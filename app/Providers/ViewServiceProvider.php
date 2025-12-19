<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register view composers
        View::composer('layouts.navigation', \App\View\Composers\NavigationComposer::class);
        View::composer(['layouts.app', 'layouts.admin', 'layouts.auth'], \App\View\Composers\LayoutComposer::class);

        // Enable strict error handling for Blade views in local/testing
        if (app()->environment(['local', 'testing'])) {
            $this->enableStrictBladeErrors();
        }
    }

    /**
     * Enable strict error handling to catch undefined variables in Blade views.
     */
    private function enableStrictBladeErrors(): void
    {
        set_error_handler(function ($severity, $message, $file, $line) {
            // Only handle notices and warnings
            if (!in_array($severity, [E_NOTICE, E_WARNING, E_USER_NOTICE, E_USER_WARNING])) {
                return false; // Let default handler process
            }

            // Only enforce for view files
            if (!$this->isViewFile($file)) {
                return false; // Let default handler process
            }

            // Convert to exception
            throw new \ErrorException($message, 0, $severity, $file, $line);
        }, E_NOTICE | E_WARNING | E_USER_NOTICE | E_USER_WARNING);
    }

    /**
     * Check if a file is a Blade view file.
     */
    private function isViewFile(string $file): bool
    {
        return str_contains($file, 'storage/framework/views')
            || str_contains($file, 'resources/views');
    }
}
