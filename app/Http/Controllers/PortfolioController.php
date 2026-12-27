<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    /**
     * Display the public portfolio with the latest saved projects.
     */
    public function index(): Response
    {
        $projects = Project::query()
            ->latest()
            ->get();

        return Inertia::render('Welcome', [
            'projects' => $projects,
        ]);
    }
}
