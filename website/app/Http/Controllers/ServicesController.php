<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ServicesController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Services/Index');
    }

    public function show(string $slug): Response
    {
        abort(404);
    }
}
