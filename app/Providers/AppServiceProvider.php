<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Student;
use App\Observers\StudentObserver;
use Illuminate\Auth\Access\Gate;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate as FacadesGate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Student::observe(StudentObserver::class);
        FacadesGate::define('isstudent', function ($user) {
            return $user->role === 'user';
        });
    }
}
