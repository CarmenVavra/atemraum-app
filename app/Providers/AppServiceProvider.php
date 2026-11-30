<?php

namespace App\Providers;

use App\Models\User;
use Carbon\Carbon;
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
        Model::preventLazyLoading(! $this->app->isProduction());
        Carbon::setLocale(config('app.locale'));

        // Alle nutzerbezogenen Datensätze dürfen nur von ihrer Besitzerin/ihrem Besitzer verändert werden.
        Gate::define('own', fn (User $user, mixed $model = null) => $model instanceof Model
            && $model->exists
            && (int) $model->getAttribute('user_id') === (int) $user->getKey());
    }
}
