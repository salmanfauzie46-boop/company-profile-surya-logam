<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use HandlesUpload;

    public function index()
    {
        return view('admin.products.index', ['products' => Product::latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug(Product::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->upload($request->file('image'));
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug(Product::class, $data['name'], $product->id);

        if ($request->hasFile('image')) {
            $this->removeFile($product->image);
            $data['image'] = $this->upload($request->file('image'));
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $this->removeFile($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'items' => ['required', 'string', 'max:3000'],
            'image' => array_merge(['nullable'], $this->imageRules),
        ], $this->messages, $this->names);

        unset($data['image']);

        return $data;
    }
}
