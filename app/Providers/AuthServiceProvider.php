<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('access-admin', function (User $user): bool {
            return $user->canAccessAdminPanel();
        });

        Gate::define('manage-content', function (User $user): bool {
            $isLocalRolelessAdmin = app()->environment(['local', 'testing'])
                && is_null($user->role_id)
                && $user->canAccessAdminPanel();

            return $user->hasPermission('*')
                || $user->hasPermission('cms.manage')
                || $user->hasPermission('content.manage')
                || $isLocalRolelessAdmin;
        });

        Gate::define('ppdb.view', function (User $user): bool {
            $isLocalRolelessAdmin = app()->environment(['local', 'testing'])
                && is_null($user->role_id)
                && $user->canAccessAdminPanel();

            return $user->hasPermission('*')
                || $user->hasPermission('cms.manage')
                || $user->hasPermission('ppdb.view')
                || $isLocalRolelessAdmin;
        });

        Gate::define('ppdb.export', function (User $user): bool {
            $isLocalRolelessAdmin = app()->environment(['local', 'testing'])
                && is_null($user->role_id)
                && $user->canAccessAdminPanel();

            return $user->hasPermission('*')
                || $user->hasPermission('cms.manage')
                || $user->hasPermission('ppdb.export')
                || $isLocalRolelessAdmin;
        });

        Gate::define('ppdb.update-status', function (User $user): bool {
            $isLocalRolelessAdmin = app()->environment(['local', 'testing'])
                && is_null($user->role_id)
                && $user->canAccessAdminPanel();

            return $user->hasPermission('*')
                || $user->hasPermission('cms.manage')
                || $user->hasPermission('ppdb.update_status')
                || $isLocalRolelessAdmin;
        });
    }
}
