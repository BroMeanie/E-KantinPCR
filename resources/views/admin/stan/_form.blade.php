@php($jenisList = \App\Models\Stan::JENIS)
<div class="k-form-grid">
    <div>
        <label for="nama_stan" class="k-label">Nama stan <span class="k-req">*</span></label>
        <input type="text" id="nama_stan" name="nama_stan" class="k-input @error('nama_stan') is-invalid @enderror" value="{{ old('nama_stan', $stan->nama_stan ?? '') }}" required>
        @error('nama_stan')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="jenis" class="k-label">Jenis <span class="k-req">*</span></label>
        <select id="jenis" name="jenis" class="k-input @error('jenis') is-invalid @enderror" required>
            <option value="">-- Pilih jenis --</option>
            @foreach ($jenisList as $jenis)
                <option value="{{ $jenis }}" @selected(old('jenis', $stan->jenis ?? '') === $jenis)>{{ $jenis }}</option>
            @endforeach
        </select>
        @error('jenis')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="nama_pemilik" class="k-label">Nama pemilik</label>
        <input type="text" id="nama_pemilik" name="nama_pemilik" class="k-input @error('nama_pemilik') is-invalid @enderror" value="{{ old('nama_pemilik', $stan->nama_pemilik ?? '') }}">
        @error('nama_pemilik')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="lokasi" class="k-label">Lokasi di kantin</label>
        <input type="text" id="lokasi" name="lokasi" class="k-input @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $stan->lokasi ?? '') }}">
        @error('lokasi')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="no_whatsapp" class="k-label">Nomor WhatsApp</label>
        <input type="text" id="no_whatsapp" name="no_whatsapp" inputmode="tel" class="k-input @error('no_whatsapp') is-invalid @enderror" value="{{ old('no_whatsapp', $stan->no_whatsapp ?? '') }}" placeholder="08xxxxxxxxxx">
        @error('no_whatsapp')<p class="k-error">{{ $message }}</p>@enderror
    </div>
    <div class="k-toggle-row md:self-end">
        <div>
            <p class="font-semibold text-gray-800">Stan aktif</p>
            <p class="text-sm text-gray-500">Tampil untuk pembeli</p>
        </div>
        <label class="relative inline-flex cursor-pointer items-center">
            <input type="hidden" name="is_aktif" value="0">
            <input type="checkbox" id="is_aktif" name="is_aktif" value="1" class="peer sr-only" @checked(old('is_aktif', $stan->is_aktif ?? true))>
            <div class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-primary after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition after:content-[''] peer-checked:after:translate-x-5"></div>
        </label>
    </div>
</div>
<div class="k-form-footer">
    <a href="{{ route('stan.index') }}" class="k-btn k-btn-outline">Batal</a>
    <button type="submit" class="k-btn k-btn-primary">Simpan</button>
</div>
