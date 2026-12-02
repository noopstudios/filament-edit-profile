<?php

namespace NoopStudios\FilamentEditProfile\Tests\Fixtures;

use Filament\Panel;
use Filament\PanelProvider;
use NoopStudios\FilamentEditProfile\FilamentEditProfilePlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->emailChangeVerification()
            ->plugin(FilamentEditProfilePlugin::make());
    }
}
