<?php

namespace App\Http\Controllers;

use App\Models\Reticket;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReticketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $retickets = Reticket::with(['ticket.project.company', 'user'])->latest()->paginate(10);

        return view('retickets.index', compact('retickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $tickets = Ticket::with('project.company')->latest()->get();
        $users = User::query()->orderBy('name')->get();
        $selectedTicketId = $request->integer('ticket_id');

        return view('retickets.create', compact('tickets', 'users', 'selectedTicketId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $isCustomer = collect($request->user()?->getRoleNames() ?? [])
            ->contains(fn (string $role): bool => strtolower($role) === 'customer');

        abort_if($isCustomer && ! $request->user()->hasRole('admin'), 403);

        $validated = $request->validate($this->rules());

        $ticket = Ticket::with('project.responsibleUsers')->findOrFail($validated['ticket_id']);
        abort_if($ticket->status === 'closed', 403, 'Closed tickets cannot receive replies.');
        abort_unless($request->user()->hasRole('admin') || $ticket->project->responsibleUsers->contains('id', $request->user()->id), 403);

        $validated['user_id'] = $request->user()->id;

        Reticket::create($validated);

        return redirect()->route('retickets.index')
            ->with('success', 'Reply created successfully.');
    }

    /**
     * Store a reply from an assigned project user.
     */
    public function storeForTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'descreption' => ['required', 'string'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,zip,txt', 'max:10240'],
        ]);

        abort_if($ticket->status === 'closed', 403, 'Closed tickets cannot receive replies.');
        abort_unless($ticket->project->users()->whereKey($request->user()->id)->exists(), 403);

        $attachments = [];
        foreach ($request->file('attachments', []) as $file) {
            $attachments[] = [
                'path' => $file->store('replies/attachments', 'local'),
                'name' => $file->getClientOriginalName(),
            ];
        }

        $ticket->retickets()->create([
            'user_id' => $request->user()->id,
            'descreption' => $validated['descreption'],
            'attachments' => $attachments,
        ]);

        $route = $request->user()->getRoleNames()
            ->contains(fn (string $role): bool => strtolower($role) === 'customer')
            ? 'customer.tickets.show'
            : 'tickets.show';

        return redirect()->route($route, $ticket)
            ->with('success', 'Reply created successfully.');
    }

    public function downloadAttachment(Request $request, Reticket $reply, int $attachment): StreamedResponse
    {
        abort_unless($request->user()->hasRole('admin') || $reply->ticket->project->users()->whereKey($request->user()->id)->exists(), 403);
        $file = $reply->attachments[$attachment] ?? null;
        abort_if($file === null, 404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reticket $reticket): View
    {
        $tickets = Ticket::with('project')->latest()->get();
        $users = User::query()->orderBy('name')->get();

        return view('retickets.edit', compact('reticket', 'tickets', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reticket $reticket): RedirectResponse
    {
        $reticket->update($request->validate($this->rules()));

        return redirect()->route('retickets.index')
            ->with('success', 'Reply updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reticket $reticket): RedirectResponse
    {
        $reticket->delete();

        return redirect()->route('retickets.index')
            ->with('success', 'Reply deleted successfully.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'ticket_id' => ['required', 'exists:tickets,id'],
            'user_id' => ['required', 'exists:users,id'],
            'descreption' => ['required', 'string'],
        ];
    }
}
