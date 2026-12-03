<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;

class DashbaordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.index', [
            'totalUsers' => User::count(),
            'totalCustomers' => User::whereHas('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))->count(),
            'activeProjects' => Project::where('status', 'active')->count(),
            'totalTickets' => Ticket::count(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
}
