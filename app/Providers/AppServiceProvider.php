<?php

namespace App\Providers;

use App\Events\ProductLowStockAlert;
use App\Listeners\GenerateFillableAfterMigration;
use App\Listeners\SendLowStockNotification;
use App\Models\CustomerReview;
use App\Repositories\CustomerReviewRepository;
use App\Repository\Eloquent\ProductRepository;
use App\Repository\ProductRepositoryInterface;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
       $this->app->bind(ProductRepositoryInterface::class,ProductRepository::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            ProductLowStockAlert::class,
            SendLowStockNotification::class
        );
    }
}
