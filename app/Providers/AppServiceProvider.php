<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\GlobalModelObserver;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;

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
        //
            // Model::observe(GlobalModelObserver::class);    
        foreach (File::files(app_path('Models')) as $file) {
        $class = 'App\\Models\\' . pathinfo($file, PATHINFO_FILENAME);

            if (class_exists($class) && is_subclass_of($class, \Illuminate\Database\Eloquent\Model::class)) {
                $class::observe(GlobalModelObserver::class);
            }
        }
    }
}
