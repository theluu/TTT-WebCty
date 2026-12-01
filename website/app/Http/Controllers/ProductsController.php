<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\SeoService;
use App\Support\Html;
use App\Support\Present;
use Inertia\Inertia;
use Inertia\Response;

class ProductsController extends Controller
{
    public function show(string $slug): Response
    {
        $product = Product::visible()->where('slug', $slug)->with('seo')->firstOrFail();
        $this->ensureAvailable($product);
        $fallback = ! $product->isPublishedIn(app()->getLocale());
        Present::localize($product);

        return Inertia::render('Products/Show', [
            'product' => [...Present::product($product), 'body' => Html::clean($product->body), 'external_url' => $product->external_url],
            'others' => Product::visible()->ordered()->whereKeyNot($product->id)->get()->map(fn ($p) => Present::product($p))->all(),
            'fallback' => $fallback,
            'seo' => app(SeoService::class)->for($product, fn ($l) => route('products.show', ['locale' => $l, 'slug' => $slug]), [
                'title' => $product->title.' | Thuan Thanh Tech',
                'description' => $product->excerpt,
                'jsonld' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'SoftwareApplication',
                    'name' => $product->title,
                    'description' => $product->excerpt,
                    'applicationCategory' => 'BusinessApplication',
                    'publisher' => ['@type' => 'Organization', 'name' => 'Thuan Thanh Tech', 'url' => url('/')],
                ],
            ]),
        ]);
    }
}
