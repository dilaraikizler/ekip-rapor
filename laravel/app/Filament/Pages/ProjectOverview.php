<?php
namespace App\Filament\Pages;

use App\Services\Workspace;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;

class ProjectOverview extends Page
{
    protected static ?string $slug='{project}';
    protected static bool $shouldRegisterNavigation=false;
    protected string $view='overview';
    #[Locked] public string $project;
    public function mount(string $project): void { $this->project=$project; Workspace::project($project); }
    public function getTitle(): string { return Workspace::project($this->project)->name; }
    protected function getViewData(): array
    {
        $p=Workspace::project($this->project);
        $auto=DB::table('automatic_status')->where('p',$p->id)->first();
        $notes=DB::table('note')->where('p',$p->id)->orderByDesc('day')->orderByDesc('id')->get();
        try { $commits=Workspace::commits($p,limit:50); $documents=Workspace::documents($p); $gitError=null; }
        catch(\Throwable){$commits=[];$documents=[];$gitError='Git klasörüne erişilemedi.';}
        return compact('p','auto','notes','commits','documents','gitError');
    }
}
