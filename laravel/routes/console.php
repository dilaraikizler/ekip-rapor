<?php
use App\Jobs\RefreshProject;
use App\Services\{Reports,Workspace};
use Illuminate\Support\Facades\{Artisan,DB,Schedule};

Artisan::command('seyir:rapor {mode} {--day=} {--previous-day} {--sync} {--send}',function(){
    $kind=match($this->argument('mode')){'daily'=>'Günlük','weekly'=>'Haftalık',default=>throw new InvalidArgumentException('Geçersiz rapor türü.')};
    $end=\Carbon\CarbonImmutable::parse($this->option('day')?:now()->toDateString());
    if($this->option('previous-day')) $end=$end->subDay();
    if($this->option('sync')) Workspace::sync();
    $key=Workspace::period($kind,$end->toDateString())+['scope'=>0];
    $id=Reports::generate($key);
    if($id && $this->option('send') && DB::table('report')->where(['id'=>$id,'state'=>'Taslak'])->exists()){
        Reports::send($id,Workspace::settings()['recipient']??'');
    }
    $this->info($id?"Rapor #$id":'Dönemde kayıt yok.');
});
Artisan::command('seyir:devral',function(){
    foreach(DB::table('report')->where('state','Taslak')->get() as $r){
        if(str_starts_with($r->fingerprint??'','php1:')) continue;
        $key=array_intersect_key((array)$r,array_flip(['kind','start','end','scope']));
        $sources=Reports::sources($key);
        DB::table('report')->where(['id'=>$r->id,'fingerprint'=>$r->fingerprint])->update(['fingerprint'=>Reports::signature($sources)]);
    }
    $this->info('Mevcut taslaklar ve dönem kayıtları eşleştirildi.');
});
Schedule::call(function(){
    foreach(Workspace::projects() as $p) RefreshProject::dispatch($p->id)->onQueue('maintenance');
    $today=now()->toDateString();
    $periods=DB::table('report')->where('state','Taslak')->get(['kind','end','scope'])->map(fn($r)=>(array)$r)->all();
    foreach(['Günlük','Haftalık'] as $kind) $periods[]=['kind'=>$kind,'end'=>$today,'scope'=>0];
    foreach($periods as $period){
        $key=Workspace::period($period['kind'],$period['end'])+['scope'=>$period['scope']];
        if(DB::table('dismissed_draft')->where($key)->exists()) continue;
        $r=DB::table('report')->where($key)->first();
        if($r && $r->state!=='Taslak') continue;
        $sources=Reports::sources($key);
        if((!$r && !$sources) || ($r && $r->fingerprint===Reports::signature($sources))) continue;
        Reports::request($period['kind'],$period['end'],$period['scope'],false);
    }
})->everyMinute()->name('proje-ve-taslak-guncelle')->withoutOverlapping(5);
