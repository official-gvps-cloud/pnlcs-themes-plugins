<?php

namespace Modules\Addons\CloudzyStudio;

use Illuminate\Support\ServiceProvider;

class CloudzyStudioServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/resources/views', 'cloudzy');
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }
}
