<?php
namespace App\Jobs;

use App\Services\Reports;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Throwable;

class BuildReport implements ShouldQueue
{
    use Queueable;
    public int $timeout=3600;
    public int $tries=1;

    public function __construct(public int $id) {}
    public function handle(): void
    {
        $q=DB::table('report_runs')->where('id',$this->id);
        if(!(clone $q)->where('status','queued')->update(['status'=>'working','updated_at'=>now()])) return;
        $key=(array)(clone $q)->first(['kind','start','end','scope']);
        $report=Reports::generate($key,$this->id);
        (clone $q)->where('status','working')->update(['status'=>'done','report_id'=>$report,'message'=>$report?'Taslak hazır.':'Bu dönemde Git kaydı yok.','updated_at'=>now()]);
    }
    public function failed(?Throwable $e): void
    {
        DB::table('report_runs')->where('id',$this->id)->whereIn('status',['working','queued'])->update(['status'=>'error','message'=>'Rapor hazırlanamadı. Git ve Ollama bağlantısını kontrol edip yeniden deneyin.','updated_at'=>now()]);
    }
}
