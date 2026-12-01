<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    // Listar productos
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->paginate(10);

        return response()->json($products);

        // return Inertia::render('products/Index', [
        //     'products' => $products,
        // ]);
    }

    // Crear producto
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'activo' => 'required|boolean',
        ]);

        $product = Product::create($data);

        return response()->json([
            'message' => 'Producto creado correctamente',
            'data' => $product,
        ], 201);

        // return redirect()
        //     ->route('products.index')
        //     ->with('success', 'Producto creado correctamente');
    }

    // Consultar producto por ID
    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        return response()->json($product);

        // return Inertia::render('products/Show', [
        //     'product' => $product,
        // ]);
    }

    // Actualizar producto
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'activo' => 'required|boolean',
        ]);

        $product->update($data);

        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'data' => $product,
        ]);

        // return redirect()->route('products.index')
        // ->with('success', 'Producto actualizado correctamente');

    }

    // Eliminar producto
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente',
        ]);

        // return redirect()
        //     ->route('products.index')
        //     ->with('success', 'Producto eliminado correctamente');
    }
}
