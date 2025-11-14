<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Password;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Set the password reset token expiration time (in minutes)
        $this->app['config']->set('auth.passwords.users.expire', 60); // 60 minutes

        // Set the password reset token throttle (in seconds)
        $this->app['config']->set('auth.passwords.users.throttle', 60); // 60 seconds
        /**
         * Define Gate for admin user role
         * Returns true if user role is set to admin
         **/
        Gate::define('isAdmin', function($user) {
            return $user->role == 'admin';
        });
        /**
         * Define Gate for editor user role
         * Returns true if user role is set to editor
         **/
        Gate::define('isEditor', function($user) {
            return $user->role == 'staff';
        });
        /**
         * Define Gate for guest user role
         * Returns true if user role is set to guest
         **/
        Gate::define('isGuest', function($user) {
            return $user->role == 'guest';
        });

        Gate::define('isAuditor', function($user) {
            return $user->role == 'auditor';
        });
    }
}
