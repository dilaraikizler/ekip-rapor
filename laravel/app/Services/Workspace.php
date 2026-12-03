<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Cache;
use Carbon\CarbonImmutable;
use RuntimeException;

class Workspace
{
    public static function settings(): array
    {
        $path=base_path('../ayarlar.json');
        return is_file($path) ? json_decode(file_get_contents($path),true,512,JSON_THROW_ON_ERROR) : [];
    }

    public static function projects()
    {
        $used=['arsiv'=>true,'livewire'=>true,'admin'=>true];
        return DB::table('project')->orderBy('id')->get()->each(function($p) use (&$used){
            $base=Str::slug($p->name) ?: 'proje';
            $slug=$base;
            while(isset($used[$slug])) $slug.='-'.$p->id;
            $used[$slug]=true;
            $p->slug=$slug;
        });
    }

    public static function project(string $slug): object
    {
        return self::projects()->firstWhere('slug',$slug) ?? abort(404);
    }

    public static function git(string $path,array $args): string
    {
        return rtrim((new Process(['git','-C',$path,...$args],null,['GIT_TERMINAL_PROMPT'=>'0']))
            ->setTimeout(120)->mustRun()->getOutput());
    }

    public static function sync(): void
    {
        $paths=self::projects()->flatMap(fn($p)=>json_decode($p->paths,true))->unique();
        foreach($paths as $path){
            if(in_array('origin',explode("\n",self::git($path,['remote'])),true)){
                self::git($path,['fetch','--atomic','--no-tags','--prune','origin','+refs/heads/*:refs/remotes/origin/*']);
            }
        }
    }

    public static function commits(object $project, ?string $start=null, ?string $end=null, int $limit=5): array
    {
        $rows=[];
        foreach(json_decode($project->paths,true) as $path){
            $args=['log','--format=%ct%x09%H%x09%s'];
            if($start){
                $args[]='--since=@'.CarbonImmutable::parse($start,'Europe/Istanbul')->startOfDay()->timestamp;
                $args[]='--until=@'.CarbonImmutable::parse($end,'Europe/Istanbul')->endOfDay()->timestamp;
            } else $args[]='-'.$limit;
            $args[]='HEAD';
            $url=null;
            if(in_array('origin',explode("\n",self::git($path,['remote'])),true)){
                $args[]='--remotes=origin';
                $remote=self::git($path,['remote','get-url','origin']);
                if(preg_match('~^(?:https?://(?:[^/@]+@)?github\.com/|git@github\.com:|ssh://git@github\.com/)([\w.-]+/[\w.-]+?)(?:\.git)?/?$~i',$remote,$m)) $url='https://github.com/'.$m[1];
            }
            foreach(explode("\n",self::git($path,[...$args,'--'])) as $line){
                if($line==='') continue;
                [$timestamp,$sha,$title]=explode("\t",$line,3);
                $rows[$sha]??=compact('timestamp','sha','title','path')+['url'=>$url ? "$url/commit/$sha":null];
            }
        }
        usort($rows,fn($a,$b)=>$b['timestamp']<=>$a['timestamp'] ?: strcmp($a['sha'],$b['sha']));
        return $start ? $rows : array_slice($rows,0,$limit);
    }

    public static function documents(object $p): array
    {
        $docs=[];
        foreach(json_decode($p->paths,true) as $path){
            $tree=explode("\n",self::git($path,['ls-tree','-r','--name-only','HEAD']));
            foreach(['docs/STATUS.md','docs/project-tracker_tr.md','docs/project-tracker.md','STATUS.md','docs/roadmap.md','ROADMAP.md','admin/storage/app/documents/tr/02-exams/new-exam/configuration.md'] as $file){
                if(!in_array($file,$tree,true)) continue;
                $blob=self::git($path,['rev-parse','HEAD:'.$file]);
                $docs[$blob]??=['source'=>basename($path).'/'.$file,'text'=>mb_substr(self::git($path,['show','HEAD:'.$file]),0,1400),'date'=>self::git($path,['log','-1','--format=%cs','HEAD','--',$file])];
                break;
            }
        }
        return array_values($docs);
    }

    public static function period(string $kind,string $end): array
    {
        if(!in_array($kind,['Günlük','Haftalık'],true)) throw new RuntimeException('Geçersiz dönem.');
        $day=CarbonImmutable::createFromFormat('!Y-m-d',$end,'Europe/Istanbul');
        if(!$day || $day->format('Y-m-d')!==$end) throw new RuntimeException('Geçersiz tarih.');
        return ['kind'=>$kind,'start'=>($kind==='Günlük'?$day:$day->startOfWeek(1))->toDateString(),'end'=>$end];
    }
}
