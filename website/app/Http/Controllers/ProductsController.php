<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ProductsController extends Controller
{
    public function show(string $slug): Response
    {
        abort(404);
    }
}
