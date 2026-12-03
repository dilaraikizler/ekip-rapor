<?php
namespace App\Filament\Pages;

use App\Services\Workspace;
use Filament\Pages\Dashboard;
use Filament\Actions\Action;
use Filament\Forms\Components\{TextInput,Textarea};
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Projects extends Dashboard
{
    protected static ?string $title='Projeler';
    protected string $view='projects';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync')->label('GitHub’dan güncelle')->color('gray')->icon('heroicon-o-arrow-path')
                ->action(function(){Workspace::sync(); Notification::make()->title('Git kayıtları güncellendi.')->success()->send();}),
            Action::make('create')->label('Proje ekle')->icon('heroicon-o-plus')->modalHeading('Proje ekle')->modalSubmitActionLabel('Kaydet')->schema([
                TextInput::make('name')->label('Proje adı')->required()->unique(table:'project',column:'name'),
                Textarea::make('paths')->label('Yerel Git klasörleri')->helperText('Her satıra bir klasör yolu yazın.')->required()
            ])->action(function(array $data){
                $paths=[];
                foreach(preg_split('/\R/',$data['paths'],-1,PREG_SPLIT_NO_EMPTY) as $input){
                    $path=realpath(trim($input));
                    try{if(!$path) throw new \RuntimeException(); $paths[]=Workspace::git($path,['rev-parse','--show-toplevel']);}
                    catch(\Throwable){throw ValidationException::withMessages(['mountedActions.0.data.paths'=>'Geçerli bir yerel Git klasörü seçin.']);}
                }
                DB::table('project')->insert(['name'=>$data['name'],'paths'=>json_encode(array_values(array_unique($paths))),'stage'=>'Aşama girilmedi','gaps'=>'Açık iş girilmedi']);
            })
        ];
    }

    protected function getViewData(): array
    {
        $projects=Workspace::projects();
        $drafts=DB::table('report')->where('state','Taslak')->get(['projects']);
        foreach($projects as $p){
            $p->drafts=$drafts->filter(fn($r)=>in_array($p->id,json_decode($r->projects,true)))->count();
            if(!$p->manual) $p->stage=DB::table('automatic_status')->where('p',$p->id)->value('stage')??$p->stage;
        }
        return compact('projects');
    }
}
