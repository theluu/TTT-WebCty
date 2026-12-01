<?php

namespace App\Http\Controllers;

use Inertia\Response;

class ServicesController extends Controller
{
    public function index(): Response
    {
        return $this->renderPage('services', 'services.index');
    }

    public function show(string $slug): Response
    {
        abort(404);
    }
}
