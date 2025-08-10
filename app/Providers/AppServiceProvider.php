<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Application;
use App\Models\Scholarship;
use App\Models\Disbursement;
use App\Policies\ApplicationPolicy;
use App\Policies\ScholarshipPolicy;
use App\Policies\DisbursementPolicy;
use App\Repositories\ApplicationRepository;
use App\Repositories\ScholarshipRepository;
use App\Services\ApplicationService;
use App\Services\ScholarshipService;
use App\Services\FinancialService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repositories
        $this->app->bind(ApplicationRepository::class, function ($app) {
            return new ApplicationRepository(new Application());
        });

        $this->app->bind(ScholarshipRepository::class, function ($app) {
            return new ScholarshipRepository(new Scholarship());
        });

        // Bind services
        $this->app->bind(ApplicationService::class, function ($app) {
            return new ApplicationService($app->make(ApplicationRepository::class));
        });

        $this->app->bind(ScholarshipService::class, function ($app) {
            return new ScholarshipService($app->make(ScholarshipRepository::class));
        });

        $this->app->bind(FinancialService::class, function ($app) {
            return new FinancialService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(Application::class, ApplicationPolicy::class);
        Gate::policy(Scholarship::class, ScholarshipPolicy::class);
        Gate::policy(Disbursement::class, DisbursementPolicy::class);
    }
}
