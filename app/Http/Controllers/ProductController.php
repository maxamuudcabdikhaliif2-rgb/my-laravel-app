<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $products = Product::when($q, fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->latest()->paginate(9)->withQueryString();

        return view('products.index', compact('products', 'q'));
    }

    public function create()
    {
        return view('products.form', ['product' => new Product]);
    }

    public function store(Request $request)
    {
        Product::create($this->data($request));
        return redirect()->route('products.index')->with('ok', 'Alaabta waa la kaydiyay.');
    }

    public function edit(Product $product)
    {
        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $old = $product->image;
        $product->update($this->data($request));
        if ($old && $old !== $product->image) {
            Storage::disk('public')->delete($old);
        }
        return redirect()->route('products.index')->with('ok', 'Alaabta waa la cusboonaysiiyay.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('ok', 'Alaabta waa la tirtiray.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0|max:99999999',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}