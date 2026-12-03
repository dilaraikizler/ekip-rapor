<nav class="project-nav" aria-label="Proje bölümleri">
<a href="/{{ $p->slug }}" @if(request()->is($p->slug)) aria-current="page" @endif><x-heroicon-o-squares-2x2 aria-hidden="true"/>Genel bakış</a>
<a href="/{{ $p->slug }}/raporlar" @if(request()->is($p->slug.'/raporlar')) aria-current="page" @endif><x-heroicon-o-document-text aria-hidden="true"/>Rapor panosu</a>
@php($jira=\App\Services\Workspace::settings()['jira_boards']??[])
@if(isset($jira[$p->name]))<a class="jira" target="_blank" rel="noopener" href="{{ $jira[$p->name] }}">Jira panosu <x-heroicon-o-arrow-top-right-on-square aria-hidden="true"/></a>@endif
</nav>
@include('feedback')
