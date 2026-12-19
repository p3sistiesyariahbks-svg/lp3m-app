<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use AhmedAbdelrhman\FilamentMediaGallery\FilamentMediaGalleryPlugin;
use App\Filament\Workspace\Pages\Auth\EditProfile;
use App\Filament\Workspace\Pages\Auth\Login;
use App\Filament\Workspace\Pages\Auth\Register;
use App\Filament\Workspace\Pages\Auth\RequestPasswordReset;
use App\Filament\Workspace\Pages\Auth\ResetPassword;
use App\Filament\Workspace\Pages\Dashboard;
use App\Filament\Workspace\Resources\Placements\PlacementResource;
use App\Filament\Workspace\Resources\Programs\ProgramResource;
use App\Filament\Workspace\Resources\Registrations\RegistrationResource;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use App\Settings\AppearanceSettings;
use AzGasim\FilamentUnsavedChangesModal\FilamentUnsavedChangesModalPlugin;
use Caresome\FilamentAuthDesigner\AuthDesignerPlugin;
use Caresome\FilamentAuthDesigner\Data\AuthPageConfig;
use Caresome\FilamentAuthDesigner\Enums\MediaPosition;
use Cog\Laravel\Ban\Http\Middleware\LogsOutBannedUser;
use Filament\Actions\Action;
use Filament\Enums\DatabaseNotificationsPosition;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Platform;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\View\TablesIconAlias;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use function Filament\Support\original_request;

final class WorkspacePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('workspace')
            ->path('workspace')
            ->topNavigation()
            ->unsavedChangesAlerts()
            ->viteTheme('resources/css/filament/workspace/theme.css')
            ->login(Login::class)
            ->registration(Register::class)
            ->passwordReset(RequestPasswordReset::class, ResetPassword::class)
            ->profile(EditProfile::class, isSimple: false)
            ->userMenuItems([
                'logout' => fn (Action $action): Action => $action
                    ->visible(fn (): bool => ! auth()->user()->isImpersonated()),
                Action::make('leaveImpersonation')
                    ->label('Leave Impersonation')
                    ->icon(Heroicon::ArrowLeftEndOnRectangle)
                    ->url(fn (): string => route('impersonate.leave'))
                    ->visible(fn (): bool => auth()->user()->isImpersonated()),
            ])
            ->loginRouteSlug('login')
            ->registrationRouteSlug('register')
            ->passwordResetRoutePrefix('password-reset')
            ->requestPasswordResetRouteSlug('request')
            ->resetPasswordRouteSlug('reset')
            ->colors([])
            ->icons([
                TablesIconAlias::COLUMNS_COLLAPSE_BUTTON => Heroicon::ChevronUp,
            ])
            ->databaseNotifications(position: DatabaseNotificationsPosition::Topbar)
            ->databaseNotificationsPollingInterval('30s')
            ->discoverResources(in: app_path('Filament/Workspace/Resources'), for: 'App\Filament\Workspace\Resources')
            ->discoverPages(in: app_path('Filament/Workspace/Pages'), for: 'App\Filament\Workspace\Pages')
            ->pages([])
            ->discoverWidgets(in: app_path('Filament/Workspace/Widgets'), for: 'App\Filament\Workspace\Widgets')
            ->widgets([])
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
                LogsOutBannedUser::class,
            ])
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->items([
                        NavigationItem::make(Dashboard::getNavigationLabel())
                            ->icon(Dashboard::getNavigationIcon())
                            ->activeWhen(fn (): bool => original_request()->routeIs('filament.workspace.pages.dashboard'))
                            ->url(fn (): string => Dashboard::getUrl()),
                    ])
                    ->groups([
                        NavigationGroup::make('Fieldwork')
                            ->items([
                                ...PlacementResource::getNavigationItems(),
                                ...RegistrationResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make()
                            ->items([
                                ...ProgramResource::getNavigationItems(),
                                NavigationItem::make(SupervisionResource::getNavigationLabel())
                                    ->icon(SupervisionResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.workspace.resources.supervisions.*'))
                                    ->url(fn (): string => SupervisionResource::getUrl('index'))
                                    ->visible(fn (): bool => SupervisionResource::canAccess()),
                            ]),
                    ]);
            })
            ->plugins([
                AuthDesignerPlugin::make()
                    ->defaults(fn (AuthPageConfig $config) => $config
                        ->media(
                            media: transform(
                                app(AppearanceSettings::class)->media_path,
                                fn (string $path) => Storage::disk('public')->url($path),
                            ),
                            alt: app(AppearanceSettings::class)->media_alt,
                        )
                        ->mediaPosition(app(AppearanceSettings::class)->layout_style)
                        ->mediaSize(app(AppearanceSettings::class)->media_size)
                        ->blur(app(AppearanceSettings::class)->blur)
                    )
                    ->login(fn (AuthPageConfig $config) => $config
                        ->usingPage(Login::class)
                    )
                    ->registration(fn (AuthPageConfig $config) => $config
                        ->usingPage(Register::class)
                    )
                    ->passwordReset(fn (AuthPageConfig $config) => $config
                        ->mediaPosition(MediaPosition::Left)
                        ->usingPage(RequestPasswordReset::class)
                        ->usingResetPage(ResetPassword::class)
                    ),
                FilamentUnsavedChangesModalPlugin::make()
                    ->modalWidth('md')
                    ->modalIcon(Heroicon::OutlinedExclamationTriangle)
                    ->modalIconColor('warning')
                    ->stayButtonColor('gray')
                    ->leaveButtonColor('danger'),
                FilamentMediaGalleryPlugin::make(),
            ])
            ->globalSearchFieldSuffix(fn (): ?string => match (Platform::detect()) {
                Platform::Windows, Platform::Linux => 'CTRL+K',
                Platform::Mac => '⌘K',
                default => null,
            })
            ->bootUsing(function (Panel $panel): void {
                $panel->defaultThemeMode(app(AppearanceSettings::class)->default_theme);
            });
    }
}
