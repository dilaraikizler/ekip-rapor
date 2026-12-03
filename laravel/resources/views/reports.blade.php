<x-filament-panels::page><div class="seyir">
@include('project-nav')
<section class="paper composer"><h2>Rapor oluştur</h2><form method="post" action="/islemler/proje/{{ $p->slug }}/rapor" onsubmit="this.querySelector('button').disabled=true">@csrf
<label>Dönem<select name="kind"><option>Günlük</option><option>Haftalık</option></select></label><label>Bitiş tarihi<input type="date" name="day" required value="{{ now()->toDateString() }}"></label><button><x-heroicon-o-document-plus aria-hidden="true"/>Rapor oluştur</button></form></section>
@if($run)
<p class="notice" role="status" @if(in_array($run->status,['working','queued'])) data-run="{{ $run->id }}" @endif>{{ match($run->status){'queued'=>'Rapor sırada.','working'=>'Git kayıtlarından rapor hazırlanıyor.',default=>$run->message} }}
@if($run->report_id)<a href="#rapor-{{ $run->report_id }}">Raporu aç</a>@endif</p>
@endif
<section class="paper"><h2><x-heroicon-o-pencil-square aria-hidden="true"/>İncelenecek taslaklar</h2>@include('report-list',['rows'=>$reports->where('state','Taslak')])</section>
@if($reports->contains('state','Gönderim kontrolü gerekli'))<section class="paper"><h2>Gönderim kontrolü gerekli</h2>@include('report-list',['rows'=>$reports->where('state','Gönderim kontrolü gerekli')])</section>@endif
<section class="paper"><h2><x-heroicon-o-archive-box aria-hidden="true"/>Rapor arşivi</h2>@include('report-list',['rows'=>$reports->whereIn('state',['Gönderildi','Gönderildi (ekip onayı)'])->sortByDesc('sent')])</section>
</div></x-filament-panels::page>
