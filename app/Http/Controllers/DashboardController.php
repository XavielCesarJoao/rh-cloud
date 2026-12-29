<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard.
     */
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard');
    }
}
