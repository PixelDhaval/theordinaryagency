<?php

namespace App\Http\Controllers;

use App\Support\ProductCatalog;
use App\Support\ServiceCatalog;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => ProductCatalog::all(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = ProductCatalog::find($slug) ?? abort(404);

        return view($product->view ?? 'products.show', [
            'product' => $product,
            'relatedServices' => collect($product->related_services)
                ->map(fn (string $serviceSlug) => ServiceCatalog::find($serviceSlug))
                ->filter(),
            'otherProducts' => ProductCatalog::all()->reject(fn ($other) => $other->slug === $product->slug),
        ]);
    }
}
