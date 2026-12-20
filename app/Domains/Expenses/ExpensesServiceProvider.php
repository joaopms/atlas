<?php

namespace App\Domains\Expenses;

use Illuminate\Support\ServiceProvider;

class ExpensesServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     */
    protected string $namespace = 'App\Domains\Expenses\Http\Controllers';

    public function register(): void
    {
        $this->loadMigrationsFrom(app_path('Domains/Expenses/database/migrations'));
    }

    public function boot(): void
    {
        parent::register();
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }

    /**
     * Get the listener directories that should be used to discover events.
     */
    protected function discoverEventsWithin(): array
    {
        return [
            __DIR__.'\Listeners',
        ];
    }
}
