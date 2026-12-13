<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Activité 1 : recherche d'un produit par son nom
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $products = Product::where('name', 'like', '%' . $search . '%')->get();
        } else {
            $products = Product::all();
        }

        // Activité 3 : statistiques calculées sur tout le catalogue
        $allProducts = Product::all();

        $totalProducts = $allProducts->count();
        $totalQuantity = $allProducts->sum('quantity');

        // Valeur du stock = somme de (price x quantity)
        $stockValue = 0;

        foreach ($allProducts as $product) {
            $stockValue += $product->price * $product->quantity;
        }

        return view('products.index',
            compact('products', 'search', 'totalProducts', 'totalQuantity', 'stockValue'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0'
        ]);

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit ajoute');
    }

    public function show(Product $product)
    {
        return view('products.show',
            compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit',
            compact('product'));
    }

    public function update(
        Request $request,
        Product $product
    ) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0'
        ]);

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit modifie');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit supprime');
    }
}
