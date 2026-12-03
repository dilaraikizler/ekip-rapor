<?php
namespace App\Filament\Pages;

use App\Services\Workspace;
use Illuminate\Support\Facades\DB;

class ProjectReports extends ProjectOverview
{
    protected static ?string $slug='{project}/raporlar';
    protected string $view='reports';
    protected function getViewData(): array
    {
        $p=Workspace::project($this->project);
        $reports=DB::table('report')->whereJsonContains('projects',$p->id)->orderByDesc('end')->orderByDesc('id')->get();
        $run=DB::table('report_runs')->where('scope',$p->id)->where(function($q){
            $q->whereIn('status',['queued','working'])->orWhere('id',(int)request('islem'));
        })->orderByDesc('id')->first();
        return compact('p','reports','run');
    }
}
