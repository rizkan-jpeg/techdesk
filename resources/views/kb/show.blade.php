<x-layouts.app :title="$article->title">
    <a href="{{ route('kb.index') }}" class="mb-5 inline-block text-sm text-muted hover:text-ink">← Panduan</a>
    <div class="grid gap-10 lg:grid-cols-[1fr_260px]">
        <article class="max-w-2xl fade-up">
            <p class="eyebrow">{{ $article->category }} · dibaca {{ $article->views }}×</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ $article->title }}</h1>
            <p class="mt-3 text-lg text-muted">{{ $article->summary }}</p>
            <div class="mt-8 space-y-5 leading-relaxed">
                @foreach ($article->blocks() as [$type, $content])
                    @if ($type === 'list')
                        <ol class="space-y-2 border-l-2 border-brand pl-5">
                            @foreach ($content as $i => $step)<li class="flex gap-3"><span class="font-mono text-sm text-brand">{{ sprintf('%02d', $i + 1) }}</span><span>{{ $step }}</span></li>@endforeach
                        </ol>
                    @else
                        <p>{{ $content }}</p>
                    @endif
                @endforeach
            </div>
            @unless (auth()->user()->isAdmin())
                <div class="mt-10 flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-panel)] border border-line bg-surface p-5">
                    <p class="text-sm">Masih belum beres?</p>
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary">Buat tiket</a>
                </div>
            @endunless
        </article>
        @if ($related->isNotEmpty())
            <aside><p class="eyebrow mb-3">Terkait</p><ul class="divide-y divide-line border-y border-line">@foreach ($related as $r)<li><a href="{{ route('kb.show', $r) }}" class="block py-3 text-sm hover:text-brand">{{ $r->title }}</a></li>@endforeach</ul></aside>
        @endif
    </div>
</x-layouts.app>
