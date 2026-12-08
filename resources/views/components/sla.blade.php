@props(['ticket'])
@if ($ticket->status === 'resolved')
    <span class="font-mono text-xs text-ok">selesai {{ $ticket->resolved_at?->diffForHumans(short: true) }}</span>
@elseif ($ticket->isOverdue())
    <span class="font-mono text-xs font-semibold text-danger">SLA lewat {{ $ticket->due_at->diffForHumans(syntax: \Carbon\CarbonInterface::DIFF_ABSOLUTE, short: true) }}</span>
@else
    <span @class(['font-mono text-xs', 'text-warn font-semibold' => now()->diffInHours($ticket->due_at) < 4, 'text-muted' => now()->diffInHours($ticket->due_at) >= 4])>sisa {{ $ticket->due_at->diffForHumans(syntax: \Carbon\CarbonInterface::DIFF_ABSOLUTE, short: true) }}</span>
@endif
