<?php

namespace App\Providers;

use App\Contracts\NotifierInterface;
use App\Contracts\UtilityServiceInterface;
use App\Http\Controllers\AdminController;
use App\Services\AppUtilityService;
use App\Services\SmsNotifier;
use Illuminate\Support\ServiceProvider;

class UtilityServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // C'est le binding standard (binding simple)
        $this->app->bind(
            UtilityServiceInterface::class,  // Le Contrat (ce que vous demandez)
            AppUtilityService::class         // L'Implémentation (ce que Laravel donne)
        );

        // Binding Contextuel : pour le AdminController seulement
        $this->app->when(AdminController::class) // QUAND cette classe consomme...
        ->needs(NotifierInterface::class) // ...cette Interface...
        ->give(SmsNotifier::class); // ...ALORS donne cette Implémentation.
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
