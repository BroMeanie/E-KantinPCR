<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => $this->produkSaya()->with('stan')->orderByDesc('updated_at')->paginate(10),
            'totalProduk' => $this->produkSaya()->count(),
            'produkAktif' => $this->produkSaya()->where('is_aktif', true)->count(),
            'stokMenipis' => $this->produkSaya()->where('is_aktif', true)->where('stok', '<=', 5)->count(),
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'product' => new Product(['is_aktif' => true, 'stok' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['stan_id'] = $this->stanToko()->id;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storeImage($request->file('gambar'));
        }

        $product = Product::create($data);

        return redirect()->route('products.index')->with('success', "Produk {$product->nama_produk} berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        $this->pastikanMilikSaya($product);

        return view('products.edit', [
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->pastikanMilikSaya($product);
        $data = $this->validatedData($request);
        $data['stan_id'] = $this->stanToko()->id;

        if ($request->hasFile('gambar')) {
            $newImage = $this->storeImage($request->file('gambar'));
            $this->deleteImage($product->gambar);
            $data['gambar'] = $newImage;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', "Produk {$product->nama_produk} berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->pastikanMilikSaya($product);
        $name = $product->nama_produk;
        $this->deleteImage($product->gambar);
        $product->delete();

        return redirect()->route('products.index')->with('success', "Produk {$name} berhasil dihapus.");
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:40'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'harga' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stok' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');

        return $data;
    }

    private function stanToko(): Stan
    {
        return auth()->user()->stanToko();
    }

    private function produkSaya()
    {
        return Product::where('stan_id', $this->stanToko()->id);
    }

    private function pastikanMilikSaya(Product $product): void
    {
        abort_unless((int) $product->stan_id === (int) $this->stanToko()->id, 404);
    }

    private function storeImage(UploadedFile $image): string
    {
        $directory = public_path('uploads/produk');
        File::ensureDirectoryExists($directory);
        $filename = Str::uuid().'.'.$image->guessExtension();
        $image->move($directory, $filename);

        return 'uploads/produk/'.$filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/produk/')) {
            File::delete(public_path($path));
        }
    }
}
