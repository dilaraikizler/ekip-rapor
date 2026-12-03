<?php
namespace App\Providers;

use App\Filament\Pages\{Projects,Archive,ProjectOverview,ProjectReports};
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\{EncryptCookies,AddQueuedCookiesToResponse};
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Filament\Http\Middleware\DispatchServingFilamentEvent;

class SeyirPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel->default()->id('seyir')->path('')->brandName('Seyir')
            ->renderHook(\Filament\View\PanelsRenderHook::HEAD_END,fn()=>view('assets'))
            ->colors(['primary'=>Color::Teal])->darkMode(false)->topNavigation()
            ->pages([Projects::class,Archive::class,ProjectReports::class,ProjectOverview::class])
            ->middleware([EncryptCookies::class,AddQueuedCookiesToResponse::class,StartSession::class,
                ShareErrorsFromSession::class,VerifyCsrfToken::class,SubstituteBindings::class,
                DispatchServingFilamentEvent::class]);
    }
}
