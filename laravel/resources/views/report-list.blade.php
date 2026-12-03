@php
$names=\App\Services\Workspace::projects()->pluck('name','id');
$cfg=\App\Services\Workspace::settings();
@endphp
@forelse($rows as $r)
@php
$draft=$r->state==='Taslak';
$start=\Carbon\CarbonImmutable::parse($r->start)->locale('tr');
$end=\Carbon\CarbonImmutable::parse($r->end)->locale('tr');
@endphp
<div class="report-line"><details id="rapor-{{ $r->id }}" @if(isset($run) && $run->report_id==$r->id && request('islem')) open @endif>
<summary><span><strong>{{ $r->kind }} rapor</strong> · {{ $end->translatedFormat('j F Y') }}<small>{{ $names[$r->scope]??'Ekip raporu' }} · {{ $r->state }} @if($r->sent) · {{ \Carbon\Carbon::parse($r->sent)->timezone('Europe/Istanbul')->format('d.m.Y H:i') }} @endif</small></span></summary>
<div class="report-content"><p class="period">{{ $start->translatedFormat('j F Y') }} – {{ $end->translatedFormat('j F Y') }} ({{ (int)$start->diffInDays($end)+1 }} gün)</p>
@if($draft)
@if($r->suggestion)<details class="editor"><summary>Güncel metin önerisi</summary><p class="prose">{{ $r->suggestion }}</p></details>@endif
<form method="post" action="/islemler/rapor/{{ $r->id }}/kaydet">@csrf
<label>Alıcı<input type="email" name="recipient" value="{{ $cfg['recipient']??'' }}"></label>
<label>Mesaj<textarea name="body" rows="10" required>{{ $r->body }}</textarea></label>
<div class="buttons"><button>Kaydet</button><button type="button" class="secondary outlook" data-subject="{{ $r->kind }} ekip raporu | {{ $r->start }} – {{ $r->end }}">Outlook’ta aç ↗</button>
@if(!empty($cfg['smtp_host']) && !empty($cfg['sender']) && !empty($cfg['recipient']))<button formaction="/islemler/rapor/{{ $r->id }}/gonder" onclick="return confirm('Bu rapor e-posta ile gönderilsin mi?')">E-posta gönder</button>@endif</div></form>
@else<p class="prose">{{ $r->body }}</p>@if($r->recipient)<small>Alıcı · {{ $r->recipient }}</small>@endif
@endif</div></details>
@if($draft)<form class="trash" method="post" action="/islemler/rapor/{{ $r->id }}/sil" onsubmit="return confirm('Bu taslak silinsin mi?')">@csrf<button type="submit" title="Taslağı sil" aria-label="{{ $r->kind }} taslağı sil"><x-heroicon-o-trash style="width:18px;height:18px"/></button></form>@endif</div>
@empty<p class="empty">Bu bölümde rapor yok.</p>@endforelse
