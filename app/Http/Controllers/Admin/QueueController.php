<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** IT team (role:admin): ticket queue, triage, replies and internal notes. */
class QueueController extends Controller
{
    public function dashboard()
    {
        $open = Ticket::where('status', '!=', 'resolved');
        $resolved = Ticket::whereNotNull('resolved_at')->where('resolved_at', '>=', now()->subDays(30))->get(['created_at', 'resolved_at']);

        return view('dashboard.admin', [
            'openCount' => (clone $open)->count(),
            'overdue' => (clone $open)->where('due_at', '<', now())->count(),
            'unassigned' => (clone $open)->whereNull('agent_id')->count(),
            'avgHours' => $resolved->count() ? round($resolved->avg(fn ($t) => $t->created_at->diffInMinutes($t->resolved_at)) / 60, 1) : 0,
            'byCategory' => Ticket::where('created_at', '>=', now()->subDays(30))->selectRaw('category, count(*) c')->groupBy('category')->orderByDesc('c')->pluck('c', 'category'),
            'byPriority' => (clone $open)->selectRaw('priority, count(*) c')->groupBy('priority')->pluck('c', 'priority'),
            'urgent' => (clone $open)->with('user', 'agent')->orderBy('due_at')->take(6)->get(),
            'agents' => User::where('role', 'admin')->withCount(['assigned as open_count' => fn ($q) => $q->where('status', '!=', 'resolved')])->get(),
        ]);
    }

    public function index(Request $request)
    {
        $tickets = Ticket::with('user', 'agent')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('subject', 'like', "%$s%")->orWhere('code', 'like', "%$s%")))
            ->when($request->status, fn ($q, $s) => $s === 'active' ? $q->where('status', '!=', 'resolved') : $q->where('status', $s), fn ($q) => $q->where('status', '!=', 'resolved'))
            ->when($request->priority, fn ($q, $p) => $q->where('priority', $p))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->mine, fn ($q) => $q->where('agent_id', $request->user()->id))
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END")
            ->orderBy('due_at')->paginate(15)->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'agent', 'replies.user']);

        return view('admin.tickets.show', ['ticket' => $ticket, 'agents' => User::where('role', 'admin')->orderBy('name')->pluck('name', 'id')]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(Ticket::PRIORITIES))],
            'category' => ['required', Rule::in(Ticket::CATEGORIES)],
            'agent_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'admin')],
        ]));

        return back()->with('ok', "{$ticket->code} diperbarui.");
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
            'internal' => ['boolean'],
            'then' => ['nullable', Rule::in(['in_progress', 'waiting', 'resolved'])],
        ]);
        $ticket->replies()->create(['body' => $data['body'], 'internal' => $request->boolean('internal'), 'user_id' => $request->user()->id]);
        $changes = array_filter(['status' => $data['then'] ?? null, 'agent_id' => $ticket->agent_id ?? $request->user()->id]);
        $ticket->update($changes);

        return back()->with('ok', $request->boolean('internal') ? 'Catatan internal disimpan.' : 'Balasan terkirim ke pelapor.');
    }
}
