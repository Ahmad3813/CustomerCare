<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tickets = Ticket::with('project')->latest()->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket): View
    {
        $ticket->load(['project.users', 'retickets.user']);

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $projects = Project::query()->with('company')->orderBy('name')->get();

        return view('tickets.create', compact('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $validated['screenshot'] = $request->file('screenshot')?->store('tickets/screenshots', 'public');
        $validated['file'] = $request->file('file')?->store('tickets/files', 'public');

        Ticket::create($validated);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket): View
    {
        $projects = Project::query()->with('company')->orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('screenshot')) {
            Storage::disk('public')->delete($ticket->screenshot);
            $validated['screenshot'] = $request->file('screenshot')->store('tickets/screenshots', 'public');
        }

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($ticket->file);
            $validated['file'] = $request->file('file')->store('tickets/files', 'public');
        }

        $ticket->update($validated);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        Storage::disk('public')->delete(array_filter([$ticket->screenshot, $ticket->file]));
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'prorety' => ['nullable', 'in:urgent,normal,high,medium,low'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'screenshot' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,zip,txt', 'max:10240'],
        ];
    }
}
