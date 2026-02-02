<?php

namespace App\Http\Controllers;

use App\Models\ProductIG;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductIGController extends Controller
{
    public function index(): View
    {
        $products = ProductIG::orderBy('id', 'desc')->get();

        return view('products.index_ig', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer'],
        ]);

        ProductIG::create($validated);

        return redirect()
            ->route('products_ig.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(ProductIG $productos_ig): View
    {
        return view('products.show', ['product' => $productos_ig]);
    }

    public function edit(ProductIG $productos_ig): View
    {
        return view('products.edit', ['product' => $productos_ig]);
    }

    public function update(Request $request, ProductIG $productos_ig): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer'],
        ]);

        $productos_ig->update($validated);

        return redirect()
            ->route('products_ig.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(ProductIG $productos_ig): RedirectResponse
    {
        try {
            $productos_ig->delete();

            return redirect()
                ->route('products_ig.index')
                ->with('success', 'Producto eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('products_ig.index')
                ->with('error', 'No se pudo eliminar el producto.');
        }
    }
}
