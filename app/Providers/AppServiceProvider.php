<?php

namespace App\Providers;

use App\Services\Contracts\ExamReportServiceInterface;
use App\Services\ExamReportService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ExamReportServiceInterface::class, ExamReportService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
