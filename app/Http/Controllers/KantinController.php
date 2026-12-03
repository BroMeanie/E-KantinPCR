<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Stan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KantinController extends Controller
{
    public function pembeli(): View
    {
        $warna = ['blue', 'cyan', 'indigo'];
        $activeOrder = Order::with(['stan', 'items'])
            ->where('pembeli_id', auth()->id())
            ->whereIn('status', ['menunggu_konfirmasi', 'disiapkan', 'diantar'])
            ->latest()
            ->first();

        return view('kantin.pembeli', [
            'stan' => Stan::where('is_aktif', true)->orderBy('nama_stan')->get()->values()->map(function (Stan $stan, int $index) use ($warna) {
                return [
                    'id' => $stan->id,
                    'nama' => $stan->nama_stan,
                    'jenis' => $stan->jenis,
                    'lokasi' => $stan->lokasi ?: 'Kantin PCR',
                    'status' => 'Buka',
                    'warna' => $warna[$index % count($warna)],
                ];
            }),
            'pesananAktif' => $activeOrder ? $this->presentOrder($activeOrder) : null,
            'riwayat' => Order::with(['stan', 'items'])->where('pembeli_id', auth()->id())->where('status', 'selesai')->latest()->take(5)->get()->map(fn (Order $order) => $this->presentOrder($order)),
        ]);
    }

    public function penjual(): View
    {
        $stanId = auth()->user()->stanToko()->id;
        $counts = Order::where('stan_id', $stanId)->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return view('kantin.penjual', [
            'pesanan' => Order::with(['stan', 'items'])->where('stan_id', $stanId)->latest()->take(12)->get()->map(fn (Order $order) => $this->presentOrder($order)),
            'produk' => Product::with('stan')->where('stan_id', $stanId)->orderByDesc('updated_at')->take(6)->get()->map(fn (Product $product) => [
                'id' => $product->id,
                'nama' => $product->nama_produk,
                'kategori' => $product->kategori,
                'harga' => $this->rupiah($product->harga),
                'stok' => $product->stok.' tersedia',
                'is_aktif' => $product->is_aktif,
                'gambar' => $product->gambar ? asset($product->gambar) : null,
            ]),
            'ringkasan' => [
                'menunggu' => (int) ($counts['menunggu_konfirmasi'] ?? 0),
                'disiapkan' => (int) ($counts['disiapkan'] ?? 0),
                'diantar' => (int) ($counts['diantar'] ?? 0),
                'selesai' => (int) ($counts['selesai'] ?? 0),
                'total' => (int) $counts->sum(),
            ],
        ]);
    }

    public function driver(): View
    {
        return view('kantin.driver', [
            'tersedia' => session('driver_tersedia', true),
            'pengantaran' => Order::with(['stan', 'items'])->where(function ($query) {
                $query->where('status', 'disiapkan')->orWhere(function ($assigned) {
                    $assigned->where('driver_id', auth()->id())->where('status', 'diantar');
                });
            })->latest()->get()->map(fn (Order $order) => $this->presentOrder($order)),
            'riwayat' => Order::with(['stan', 'items'])->where('driver_id', auth()->id())->where('status', 'selesai')->latest()->take(5)->get()->map(fn (Order $order) => $this->presentOrder($order)),
            'selesaiHariIni' => Order::where('driver_id', auth()->id())->where('status', 'selesai')->whereDate('updated_at', Carbon::today())->count(),
        ]);
    }

    public function menu(Request $request): View
    {
        $products = Product::with('stan')->where('is_aktif', true)->where('stok', '>', 0)
            ->whereHas('stan', fn ($q) => $q->where('is_aktif', true));
        $stanFilter = $request->integer('stan_id');

        if ($stanFilter) {
            $products->where('stan_id', $stanFilter);
        }

        return view('kantin.menu', [
            'produk' => $products->orderBy('stan_id')->orderBy('nama_produk')->get(),
            'stan' => Stan::where('is_aktif', true)->orderBy('nama_stan')->get(),
            'stanFilter' => $stanFilter,
        ]);
    }

    public function buatPesanan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pembeli' => ['required', 'string', 'max:100'],
            'pembeli_no_hp' => ['required', 'string', 'max:20', 'regex:/^\\+?[0-9]{8,15}$/'],
            'tujuan' => ['required', 'string', 'max:180'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $quantities = collect($data['items'])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn (int $quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Pilih setidaknya satu menu sebelum membuat pesanan.']);
        }

        $ordersCreated = DB::transaction(function () use ($data, $quantities) {
            $products = Product::whereIn('id', $quantities->keys())
                ->where('is_aktif', true)
                ->whereHas('stan', fn ($q) => $q->where('is_aktif', true))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $quantities->count()) {
                throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak tersedia. Muat ulang halaman dan coba lagi.']);
            }

            foreach ($quantities as $productId => $quantity) {
                if ($products[$productId]->stok < $quantity) {
                    throw ValidationException::withMessages(['items' => "Stok {$products[$productId]->nama_produk} tidak mencukupi."]);
                }
            }

            foreach ($products->groupBy('stan_id') as $stanProducts) {
                $subtotal = $stanProducts->sum(fn (Product $product) => (float) $product->harga * $quantities[$product->id]);
                $order = Order::create([
                    'stan_id' => $stanProducts->first()->stan_id,
                    'pembeli_id' => auth()->id(),
                    'nomor' => 'ORD-'.now()->format('ymdHi').'-'.Str::upper(Str::random(4)),
                    'pembeli' => $data['pembeli'],
                    'pembeli_no_hp' => $data['pembeli_no_hp'],
                    'tujuan' => $data['tujuan'],
                    'catatan' => $data['catatan'] ?? null,
                    'total' => $subtotal + 4000,
                    'biaya_antar' => 4000,
                    'status' => 'menunggu_konfirmasi',
                ]);

                foreach ($stanProducts as $product) {
                    $quantity = $quantities[$product->id];
                    $order->items()->create([
                        'product_id' => $product->id,
                        'nama_produk' => $product->nama_produk,
                        'jumlah' => $quantity,
                        'harga_satuan' => $product->harga,
                        'subtotal' => (float) $product->harga * $quantity,
                    ]);
                    $product->decrement('stok', $quantity);
                }
            }

            return $products->groupBy('stan_id')->count();
        });

        return redirect()->route('kantin.pembeli')->with('success', 'Pesanan berhasil dibuat untuk '.$ordersCreated.' stan. Penjual akan segera mengonfirmasi.');
    }

    public function toggleAvailability(): RedirectResponse
    {
        session(['driver_tersedia' => ! session('driver_tersedia', true)]);

        return redirect()->route('kantin.driver')->with('success', 'Status ketersediaan driver diperbarui.');
    }

    public function konfirmasiPesanan(Order $order): RedirectResponse
    {
        abort_unless((int) $order->stan_id === (int) auth()->user()->stanToko()->id, 404);
        abort_unless($order->status === 'menunggu_konfirmasi', 409, 'Pesanan ini sudah diproses.');
        $order->update(['status' => 'disiapkan']);

        return back()->with('success', "Pesanan {$order->nomor} diterima dan masuk ke daftar persiapan.");
    }

    public function ambilPesanan(Order $order): RedirectResponse
    {
        abort_unless(session('driver_tersedia', true), 403, 'Ubah status menjadi tersedia sebelum mengambil pesanan.');
        abort_unless($order->status === 'disiapkan', 409, 'Pesanan ini tidak lagi menunggu driver.');
        $order->update(['status' => 'diantar', 'driver_id' => auth()->id()]);

        return back()->with('success', "Pesanan {$order->nomor} masuk ke dalam pengantaran.");
    }

    public function selesaikanPesanan(Request $request, Order $order): RedirectResponse
    {
        abort_unless(session('driver_tersedia', true), 403, 'Ubah status menjadi tersedia untuk menyelesaikan pengantaran.');
        abort_unless($order->status === 'diantar', 409, 'Pesanan ini tidak sedang diantar.');
        abort_unless((int) $order->driver_id === (int) auth()->id(), 403, 'Pengantaran ini ditugaskan ke driver lain.');

        $request->validate([
            'bukti_pengantaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $proofPath = $request->file('bukti_pengantaran')->store('bukti-pengantaran', 'local');
        $order->update(['status' => 'selesai', 'bukti_pengantaran' => $proofPath]);

        return back()->with('success', "Pengantaran {$order->nomor} selesai.");
    }

    public function lihatBuktiPengantaran(Order $order)
    {
        $user = auth()->user();
        $allowed = ($user->role === 'penjual' && (int) $order->stan_id === (int) $user->stanToko()->id)
            || ($user->role === 'pembeli' && (int) $order->pembeli_id === (int) $user->id)
            || ($user->role === 'driver' && (int) $order->driver_id === (int) $user->id);

        abort_unless($allowed && $order->bukti_pengantaran, 404);

        return Storage::disk('local')->response($order->bukti_pengantaran);
    }

    private function presentOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'nomor' => $order->nomor,
            'stan' => $order->stan?->nama_stan ?? 'Stan kantin',
            'pembeli' => $order->pembeli,
            'tujuan' => $order->tujuan,
            'telepon' => $order->pembeli_no_hp,
            'has_bukti' => filled($order->bukti_pengantaran),
            'item' => $order->items->map(fn ($item) => $item->nama_produk.' × '.$item->jumlah)->implode(' · '),
            'tanggal' => $order->created_at->isToday() ? 'Hari ini, '.$order->created_at->format('H.i') : $order->created_at->format('d M Y, H.i'),
            'waktu' => $order->created_at->format('H.i'),
            'total' => $this->rupiah($order->total),
            'biaya_antar' => $this->rupiah($order->biaya_antar),
            'status' => $order->status_label,
            'key' => $order->status_key,
            'progress' => match ($order->status) {
                'menunggu_konfirmasi' => 1,
                'disiapkan' => 2,
                'diantar' => 3,
                'selesai' => 4,
                default => 1,
            },
        ];
    }

    private function rupiah($amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
