<?php

namespace Jponchiroli\LaravelBase\Console;

use Illuminate\Filesystem\Filesystem;

/**
 * Shared by the commands that need routes/api.php; expects to be used in an Illuminate Command.
 */
trait EnsuresApiRoutes
{
    protected function ensureApiRoutes(Filesystem $files): void
    {
        if ($files->exists(base_path('routes/api.php'))) {
            return;
        }

        $this->call('install:api', ['--no-interaction' => true]);

        if (! $files->exists(base_path('routes/api.php'))) {
            $this->warn('routes/api.php was not created. Run php artisan install:api manually.');
        }
    }
}
