<?php

namespace App\Providers;

use App\Models\EducationFee;
use App\Models\SchoolProfile;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('layouts.app', function ($view) {
            $view->with([
                'layoutProfile' => SchoolProfile::first(),
                'activeAcademicYear' => EducationFee::resolveAcademicYear(),
            ]);
        });

        Filament::registerStyles([
            asset('css/admin-theme.css'),
        ]);

        Filament::registerNavigationGroups([
            NavigationGroup::make('CMS Website')
                ->icon('heroicon-o-collection')
                ->collapsible(),
            NavigationGroup::make('Album Galeri')
                ->icon('heroicon-o-photograph')
                ->collapsible()
                ->collapsed(),
        ]);
    }
}
