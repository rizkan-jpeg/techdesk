@props(['ticket', 'replies'])
<ol class="relative space-y-5 before:absolute before:top-2 before:bottom-2 before:left-[15px] before:w-px before:bg-line">
    <li class="relative flex gap-4">
        <span class="z-10 grid size-8 shrink-0 place-items-center rounded-full bg-ink font-mono text-[11px] font-semibold text-paper">{{ Str::upper(Str::substr($ticket->user->name, 0, 1)) }}</span>
        <div class="panel min-w-0 flex-1 p-4">
            <p class="mb-2 text-xs text-muted"><span class="font-semibold text-ink">{{ $ticket->user->name }}</span> melaporkan · {{ $ticket->created_at->translatedFormat('j M, H:i') }}</p>
            <p class="whitespace-pre-line text-sm leading-relaxed">{{ $ticket->description }}</p>
        </div>
    </li>
    @foreach ($replies as $r)
        <li class="relative flex gap-4">
            <span @class(['z-10 grid size-8 shrink-0 place-items-center rounded-full font-mono text-[11px] font-semibold', 'bg-brand text-white' => $r->user->isAdmin(), 'bg-ink text-paper' => ! $r->user->isAdmin()])>{{ Str::upper(Str::substr($r->user->name, 0, 1)) }}</span>
            <div @class(['min-w-0 flex-1 rounded-[var(--radius-panel)] border p-4', 'border-[#ecd3a6] bg-[#fdf6e9]' => $r->internal, 'border-line bg-surface' => ! $r->internal])>
                <p class="mb-2 text-xs text-muted"><span class="font-semibold text-ink">{{ $r->user->name }}</span>@if ($r->user->isAdmin()) · Tim IT @endif · {{ $r->created_at->translatedFormat('j M, H:i') }} @if ($r->internal)<span class="ml-1 font-semibold text-warn">· Catatan internal</span>@endif</p>
                <p class="whitespace-pre-line text-sm leading-relaxed">{{ $r->body }}</p>
            </div>
        </li>
    @endforeach
</ol>
