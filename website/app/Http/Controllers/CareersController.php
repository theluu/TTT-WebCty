<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class CareersController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Careers/Index');
    }

    public function show(string $slug): Response
    {
        abort(404);
    }
}
