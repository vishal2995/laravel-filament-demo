<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Middleware\EnsureAdmin;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;
use Joaopaulolndev\FilamentEditProfile\FilamentEditProfilePlugin;
use Filament\Navigation\MenuItem;
use Joaopaulolndev\FilamentEditProfile\Pages\EditProfilePage;
use Joaopaulolndev\FilamentEditEnv\FilamentEditEnvPlugin;
use Joaopaulolndev\FilamentWorldClock\FilamentWorldClockPlugin;
use Joaopaulolndev\FilamentGeneralSettings\FilamentGeneralSettingsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                FilamentApexChartsPlugin::make(),
                FilamentGeneralSettingsPlugin::make()
                    ->canAccess(fn() => auth()->user()->id === 1)
                    ->setSort(3)
                    ->setIcon('heroicon-o-cog')
                    ->setNavigationGroup('Settings')
                    ->setTitle('General Settings')
                    ->setNavigationLabel('General Settings'),
                FilamentEditProfilePlugin::make()
                        ->slug('my-profile')
                        ->setTitle('My Profile')
                        ->setNavigationLabel('My Profile')
                        ->setNavigationGroup('Group Profile')
                        ->setIcon('heroicon-o-user')
                        ->setSort(10)
                        ->canAccess(fn() => auth()->user()->id === 1)
                        ->shouldRegisterNavigation(false)
                        ->shouldShowEmailForm()
                        ->shouldShowDeleteAccountForm(false)
                        ->shouldShowSanctumTokens()
                        ->shouldShowBrowserSessionsForm()
                        ->shouldShowAvatarForm(),
                FilamentEditEnvPlugin::make()
                        ->showButton(fn() => auth()->user()->id === 1)
                        ->setIcon('heroicon-o-cog'),
                FilamentWorldClockPlugin::make()
                        ->timezones([
                            'America/New_York',
                            'America/Sao_Paulo',
                            'Asia/Tokyo',
                        ])
                        ->setTimeFormat('H:i')
                        ->shouldShowTitle(false)
                        ->setTitle('Hours')
                        ->setDescription('Different description')
                        ->setQuantityPerRow(1)
                        ->setColumnSpan('full')
                        ->setSort(10),
                ])
                ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
                ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
                ->pages([
                    Pages\Dashboard::class,
                ])
                ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
                ->widgets([
                    Widgets\AccountWidget::class,
            ])->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureAdmin::class,               
        ])->userMenuItems([
            'profile' => MenuItem::make()->label(fn() => auth()->user()->name)
                                        ->url(fn (): string => EditProfilePage::getUrl())
                                        ->icon('heroicon-m-user-circle')
                                        ->visible(function (): bool {
                                                return auth()->user()->exists();
                                        }),
            ]);
    }
}
