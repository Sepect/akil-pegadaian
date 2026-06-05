<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Eloquent\LocationRepository;
use App\Repositories\Interfaces\KendaraanRepositoryInterface;
use App\Repositories\Eloquent\KendaraanRepository;
use App\Repositories\Interfaces\LogTransaksiRepositoryInterface;
use App\Repositories\Eloquent\LogTransaksiRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LocationRepositoryInterface::class, LocationRepository::class);
        $this->app->bind(KendaraanRepositoryInterface::class, KendaraanRepository::class);
        $this->app->bind(LogTransaksiRepositoryInterface::class, LogTransaksiRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
