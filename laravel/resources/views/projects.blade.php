<x-filament-panels::page>
<div class="seyir">
    <div class="period-heading"><span>{{ now()->locale('tr')->translatedFormat('j F Y, l') }}</span><span>{{ $projects->count() }} proje</span></div>
    <div class="project-grid">
    @foreach($projects as $p)
        <a href="/{{ $p->slug }}" class="project-tile palette-{{ $loop->index % 3 }}">
            <div class="tile-art" aria-hidden="true"><span class="project-initial">{{ mb_strtoupper(str_contains(trim($p->name),' ') ? mb_substr(collect(preg_split('/\s+/u',trim($p->name)))->map(fn($word)=>mb_substr($word,0,1))->implode(''),0,2) : mb_substr($p->name,0,2)) }}</span><i></i></div>
            <div class="tile-copy"><h2>{{ $p->name }}</h2><p>{{ $p->stage }}</p></div>
            <div class="tile-footer"><span>{{ $p->drafts ? $p->drafts.' açık taslak' : 'Açık taslak yok' }}</span><span class="open-project">Projeyi aç <x-heroicon-o-arrow-right aria-hidden="true"/></span></div>
        </a>
    @endforeach
    </div>
</div>
</x-filament-panels::page>
