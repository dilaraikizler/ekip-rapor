<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Archive extends Page
{
    protected static ?string $slug='arsiv';
    protected static ?string $title='Rapor arşivi';
    protected static ?int $navigationSort=2;
    protected string $view='archive';
    protected function getViewData(): array
    {
        return ['reports'=>DB::table('report')->whereIn('state',['Gönderildi','Gönderildi (ekip onayı)'])
            ->orderByDesc('sent')->orderByDesc('id')->get()];
    }
}
