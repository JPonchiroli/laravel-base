<?php

namespace Jponchiroli\LaravelBase\Console;

use Illuminate\Filesystem\Filesystem;

/**
 * Shared by the commands that need routes/api.php; expects to be used in an Illuminate Command.
 */
trait EnsuresApiRoutes
{
    /** Marks where `make:domain` inserts the routes of each domain, inside the shared prefix group. */
    protected const ROUTES_MARKER = '// laravel-base:routes';

    protected function ensureApiRoutes(Filesystem $files): void
    {
        if ($files->exists(base_path('routes/api.php'))) {
            return;
        }

        $this->call('install:api', ['--no-interaction' => true]);

        if (! $files->exists(base_path('routes/api.php'))) {
            $this->warn('routes/api.php was not created. Run php artisan install:api manually.');

            return;
        }

        $prefix = trim((string) config('laravel-base.route_prefix'), '/');
        $marker = self::ROUTES_MARKER;

        $files->append(
            base_path('routes/api.php'),
            "\nRoute::prefix('{$prefix}')->group(function () {\n    {$marker}\n});\n",
        );
    }
}
