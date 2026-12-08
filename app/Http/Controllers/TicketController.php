<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Employee (role:user) side: report issues, follow up, close. */
class TicketController extends Controller
{
    public function dashboard(Request $request)
    {
        $open = $request->user()->tickets()->where('status', '!=', 'resolved')->with('agent')->latest()->get();

        return view('dashboard.user', [
            'open' => $open,
            'resolved' => $request->user()->tickets()->where('status', 'resolved')->count(),
            'articles' => Article::orderByDesc('views')->take(4)->get(),
        ]);
    }

    public function index(Request $request)
    {
        $tickets = $request->user()->tickets()->with('agent')->withCount(['replies' => fn ($q) => $q->where('internal', false)])->latest()->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create', ['articles' => Article::orderByDesc('views')->take(3)->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:140'],
            'category' => ['required', Rule::in(Ticket::CATEGORIES)],
            'priority' => ['required', Rule::in(array_keys(Ticket::PRIORITIES))],
            'location' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'min:15', 'max:3000'],
        ]);
        $ticket = $request->user()->tickets()->create($data);

        return redirect()->route('tickets.show', $ticket)->with('ok', "Tiket {$ticket->fresh()->code} dibuat. Tim IT akan merespons sesuai prioritas.");
    }

    public function show(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        $ticket->load(['agent', 'replies' => fn ($q) => $q->where('internal', false)->with('user')]);

        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        abort_if($ticket->status === 'resolved', 422, 'Tiket sudah selesai.');
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);
        $ticket->replies()->create($data + ['user_id' => $request->user()->id]);
        if ($ticket->status === 'waiting') {
            $ticket->update(['status' => 'in_progress']);
        }

        return back()->with('ok', 'Balasan terkirim.');
    }

    public function close(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        $ticket->update(['status' => 'resolved']);

        return back()->with('ok', 'Terima kasih, tiket ditandai selesai.');
    }
}
