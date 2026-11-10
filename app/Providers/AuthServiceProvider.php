<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\LetterRequest;
use App\Policies\LetterRequestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

final class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        LetterRequest::class => LetterRequestPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Optionally define additional gates here if needed
        // Gate::define('manage-letter-requests', function (User $user) {
        //     return $user->isAdmin() || $user->isUniversity();
        // });
    }
}