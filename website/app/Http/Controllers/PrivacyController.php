<?php

namespace App\Http\Controllers;

use Inertia\Response;

class PrivacyController extends Controller
{
    public function __invoke(): Response
    {
        return $this->renderPage('privacy', 'privacy');
    }
}
