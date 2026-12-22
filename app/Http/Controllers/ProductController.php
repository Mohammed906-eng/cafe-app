<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    private function products()
    {
        $products = [
            1 => ['name' => 'إسبريسو دبل', 'category' => 'hot', 'price' => 35, 'desc' => 'قهوة إسبريسو مركزة محمصة طازجاً'],
            2 => ['name' => 'كابتشينو', 'category' => 'hot', 'price' => 45, 'desc' => 'إسبريسو مع حليب مبخر ورغوة ناعمة'],
            3 => ['name' => 'آيس لاتيه فانيلا', 'category' => 'cold', 'price' => 55, 'desc' => 'قهوة باردة منعشة مع حليب وفانيلا'],
            4 => ['name' => 'موهيتو ليمون', 'category' => 'cold', 'price' => 40, 'desc' => 'مشروب بارد بالليمون الطازج والنعناع'],
            5 => ['name' => 'كيكة العسل', 'category' => 'sweets', 'price' => 60, 'desc' => 'طبقات هشة من كيكة العسل والكريمة'],
        ];
        return $products;
    }

public function byCategory($name)
{
    $products = $this->products();
    $filtered = [];


    foreach ($products as $id => $product) {
        if ($product['category'] == $name) {
            $filtered[$id] = $product;
        }
    }

    return view('products.index', ['products' => $filtered]);
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('products.index', ['products' => $this->products()]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = $this->products();


        if (!isset($products[$id])) {
            abort(404);
        }

        return view('products.show', ['product' => $products[$id]]);
    }

    
    public function create() {}
    public function store(Request $request) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
