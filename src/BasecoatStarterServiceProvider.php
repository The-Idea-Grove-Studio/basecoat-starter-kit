<?php

namespace Ideagrovestudio\BasecoatStarter;

use Ideagrovestudio\BasecoatStarter\Console\InstallCommand;
use Ideagrovestudio\BasecoatStarter\Console\StyleCommand;
use Illuminate\Support\ServiceProvider;

class BasecoatStarterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
                StyleCommand::class,
            ]);
        }
    }

    public function boot(): void
    {
        //
    }
}
