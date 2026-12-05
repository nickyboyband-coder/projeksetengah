<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        //validasi mengecek kebenaran
        $request->validate([
            'image'          => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'title'          => 'required|min:5',
            'description'    => 'required|min:10',
            'price'          => 'required|numeric',
            'stock'          => 'required|numeric',
        ]);

        // upload image
        $image = $request->file('image');
        $image->storeAs('products', $image->hashName());

        // simpan ke database
        Product::create([
            'image'          => $image->hashName(),
            'title'          => $request->title,
            'description'    => $request->description,
            'price'          => $request->price,
            'stock'          => $request->stock,
        ]);

        return redirect()
            ->route('products.index')
            ->with(['success' => 'Data berhasil disimpan']);
    }
    public function show(string $id):View{
        $product=Product::findOrFail($id);

        return View('products.show',compact('product'));
    }
    public function edit(string $id):View{
         $product=Product::findOrFail($id);

        return View('products.edit',compact('product'));
    }
    public function update(Request $request, string $id): RedirectResponse
{
    $request->validate([
        'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        'title' => 'required|min:5',
        'description' => 'required|min:10',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
    ]);

    $product = Product::findOrFail($id);

    if ($request->hasFile('image')) {

        // hapus gambar lama
        Storage::delete('products/' . $product->image);

        // upload gambar baru
        $image = $request->file('image');
        $image->storeAs('products', $image->hashName());

        // update dengan image
        $product->update([
            'image' => $image->hashName(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

    } else {

        // update tanpa image
        $product->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);
    }

    return redirect()
        ->route('products.index')
        ->with(['success' => 'Data berhasil diubah']);
        }
        public function destroy(Product $product){
            Storage::delete('product/' . $product->image);
            $product->delete();
            return redirect()
                ->route('products.index')
                ->with(['success' => 'Data berhasil dihapus']);
 }
}
