<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use AhmedAbdelrhman\FilamentMediaGallery\FilamentMediaGalleryPlugin;
use App\Filament\Admin\Clusters\Settings\SettingsCluster;
use App\Filament\Admin\Pages\Analytics;
use App\Filament\Admin\Pages\Auth\EditProfile;
use App\Filament\Admin\Pages\Auth\Login;
use App\Filament\Admin\Pages\Auth\RequestPasswordReset;
use App\Filament\Admin\Pages\Auth\ResetPassword;
use App\Filament\Admin\Pages\Dashboard;
use App\Filament\Admin\Pages\ManageGeneral;
use App\Filament\Admin\Pages\Recap;
use App\Filament\Admin\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Admin\Resources\Announcements\AnnouncementResource;
use App\Filament\Admin\Resources\Backups\BackupResource;
use App\Filament\Admin\Resources\Departments\DepartmentResource;
use App\Filament\Admin\Resources\DocumentCategories\DocumentCategoryResource;
use App\Filament\Admin\Resources\Documents\DocumentResource;
use App\Filament\Admin\Resources\GalleryCategories\GalleryCategoryResource;
use App\Filament\Admin\Resources\GalleryPhotos\GalleryPhotoResource;
use App\Filament\Admin\Resources\GalleryVideos\GalleryVideoResource;
use App\Filament\Admin\Resources\Locations\LocationResource;
use App\Filament\Admin\Resources\Menus\MenuResource;
use App\Filament\Admin\Resources\News\NewsResource;
use App\Filament\Admin\Resources\NewsCategories\NewsCategoryResource;
use App\Filament\Admin\Resources\Pages\PageResource;
use App\Filament\Admin\Resources\Partners\PartnerResource;
use App\Filament\Admin\Resources\Periods\PeriodResource;
use App\Filament\Admin\Resources\Programs\ProgramResource;
use App\Filament\Admin\Resources\Registrations\RegistrationResource;
use App\Filament\Admin\Resources\Users\UserResource;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\MenuLocation;
use App\Models\Page;
use App\Settings\AppearanceSettings;
use AzGasim\FilamentUnsavedChangesModal\FilamentUnsavedChangesModalPlugin;
use Caresome\FilamentAuthDesigner\AuthDesignerPlugin;
use Caresome\FilamentAuthDesigner\Data\AuthPageConfig;
use Caresome\FilamentAuthDesigner\Enums\MediaPosition;
use Cog\Laravel\Ban\Http\Middleware\LogsOutBannedUser;
use Datlechin\FilamentMenuBuilder\FilamentMenuBuilderPlugin;
use Datlechin\FilamentMenuBuilder\MenuPanel\ModelMenuPanel;
use Datlechin\FilamentMenuBuilder\MenuPanel\StaticMenuPanel;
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

