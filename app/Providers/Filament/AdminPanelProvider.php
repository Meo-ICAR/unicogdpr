<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\GdprStatsWidget;
use App\Filament\Widgets\HighRiskDpiaWidget;
use App\Http\Middleware\RememberLastTenant;
use App\Models\Company;
use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')

            ->navigationGroups([
                // In cima alla sidebar: le anagrafiche/entità operative più
                // consultate quotidianamente (reclami, clienti, azienda,
                // personale, fornitori), nell'ordine richiesto.
                NavigationGroup::make('Panoramica')
                    ->collapsible(false),

                NavigationGroup::make('Governance & Accountability')
                  //  ->icon('heroicon-o-shield-check')
                    ->collapsible(true),

                NavigationGroup::make('IT & Software')
                    ->collapsible(true)
                    ->collapsed(true),

                NavigationGroup::make('Configurazione & Tabellari')
                  //  ->icon('heroicon-o-cog-6-tooth')
                    ->collapsible(true)
                    ->collapsed(true),

                NavigationGroup::make('Configurazioni')
                    ->collapsible(true)
                    ->collapsed(true),

                NavigationGroup::make('Gestione Liste & Consensi')
                  //  ->icon('heroicon-o-queue-list')
                    ->collapsible(true)
                    ->collapsed(true),

                NavigationGroup::make('Documentazione')
                    ->collapsible(true)
                    ->collapsed(true),

                NavigationGroup::make('Manuali')
                    ->collapsible(true)
                    ->collapsed(true),
            ])

            ->navigationItems([
                NavigationItem::make('Manuale Tecnico')
                    ->group('Manuali')
                    ->icon('heroicon-o-code-bracket-square')
                    ->url(fn () => route('filament.admin.pages.manuale-tecnico'))
                    ->openUrlInNewTab()
                    ->sort(1),

                NavigationItem::make('Manuale Operativo (PDF)')
                    ->group('Manuali')
                    ->icon('heroicon-o-document-text')
                    ->url(fn () => route('filament.admin.pages.manuale'))
                    ->openUrlInNewTab()
                    ->sort(2),

                NavigationItem::make('Manuale Utente')
                    ->group('Manuali')
                    ->icon('heroicon-o-book-open')
                    ->url(fn () => route('filament.admin.pages.manuale-utente'))
                    ->openUrlInNewTab()
                    ->sort(3),

                NavigationItem::make('Prompt Vibe Coding')
                    ->group('Documentazione')
                    ->icon('heroicon-o-sparkles')
                    ->url(fn () => route('filament.admin.pages.prompt-vibe-coding'))
                    ->openUrlInNewTab()
                    ->sort(4),
            ])

            ->login()
            ->plugin(
                FilamentSocialitePlugin::make()
                    // Collega un account già presente (stessa email). Non crea utenti:
                    // gli accessi al pannello li assegna un amministratore.
                    ->registration(fn (string $provider, SocialiteUserContract $oauthUser, ?Authenticatable $user): bool => $user !== null)
                    ->providers([
                        Provider::make('microsoft')
                            ->label('Microsoft')
                            ->icon('fab-microsoft')
                            ->color(Color::hex('#0078D4'))
                            ->outlined(false)
                            ->stateless(false),
                        Provider::make('google')
                            ->label('Google')
                            ->icon('fab-google')
                            ->color(Color::hex('#4285F4'))
                            ->outlined(false)
                            ->stateless(false),
                    ])
            )
            ->tenant(Company::class)
        // Regola il reindirizzamento al login: se esiste un'ultima company, va direttamente su quella
            ->homeUrl(function () {
                $user = auth()->user();
                if ($user && $user->last_company_id) {
                    return url("/admin/{$user->last_company_id}");
                }

                return url('/admin');
            })
            ->tenantMenuItems([
                // Aggiunge la voce nel menu profilo per passare alla selezione aziende
                'select' => MenuItem::make()
                    ->label('Cambia Azienda')
                    ->icon('heroicon-o-building-office'),
            ])
            ->tenantMiddleware([
                RememberLastTenant::class,
            ], isPersistent: true)

            ->brandName('UnicoGDPR Compliance')
            ->brandLogo(asset('brand/logos/unico-gdpr.png'))
            ->brandLogoHeight('3.5rem')
            ->favicon(asset('brand/icons/unico-gdpr-64.png'))
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                GdprStatsWidget::class,
                HighRiskDpiaWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
