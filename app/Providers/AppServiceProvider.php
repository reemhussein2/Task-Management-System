<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use App\Observers\TaskObserver;
use App\Policies\CommentPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Gate::policy(TaskComment::class, CommentPolicy::class);

        Task::observe(TaskObserver::class);

        Gate::before(function (User $user) {
            return $user->isAdmin() ? true : null;
        });
    }
}