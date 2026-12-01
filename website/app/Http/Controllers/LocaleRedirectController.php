<?php

namespace App\Http\Controllers;

use App\Support\LegacyUrls;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class LocaleRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $path = trim($request->path(), '/');

        // URLs of the previous website keep working (301 to the new Vietnamese pages).
        if ($request->isMethod('GET') && ($legacy = LegacyUrls::target($path)) !== null) {
            return redirect(rtrim($legacy, '/'), 301);
        }

        $first = explode('/', $path)[0];

        // Unknown 2-letter-ish prefix or already-prefixed path: real 404.
        abort_if(Locales::isSupported($first) || ! $request->isMethod('GET'), 404);

        $target = '/'.Locales::default().'/'.$path;

        try {
            $route = Route::getRoutes()->match(Request::create($target));
        } catch (NotFoundHttpException) {
            abort(404);
        }
        abort_if($route->isFallback, 404);

        $query = $request->getQueryString();

        return redirect($target.($query ? '?'.$query : ''), 301);
    }
}
