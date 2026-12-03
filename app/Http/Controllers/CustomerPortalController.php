<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function companies(Request $request): View
    {
        $this->syncSalesManagementCompanies($request->user());
        $companies = $request->user()->companies()->orderBy('name')->paginate(10);

        return view('customer.companies.index', compact('companies'));
    }

    private function syncSalesManagementCompanies($user): void
    {
        try {
            $sourceCompanies = DB::table('sales_managment.companies as companies')
                ->join('sales_managment.company_user as company_user', 'company_user.company_id', '=', 'companies.id')
                ->join('sales_managment.users as users', 'users.id', '=', 'company_user.user_id')
                ->where('users.uuid', $user->uuid)
                ->select('companies.uuid', 'companies.name', 'companies.location', 'companies.phone')
                ->distinct()
                ->get();
        } catch (QueryException) {
            return;
        }

        foreach ($sourceCompanies as $sourceCompany) {
            $company = Company::firstOrCreate(
                ['name' => $sourceCompany->name],
                [
                    'uuid' => $sourceCompany->uuid,
                    'location' => $sourceCompany->location,
                    'phone' => $sourceCompany->phone,
                ],
            );

            $user->companies()->syncWithoutDetaching($company->id);
        }
    }

    public function dashboard(Request $request): View
    {
        $projects = $request->user()->assignedProjects()->withCount('tickets')->latest()->get();
        $tickets = Ticket::query()->whereIn('project_id', $projects->modelKeys())->with('project')->latest()->limit(5)->get();
        $ticketQuery = Ticket::query()->whereIn('project_id', $projects->modelKeys());
        $ticketStats = [
            'total' => (clone $ticketQuery)->count(),
            'open' => (clone $ticketQuery)->whereIn('status', ['open', 'in_progress'])->count(),
            'resolved' => (clone $ticketQuery)->where('status', 'resolved')->count(),
            'closed' => (clone $ticketQuery)->where('status', 'closed')->count(),
        ];

        return view('customer.dashboard', compact('projects', 'tickets', 'ticketStats'));
    }

    public function projects(Request $request): View
    {
        $projects = $request->user()->assignedProjects()->withCount('tickets')->latest()->paginate(10);

        return view('customer.projects.index', compact('projects'));
    }

    public function project(Request $request, $id): View
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($request, $project);
        $project->load(['tickets.retickets.user']);

        return view('customer.projects.show', compact('project'));
    }

    public function tickets(Request $request): View
    {
        $tickets = Ticket::query()->whereIn('project_id', $request->user()->assignedProjects()->pluck('projects.id'))->with('project.company')->latest()->paginate(10);

        return view('customer.tickets.index', compact('tickets'));
    }

    public function ticket(Request $request, $id): View
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->load(['project.users', 'retickets.user']);
        abort_unless($ticket->project->users->contains('id', $request->user()->id), 403);

        return view('customer.tickets.show', compact('ticket'));
    }

    public function createTicket(Request $request): View
    {
        $projects = $request->user()->assignedProjects()->with('company')->orderBy('name')->get();
        $companies = $request->user()->companies()->orderBy('name')->get();

        return view('customer.tickets.create', compact('projects', 'companies'));
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'prorety' => ['nullable', 'in:urgent,normal,high,medium,low'],
            'description' => ['required', 'string'],
            'screenshot' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,zip,txt', 'max:10240'],
        ]);

        $project = $request->user()->assignedProjects()->findOrFail($validated['project_id']);
        $validated['status'] = 'open';
        $validated['screenshot'] = $request->file('screenshot')?->store('tickets/screenshots', 'public');
        $validated['file'] = $request->file('file')?->store('tickets/files', 'public');
        $project->tickets()->create($validated);

        return redirect()->route('customer.tickets.index')->with('success', 'Ticket created successfully.');
    }

    private function authorizeProject(Request $request, $project): void
    {
        abort_unless($request->user()->assignedProjects()->whereKey($project->id)->exists(), 403);
    }
}
