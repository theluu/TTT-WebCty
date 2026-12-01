<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;

class ContactLeadController extends Controller
{
    public function __invoke(): never
    {
        abort(501);
    }
}
