<?php

namespace App\Http\Controllers;

use Inertia\Response;

class ContactController extends Controller
{
    public function show(): Response
    {
        return $this->renderPage('contact', 'contact');
    }
}