final class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->unsavedChangesAlerts()
            ->sidebarCollapsibleOnDesktop()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login(Login::class)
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
            ->passwordResetRoutePrefix('password-reset')
            ->requestPasswordResetRouteSlug('request')
            ->resetPasswordRouteSlug('reset')
            ->colors([])
            ->icons([
                TablesIconAlias::COLUMNS_COLLAPSE_BUTTON => Heroicon::ChevronUp,
            ])
            ->databaseNotifications(position: DatabaseNotificationsPosition::Topbar)
            ->databaseNotificationsPollingInterval('30s')
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->discoverClusters(in: app_path('Filament/Admin/Clusters'), for: 'App\Filament\Admin\Clusters')
            ->pages([])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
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
                            ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.pages.dashboard'))
                            ->url(fn (): string => Dashboard::getUrl()),
                    ])
                    ->groups([
                        NavigationGroup::make('News')
                            ->items([
                                NavigationItem::make('Add News')
                                    ->icon(Heroicon::OutlinedPlus)
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.news.create'))
                                    ->url(fn (): string => NewsResource::getUrl('create')),
                                NavigationItem::make(NewsResource::getNavigationLabel())
                                    ->icon(NewsResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs([
                                        'filament.admin.resources.news.index',
                                        'filament.admin.resources.news.edit',
                                    ]))
                                    ->url(fn (): string => NewsResource::getUrl('index')),
                                ...NewsCategoryResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Pages')
                            ->items([
                                NavigationItem::make('Add Page')
                                    ->icon(Heroicon::OutlinedPlus)
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.pages.create'))
                                    ->url(fn (): string => PageResource::getUrl('create')),
                                NavigationItem::make(PageResource::getNavigationLabel())
                                    ->icon(PageResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs([
                                        'filament.admin.resources.pages.index',
                                        'filament.admin.resources.pages.edit',
                                    ]))
                                    ->url(fn (): string => PageResource::getUrl('index')),
                            ]),
                        NavigationGroup::make('Announcements')
                            ->items([
                                NavigationItem::make('Add Announcement')
                                    ->icon(Heroicon::OutlinedPlus)
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.announcements.create'))
                                    ->url(fn (): string => AnnouncementResource::getUrl('create')),
                                NavigationItem::make(AnnouncementResource::getNavigationLabel())
                                    ->icon(AnnouncementResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs([
                                        'filament.admin.resources.announcements.index',
                                        'filament.admin.resources.announcements.edit',
                                    ]))
                                    ->url(fn (): string => AnnouncementResource::getUrl('index')),
                            ]),
                        NavigationGroup::make('Documents')
                            ->items([
                                NavigationItem::make('Add Document')
                                    ->icon(Heroicon::OutlinedPlus)
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.documents.create'))
                                    ->url(fn (): string => DocumentResource::getUrl('create')),
                                NavigationItem::make(DocumentResource::getNavigationLabel())
                                    ->icon(DocumentResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs([
                                        'filament.admin.resources.documents.index',
                                        'filament.admin.resources.documents.edit',
                                    ]))
                                    ->url(fn (): string => DocumentResource::getUrl('index')),
                                ...DocumentCategoryResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Gallery')
                            ->items([
                                ...GalleryPhotoResource::getNavigationItems(),
                                ...GalleryVideoResource::getNavigationItems(),
                                ...GalleryCategoryResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Partners')
                            ->items([
                                NavigationItem::make('Add Partner')
                                    ->icon(Heroicon::OutlinedPlus)
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.partners.create'))
                                    ->url(fn (): string => PartnerResource::getUrl('create')),
                                NavigationItem::make(PartnerResource::getNavigationLabel())
                                    ->icon(PartnerResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs([
                                        'filament.admin.resources.partners.index',
                                        'filament.admin.resources.partners.edit',
                                    ]))
                                    ->url(fn (): string => PartnerResource::getUrl('index')),
                            ]),
                        NavigationGroup::make('Activity')
                            ->items([
                                NavigationItem::make(DepartmentResource::getNavigationLabel())
                                    ->icon(DepartmentResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.departments.*'))
                                    ->url(fn (): string => DepartmentResource::getUrl('index'))
                                    ->visible(fn (): bool => DepartmentResource::canAccess()),
                                NavigationItem::make(LocationResource::getNavigationLabel())
                                    ->icon(LocationResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.locations.*'))
                                    ->url(fn (): string => LocationResource::getUrl('index'))
                                    ->visible(fn (): bool => LocationResource::canAccess()),
                                NavigationItem::make(PeriodResource::getNavigationLabel())
                                    ->icon(PeriodResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.periods.*'))
                                    ->url(fn (): string => PeriodResource::getUrl('index'))
                                    ->visible(fn (): bool => PeriodResource::canAccess()),
                                NavigationItem::make(RegistrationResource::getNavigationLabel())
                                    ->icon(RegistrationResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.registrations.*'))
                                    ->url(fn (): string => RegistrationResource::getUrl('index'))
                                    ->visible(fn (): bool => RegistrationResource::canAccess()),
                                NavigationItem::make(ProgramResource::getNavigationLabel())
                                    ->icon(ProgramResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.programs.*'))
                                    ->url(fn (): string => ProgramResource::getUrl('index'))
                                    ->visible(fn (): bool => ProgramResource::canAccess()),
                                NavigationItem::make(Recap::getNavigationLabel())
                                    ->icon(Recap::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.pages.recap'))
                                    ->url(fn (): string => Recap::getUrl())
                                    ->visible(fn (): bool => Recap::canAccess()),
                            ]),
                        NavigationGroup::make('Administrator')
                            ->items([
                                NavigationItem::make(MenuResource::getNavigationLabel())
                                    ->icon(MenuResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.menus.*'))
                                    ->url(fn (): string => MenuResource::getUrl('index'))
                                    ->visible(fn (): bool => MenuResource::canAccess()),
                                NavigationItem::make(UserResource::getNavigationLabel())
                                    ->icon(UserResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.users.*'))
                                    ->url(fn (): string => UserResource::getUrl('index'))
                                    ->visible(fn (): bool => UserResource::canAccess()),
                                NavigationItem::make(ActivityLogResource::getNavigationLabel())
                                    ->icon(ActivityLogResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.activity-logs.*'))
                                    ->url(fn (): string => ActivityLogResource::getUrl('index'))
                                    ->visible(fn (): bool => ActivityLogResource::canAccess()),
                                NavigationItem::make(Analytics::getNavigationLabel())
                                    ->icon(Analytics::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.pages.analytics'))
                                    ->url(fn (): string => Analytics::getUrl())
                                    ->visible(fn (): bool => Analytics::canAccess()),
                                NavigationItem::make(BackupResource::getNavigationLabel())
                                    ->icon(BackupResource::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.resources.backups.*'))
                                    ->url(fn (): string => BackupResource::getUrl('index'))
                                    ->visible(fn (): bool => BackupResource::canAccess()),
                                NavigationItem::make(SettingsCluster::getNavigationLabel())
                                    ->icon(SettingsCluster::getNavigationIcon())
                                    ->activeWhen(fn (): bool => original_request()->routeIs('filament.admin.settings.*'))
                                    ->url(fn (): string => ManageGeneral::getUrl())
                                    ->visible(fn (): bool => ManageGeneral::canAccess()),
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
                FilamentMenuBuilderPlugin::make()
                    ->addLocations([
                        'header' => 'Header',
                        'footer' => 'Footer',
                    ])
                    ->addMenuPanels([
                        ModelMenuPanel::make()
                            ->model(Page::class),
                        StaticMenuPanel::make()
                            ->add('Home', '/')
                            ->add('News', '/news')
                            ->add('Document', '/documents')
                            ->add('Photo', '/gallery/photos')
                            ->add('Video', '/gallery/videos')
                            ->add('Contact', '/contact'),
                    ])
                    ->showCustomLinkPanel()
                    ->showCustomTextPanel()
                    ->addMenuFields([])
                    ->addMenuItemFields([])
                    ->navigationLabel('Menus')
                    ->navigationGroup('Administrator')
                    ->navigationIcon('heroicon-o-bars-3')
                    ->navigationSort(0)
                    ->navigationCountBadge(false)
                    ->enableIndentActions()
                    ->maxDepth(2)
                    ->translatable([])
                    ->translatableMenuFields([])
                    ->translatableMenuItemFields([])
                    ->usingMenuModel(Menu::class)
                    ->usingMenuItemModel(MenuItem::class)
                    ->usingMenuLocationModel(MenuLocation::class)
                    ->usingResource(MenuResource::class),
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
