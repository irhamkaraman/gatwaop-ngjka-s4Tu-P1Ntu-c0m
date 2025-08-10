<?php

namespace App\Providers;

use App\Filament\Resources\CommunitySettingResource;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        Schema::defaultStringLength(191);
        Filament::serving(function () {
            Filament::registerNavigationGroups([
                'Pengaturan', // Pastikan grup ini ada
            ]);

            // Tambahkan item navigasi secara manual jika perlu
            Filament::registerNavigationItems([
                NavigationItem::make('Pengaturan Komunitas')
                    ->url(CommunitySettingResource::getUrl())
                    ->icon('heroicon-o-user-group')
                    ->group('Pengaturan')
                    ->sort(10), // Urutan dalam grup
            ]);
        });
    }
}
