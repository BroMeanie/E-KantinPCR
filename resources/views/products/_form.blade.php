<div class="k-form-grid">
    <div class="full">
        <label class="k-label" for="nama_produk">Nama produk <span class="k-req">*</span></label>
        <input class="k-input @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" maxlength="120" placeholder="Contoh: Nasi ayam geprek" required>
        @error('nama_produk')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="k-label" for="kategori">Kategori <span class="k-req">*</span></label>
        <select class="k-input @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
            @foreach (['Makanan', 'Minuman', 'Camilan', 'Lainnya'] as $kategori)
                <option value="{{ $kategori }}" @selected(old('kategori', $product->kategori ?: 'Makanan') === $kategori)>{{ $kategori }}</option>
            @endforeach
        </select>
        @error('kategori')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="k-label" for="harga">Harga (rupiah) <span class="k-req">*</span></label>
        <div class="flex">
            <span class="inline-flex items-center rounded-l-xl border border-r-0 border-gray-300 bg-gray-50 px-4 text-sm text-gray-500">Rp</span>
            <input class="k-input rounded-l-none @error('harga') is-invalid @enderror" id="harga" name="harga" type="number" min="0" step="500" value="{{ old('harga', $product->harga) }}" placeholder="18000" required>
        </div>
        @error('harga')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="k-label" for="stok">Stok tersedia <span class="k-req">*</span></label>
        <input class="k-input @error('stok') is-invalid @enderror" id="stok" name="stok" type="number" min="0" step="1" value="{{ old('stok', $product->stok ?? 0) }}" required>
        @error('stok')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div class="full">
        <label class="k-label" for="gambar">Foto makanan <span>(opsional, JPG/PNG/WEBP maks. 2 MB)</span></label>
        @if ($product->gambar)
            <img class="mb-3 h-32 w-32 rounded-xl border object-cover" src="{{ asset($product->gambar) }}" alt="Foto {{ $product->nama_produk }} saat ini">
        @endif
        <input class="k-input @error('gambar') is-invalid @enderror" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
        @error('gambar')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div class="full">
        <label class="k-label" for="deskripsi">Deskripsi menu</label>
        <textarea class="k-input @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" maxlength="1000" placeholder="Ceritakan menu ini secara singkat">{{ old('deskripsi', $product->deskripsi) }}</textarea>
        @error('deskripsi')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div class="full k-toggle-row">
        <div>
            <p class="font-semibold text-gray-800">Tampilkan di menu pembeli</p>
            <p class="text-sm text-gray-500">Produk nonaktif tidak dapat dipesan.</p>
        </div>
        <label class="relative inline-flex cursor-pointer items-center">
            <input type="hidden" name="is_aktif" value="0">
            <input type="checkbox" role="switch" id="is_aktif" name="is_aktif" value="1" class="peer sr-only" @checked(old('is_aktif', $product->is_aktif ?? true))>
            <div class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-primary after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition after:content-[''] peer-checked:after:translate-x-5"></div>
        </label>
    </div>
</div>
<div class="k-form-footer">
    <a class="k-btn k-btn-outline" href="{{ route('products.index') }}">Batal</a>
    <button class="k-btn k-btn-primary" type="submit">{{ $submitLabel }}</button>
</div>
