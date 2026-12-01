<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductPageController extends Controller
{
    public function index()
    {
        return Inertia::render('products/Index');
        // return Inertia::render('products/Index', [
        //     'products' => Product::orderBy('id', 'desc')
        //         ->paginate(10),
        // ]);
    }

    public function create()
    {
        return Inertia::render('products/Create');
    }

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'nombre' => 'required|string|max:255',
    //         'descripcion' => 'nullable|string',
    //         'precio' => 'required|numeric|min:0',
    //         'activo' => 'required|boolean',
    //     ]);

    //     Product::create($data);

    //     // return redirect()
    //     //     ->route('products.index')
    //     //     ->with('success', 'Producto creado correctamente');

    //     return redirect()->back()->with('success', 'Producto creado correctamente');
    // }

    public function edit(Product $product)
    {
        return Inertia::render('products/Edit', [
            'product' => $product,
        ]);
    }

    // public function update(Request $request, Product $product)
    // {
    //     $data = $request->validate([
    //         'nombre' => 'required|string|max:255',
    //         'descripcion' => 'nullable|string',
    //         'precio' => 'required|numeric|min:0',
    //         'activo' => 'required|boolean',
    //     ]);

    //     $product->update($data);

    //     // return redirect()
    //     //     ->route('products.index')
    //     //     ->with('success', 'Producto actualizado correctamente');

    //     return redirect()->back()->with('success', 'Producto actualizado correctamente');
    // }

    // public function destroy(Product $product)
    // {
    //     $product->delete();

    //     return redirect()->back()->with('success', 'Producto eliminado correctamente');

    //     // return redirect()
    //     //     ->route('products.index')
    //     //     ->with('success', 'Producto eliminado correctamente');
    // }
}
