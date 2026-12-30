<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIndexRequest;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): View
    {
        $filters = $request->validated();
        $products = Product::query()->with('category');

        if (filled($filters['q'] ?? null)) {
            $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters['q']).'%';
            $products->where(function ($query) use ($term): void {
                $query->whereRaw("name LIKE ? ESCAPE '!'", [$term])
                    ->orWhereRaw("sku LIKE ? ESCAPE '!'", [$term]);
            });
        }

        if (filled($filters['category_id'] ?? null)) {
            $products->where('category_id', $filters['category_id']);
        }

        return view('products.index', [
            'products' => $products->latest()->orderByDesc('id')->paginate(10)->appends($filters),
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return $this->form('products.create', new Product);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::query()->create($request->validated());

        return redirect()->route('products.show', $product)->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        return view('products.show', ['product' => $product->load('category')]);
    }

    public function edit(Product $product): View
    {
        return $this->form('products.edit', $product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.show', $product)->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function form(string $view, Product $product): View
    {
        return view($view, [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }
}
