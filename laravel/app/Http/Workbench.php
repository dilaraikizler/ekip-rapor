<?php
namespace App\Http;

use App\Services\{Reports,Workspace};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class Workbench
{
    public function run(Request $request,string $project)
    {
        $p=Workspace::project($project);
        $data=$request->validate(['kind'=>['required',Rule::in(['Günlük','Haftalık'])],'day'=>'required|date_format:Y-m-d']);
        $id=Reports::request($data['kind'],$data['day'],$p->id);
        return redirect("/$project/raporlar?islem=$id");
    }
    public function status(int $id)
    {
        $run=DB::table('report_runs')->where('id',$id)->first(['status','message','report_id']);
        abort_unless($run,404);
        return response()->json($run)->header('Cache-Control','no-store');
    }
    public function report(Request $request,int $id,string $action)
    {
        $r=DB::table('report')->where('id',$id)->first()??abort(404);
        abort_unless($r->state==='Taslak',409);
        if($action==='sil') Reports::delete($id);
        elseif($action==='kaydet'){
            $data=$request->validate(['body'=>'required|string']);
            abort_unless(DB::table('report')->where(['id'=>$id,'state'=>'Taslak'])->update(['body'=>$data['body'],'edited'=>1,'suggestion'=>'']),409);
        } elseif($action==='gonder'){
            $data=$request->validate(['recipient'=>'required|email','body'=>'required|string']);
            Reports::send($id,$data['recipient'],$data['body']);
        } else abort(404);
        return redirect(strtok(url()->previous(),'?'))->with('status',match($action){'sil'=>'Taslak silindi.','gonder'=>'Rapor gönderildi.',default=>'Taslak kaydedildi.'});
    }

    public function update(Request $request,string $project,string $action)
    {
        $p=Workspace::project($project);
        DB::transaction(function()use($request,$p,$action){
            if($action==='otomatik'){
                DB::table('project')->where('id',$p->id)->update(['manual'=>0]);
                return;
            }
            if($action==='durum'){
                $data=$request->validate(['stage'=>'required|string','gaps'=>'required|string']);
                DB::table('project')->where('id',$p->id)->update($data+['manual'=>1]);
                $note=['day'=>now()->toDateString(),'kind'=>'Durum güncellemesi','body'=>$data['stage']."\nAçık işler: ".$data['gaps']];
            } elseif($action==='not'){
                $note=$request->validate(['day'=>'required|date_format:Y-m-d','body'=>'required|string']);
                $note['kind']='Ekip notu';
            } elseif($action==='not-sil'){
                $id=(int)$request->input('id');
                $note=DB::table('note')->where(['id'=>$id,'p'=>$p->id])->first()??abort(404);
                $drafts=DB::table('report')->where('state','Taslak')->whereJsonContains('included_notes',$id)->get();
                foreach($drafts as $r){
                    $parts=explode("\n\nNot:\n",$r->body,2);
                    if(isset($parts[1])){
                        $text="\n".$parts[1]."\n";
                        $needle="\n".$note->body."\n";
                        $at=strpos($text,$needle);
                        if($at!==false) $text=substr_replace($text,"\n",$at,strlen($needle));
                        $remaining=trim($text,"\n");
                        $r->body=$parts[0].($remaining!==''?"\n\nNot:\n".$remaining:'');
                    }
                    DB::table('report')->where('id',$r->id)->update(['body'=>$r->body,'included_notes'=>json_encode(array_values(array_diff(json_decode($r->included_notes,true),[$id])))]);
                }
                DB::table('note')->where('id',$id)->delete();
                return;
            } else abort(404);
            $id=DB::table('note')->insertGetId($note+['p'=>$p->id]);
            $drafts=DB::table('report')->where('state','Taslak')->whereJsonContains('projects',$p->id)
                ->where('start','<=',$note['day'])->where('end','>=',$note['day'])->get();
            foreach($drafts as $r){
                $included=json_decode($r->included_notes,true);
                $included[]=$id;
                DB::table('report')->where('id',$r->id)->update(['included_notes'=>json_encode($included),'body'=>$r->body.(str_contains($r->body,"\n\nNot:\n")?"\n":"\n\nNot:\n").$note['body']]);
            }
        });
        return redirect("/$project")->with('status','Proje güncellendi.');
    }
}
