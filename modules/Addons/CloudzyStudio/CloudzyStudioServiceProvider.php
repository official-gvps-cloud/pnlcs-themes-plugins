<?php

namespace Modules\Addons\CloudzyStudio;

use Illuminate\Support\ServiceProvider;

class CloudzyStudioServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // The namespace is the addon's own: "cloudzy-studio::". The theme's
        // slug is "cloudzy", and one namespace must never stand for both.
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/resources/views', 'cloudzy-studio');
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }
}
