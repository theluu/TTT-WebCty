<?php

namespace App\Http\Controllers;

use Inertia\Response;

class CareersController extends Controller
{
    public function index(): Response
    {
        return $this->renderPage('careers', 'careers.index');
    }

    public function show(string $slug): Response
    {
        abort(404);
    }
}
