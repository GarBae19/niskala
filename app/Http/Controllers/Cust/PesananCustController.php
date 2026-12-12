<?php
// app/Http/Controllers/Cust/PesananCustController.php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\MidtransService;
use App\Models\Tamu;
use App\Models\Wish;          // <-- tambahkan baris ini
use App\Models\Voucher;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;    // tambahkan jika belum ada
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use App\Models\PaymentIssue;
use App\Notifications\NewWishNotification;

class PesananCustController extends Controller
{
    public function index()
    {
        $title = 'Pesanan';
        $pesanans = Pesanan::where('user_id', auth()->id())
            ->with('product')
            ->latest()
            ->get();

        return view('cust.pesanan', compact('title', 'pesanans'));
    }

    /**
     * Peta field turunan: field => field sumber.
     * Field di kiri TIDAK ditanya ke user, otomatis dihitung dari field di kanan.
     */
    protected array $derivedFields = [
        'tanggal_akad_display' => 'tanggal_akad_iso',
        'hari_akad'            => 'tanggal_akad_iso',
    ];

    protected array $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    protected array $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    protected array $systemFields = ['musik_url', 'background_url', 'base_url', 'wishes_url', 'tamu_undangan'];

    protected const PREVIEW_WISHES_URL = 'data:application/json,%5B%5D';

    protected const MAX_WISHES_PER_ORDER = 2000;



    /**
     * Ambil semua nama placeholder {{ xxx }} dari template.
     */
    protected function extractPlaceholders(string $template): array
    {
        preg_match_all('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', $template, $matches);
        return array_values(array_unique($matches[1]));
    }

    /**
     * Halaman form kustomisasi + preview live.
     */
    // public function create($id)
    // {
    //     $id = decrypt($id);
    //     $product = Product::findOrFail($id);
    //     $placeholders = $this->extractPlaceholders($product->tamplate);

    //     // buang field sistem (musik_url, dll) supaya tidak jadi input pelanggan
    //     $customerPlaceholders = array_diff($placeholders, $this->systemFields);

    //     $fields = collect($customerPlaceholders)->mapWithKeys(
    //         fn($f) => [$f => $this->guessInputType($f)]
    //     );

    //     // bake nilai field sistem ke template sebelum dikirim ke JS preview
    //     $previewTemplate = str_replace(
    //         '{{ musik_url }}',
    //         $product->musik ? asset('storage/musik/' . $product->musik) : '',
    //         $product->tamplate
    //     );

    //     return view('cust.product-customize', [
    //         'title'   => 'Kustomisasi Undangan',
    //         'product' => $product,
    //         'fields'  => $fields,
    //         'previewTemplate' => $previewTemplate,
    //     ]);
    // }
    public function create($id, $pesananId = null)
    {
        $id = $this->decryptId($id);
        $pesananId = $this->decryptOptionalId($pesananId);

        $product = Product::findOrFail($id);
        $placeholders = $this->extractPlaceholders($product->tamplate);
        $customerPlaceholders = $this->customerPlaceholders($placeholders);   // <-- ganti array_diff yang lama

        $fields = collect($customerPlaceholders)->mapWithKeys(
            fn($f) => [$f => $this->guessInputType($f)]
        );

        // cari pesanan draft milik user untuk produk ini
        $pesanan = $this->findEditablePesanan($product, $pesananId);

        if ($pesanan && $pesanan->status === 'paid' && $pesanan->isActivePeriodOver()) {
            return redirect()->route('PesananCustIndex')
                ->with('error', 'Masa aktif undangan sudah berakhir, undangan tidak dapat diedit lagi.');
        }

        $isPaid = $pesanan && $pesanan->status === 'paid';

        if (! $pesanan && Pesanan::blockingFor(auth()->id(), $product->id)) {
            return redirect()->route('PesananCustIndex')
                ->with('error', 'Anda sudah memiliki undangan aktif atau pembayaran yang berjalan untuk produk ini.');
        }

        // prioritas: old() dari validasi gagal > data pesanan tersimpan > kosong
        $oldData = session()->hasOldInput() ? old() : ($pesanan->data ?? []);

        // versi khusus untuk value HTML datetime-local + thumbnail foto
        $oldDataDisplay = $oldData;
        foreach ($fields as $field => $type) {
            if ($type === 'datetime-local' && ! empty($oldData[$field])) {
                try {
                    $oldDataDisplay[$field] = \Illuminate\Support\Carbon::parse($oldData[$field])->format('Y-m-d\TH:i');
                } catch (\Exception $e) {
                    $oldDataDisplay[$field] = '';
                }
            }

            if ($type === 'file' && ! empty($oldData[$field])) {
                $oldDataDisplay[$field] = $this->photoUrl($oldData[$field]);
            }
        }

        // url foto lama untuk window.previewImages
        $oldPreviewImages = collect($oldData)
            ->filter(fn($v, $k) => str_starts_with($k, 'foto_') && ! empty($v))
            ->map(fn($v) => $this->photoUrl($v))
            ->all();

        // bake nilai lama ke template untuk preview awal
        $previewTemplate = $product->tamplate;
        foreach ($oldData as $key => $value) {
            if ($key === 'cerita_items_json' || is_array($value)) continue;

            if (str_starts_with($key, 'foto_')) {
                $value = $this->photoUrl($value);
            }

            $previewTemplate = str_replace(
                ['{{' . $key . '}}', '{{ ' . $key . ' }}'],
                e($value ?? ''),
                $previewTemplate
            );
        }
        // hapus 4 blok str_replace musik_url / background_url yang lama, ganti dengan:
        $previewTemplate = $this->applySystemPlaceholders($previewTemplate, $product);
        $rawPreviewTemplate = $this->applySystemPlaceholders($product->tamplate, $product);


        return view('cust.product-customize', [
            'title'   => $isPaid ? 'Edit Undangan' : 'Kustomisasi Undangan',
            'pesanan' => $isPaid ? $pesanan : null,   // <-- baru (dipakai layout dashboard)
            'product' => $product,
            'fields'  => $fields,
            'oldData' => $oldData,
            'oldDataDisplay' => $oldDataDisplay,
            'oldPreviewImages' => $oldPreviewImages,
            'previewTemplate' => $previewTemplate,
            'rawPreviewTemplate' => $rawPreviewTemplate,  // baru, dipakai JS
            'pesananId' => $pesanan ? encrypt($pesanan->id) : null,
            'dateLocked'     => $isPaid && ! $pesanan->canChangeDate(),

            'dateChangesLeft' => $isPaid ? $pesanan->dateChangesLeft() : null,
            'activeUntil'     => $pesanan?->activeUntil(),
            'dateLockReason' => $isPaid ? $pesanan->dateLockReason() : null,
            'dateMin'        => now(Pesanan::EVENT_TZ)->startOfDay()->format('Y-m-d\TH:i'),
            'dateMax'        => Pesanan::eventDateBounds($pesanan)[1]->format('Y-m-d\TH:i'),
        ]);
    }
    /**
     * Simpan hasil isian form.
     */
    // public function store(Request $request, $id, $pesananId = null)
    // {
    //     $id = decrypt($id);
    //     $pesananId = $pesananId ? decrypt($pesananId) : null;
    //     $product = Product::findOrFail($id);
    //     $placeholders = $this->extractPlaceholders($product->tamplate);
    //     $customerPlaceholders = array_diff($placeholders, $this->systemFields);

    //     $rules = [];
    //     foreach ($customerPlaceholders as $field) {
    //         $rules[$field] = str_starts_with($field, 'foto_')
    //             ? 'nullable|image|max:4096'
    //             : 'nullable|string|max:2000';
    //     }
    //     $validated = $request->validate($rules);

    //     $existing = $this->findEditablePesanan($product, $pesananId);

    //     if (! $existing && $this->hasActiveTransaction($product)) {
    //         return redirect()->route('PesananCustIndex')
    //             ->with('error', 'Produk ini masih memiliki pesanan yang menunggu pembayaran.');
    //     }
    //     if ($existing) {
    //         $existing->update(['data' => $validated]);
    //         $pesanan = $existing;
    //     } else {
    //         $pesanan = Pesanan::create([
    //             'user_id'    => auth()->id(),
    //             'product_id' => $product->id,
    //             'data'       => $validated,
    //             'status'     => 'draft',
    //         ]);
    //     }

    //     foreach ($customerPlaceholders as $field) {
    //         if (str_starts_with($field, 'foto_')) {
    //             if ($request->hasFile($field)) {
    //                 $path = $request->file($field)->store('pesanan-photos', 'public');
    //                 $validated[$field] = asset('storage/' . $path);
    //             } else {
    //                 // kalau tidak upload baru, pertahankan foto lama
    //                 $validated[$field] = $existing->data[$field] ?? null;
    //             }
    //         }
    //     }

    //     if (!empty($validated['tanggal_akad_iso'])) {
    //         $validated['tanggal_akad_iso'] .= ':00+07:00';
    //     }

    //     // $existingActive = Pesanan::where('user_id', auth()->id())
    //     //     ->where('product_id', $product->id)
    //     //     ->where(function ($q) use ($pesananId) {
    //     //         $q->where('status', 'draft');
    //     //         if ($pesananId) {
    //     //             $q->orWhere('id', $pesananId);
    //     //         }
    //     //     })
    //     //     ->first();

    //     // if ($existingActive) {
    //     //     $existingActive->update(['data' => $validated, 'status' => $existingActive->status === 'paid' ? 'paid' : 'draft']);
    //     //     $pesanan = $existingActive;
    //     // } else {
    //     $pesanan = Pesanan::create([
    //         'user_id'    => auth()->id(),
    //         'product_id' => $product->id,
    //         'data'       => $validated,
    //         'status'     => 'draft',
    //     ]);
    //     // }

    //     return redirect()
    //         ->route('PesananCustPreview', encrypt($pesanan->id))
    //         ->with('success', 'Undangan berhasil disimpan.');
    // }
    public function store(Request $request, $id, $pesananId = null)
    {
        $id = $this->decryptId($id);
        $pesananId = $this->decryptOptionalId($pesananId);

        $product = Product::findOrFail($id);

        $lock = Cache::lock(Pesanan::payLockKey(auth()->id(), $product->id), 30);

        if (! $lock->get()) {
            return redirect()->route('PesananCustIndex')
                ->with('error', 'Permintaan sedang diproses, coba lagi sebentar.');
        }

        try {
            $placeholders = $this->extractPlaceholders($product->tamplate);
            $customerPlaceholders = $this->customerPlaceholders($placeholders);

            $rules = [];
            foreach ($customerPlaceholders as $field) {
                $rules[$field] = match (true) {
                    str_starts_with($field, 'foto_')                                   => 'nullable|image|max:4096',
                    str_ends_with($field, '_iso')                                      => 'nullable|date',
                    $field === 'cerita_items_json'                                    => 'nullable|string|max:20000',
                    str_contains($field, 'tautan_peta') || str_contains($field, 'url') => 'nullable|url:http,https|max:2000',
                    default                                                           => 'nullable|string|max:2000',
                };
            }
            $validated = $request->validate($rules);

            if (array_key_exists('cerita_items_json', $validated)) {
                $validated['cerita_items_json'] = $this->sanitizeCeritaItems($validated['cerita_items_json']);
            }

            // Normalisasi *_iso
            foreach ($validated as $key => $value) {
                if (str_ends_with($key, '_iso') && ! empty($value) && ! preg_match('/[+-]\d{2}:\d{2}$|Z$/', $value)) {
                    $validated[$key] = $value . ':00+07:00';
                }
            }

            // Cari pesanan + cek blocking
            $existing = $this->findEditablePesanan($product, $pesananId);

            if (! $existing && Pesanan::blockingFor(auth()->id(), $product->id)) {
                return redirect()->route('PesananCustIndex')
                    ->with('error', 'Anda sudah memiliki undangan aktif atau pembayaran yang berjalan untuk produk ini.');
            }

            $oldData     = $existing?->data ?? [];
            $dateChanged = false;

            if ($existing && $existing->status === 'paid') {
                if ($existing->isActivePeriodOver()) {
                    return redirect()->route('PesananCustIndex')
                        ->with('error', 'Masa aktif undangan sudah berakhir, undangan tidak dapat diedit lagi.');
                }

                // Field tanggal yang tidak terkirim (form diutak-atik) tidak boleh menghapus tanggal lama
                foreach ($oldData as $k => $v) {
                    if (str_ends_with($k, '_iso') && ! array_key_exists($k, $validated)) {
                        $validated[$k] = $v;
                    }
                }

                $dateChanged = $this->eventDatesChanged($oldData, $validated);

                if ($dateChanged && ! $existing->canChangeDate()) {
                    return back()->withInput()->with('error', $existing->dateLockReason());
                }
            }

            // Rentang tanggal (draft maupun paid)
            if ($error = $this->validateEventDates($oldData, $validated, $existing)) {
                return back()->withInput()->with('error', $error);
            }

            // Foto
            foreach ($customerPlaceholders as $field) {
                if (! str_starts_with($field, 'foto_')) {
                    continue;
                }

                $oldPhoto = $oldData[$field] ?? null;

                if ($request->hasFile($field)) {
                    $validated[$field] = $request->file($field)->store('pesanan-photos', 'public');
                    $this->deletePhoto($oldPhoto);
                } elseif ($request->boolean('hapus_' . $field)) {
                    $validated[$field] = null;
                    $this->deletePhoto($oldPhoto);
                } else {
                    $validated[$field] = $oldPhoto;
                }
            }

            // Field turunan dihitung dari *_iso final
            $validated = $this->withDerivedFields($validated);

            if ($existing) {
                $existing->update([
                    'data'         => $validated,
                    'date_changes' => $existing->date_changes + ($dateChanged ? 1 : 0),
                ]);
                $pesanan = $existing;
            } else {
                $pesanan = Pesanan::create([
                    'user_id'    => auth()->id(),
                    'product_id' => $product->id,
                    'data'       => $validated,
                    'status'     => 'draft',
                ]);
            }

            // SESUDAH
            if ($pesanan->status === 'paid') {
                // Edit undangan yang sudah dibayar: tetap di dashboard
                return redirect()
                    ->route('dashboardCust', encrypt($pesanan->id))
                    ->with('success', 'Perubahan undangan berhasil disimpan.');
            }

            return redirect()
                ->route('PesananCustPreview', encrypt($pesanan->id))
                ->with('success', 'Undangan berhasil disimpan.');
        } finally {
            $lock->release();
        }
    }
    /**
     * Render preview akhir (template + data tersimpan).
     */
    // public function preview($id)
    // {
    //     $id = decrypt($id);
    //     $pesanan = Pesanan::with('product')->findOrFail($id);
    //     return view('cust.pesanan-preview', ['title' => 'Pratinjau', 'pesanan' => $pesanan]);
    // }


    /**
     * Endpoint iframe untuk render HTML mentah (dipakai di pesanan-preview.blade.php)
     */
    // public function renderFinal($id, $tamuSlug = null)
    // {
    //     $id = decrypt($id);
    //     $pesanan = Pesanan::with('product')->findOrFail($id);

    //     $namaTamu = 'Bapak/Ibu/Saudara/i';

    //     if ($tamuSlug) {
    //         $tamu = Tamu::where('pesanan_id', $pesanan->id)
    //             ->where('slug', $tamuSlug)
    //             ->first();

    //         if ($tamu) {
    //             $namaTamu = $tamu->nama;

    //             if (is_null($tamu->opened_at)) {
    //                 $tamu->update(['opened_at' => now()]);
    //             }
    //         }
    //     }

    //     $html = $pesanan->product->tamplate;
    //     foreach ($pesanan->data as $key => $value) {
    //         $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], e($value ?? ''), $html);
    //     }

    //     // Ganti placeholder nama tamu
    //     $html = str_replace(['{{tamu_undangan}}', '{{ tamu_undangan }}'], e($namaTamu), $html);

    //     $html = $this->applySystemPlaceholders($html, $pesanan->product);

    //     return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    // }

    protected function guessInputType(string $field): string
    {
        return match (true) {
            str_starts_with($field, 'foto_')                                   => 'file',
            str_contains($field, 'tautan_peta') || str_contains($field, 'url') => 'url',
            str_contains($field, 'kutipan') || str_contains($field, 'ucapan')  => 'textarea',
            str_contains($field, 'iso')                                       => 'datetime-local',
            str_contains($field, 'waktu')                                     => 'time',
            default => 'text',
        };
    }

    /**
     * Buat/refresh Snap token lalu kirim ke frontend (dipanggil dari tombol "Bayar Sekarang").
     */
    public function pay(Request $request, string $id, MidtransService $midtrans)
    {
        $pesananId = $this->decryptId($id);

        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($pesananId);

        // Kunci per user + produk: dua draft berbeda untuk produk yang sama tidak bisa bayar bersamaan
        $lock = Cache::lock(Pesanan::payLockKey($pesanan->user_id, $pesanan->product_id), 60);

        if (! $lock->get()) {
            return response()->json(['message' => 'Pembayaran sedang diproses, coba lagi sebentar.'], 429);
        }

        try {
            return $this->processPay($pesananId, $midtrans);
        } finally {
            $lock->release();
        }
    }

    protected function processPay(int $pesananId, MidtransService $midtrans)
    {
        $pesanan = Pesanan::with('product')
            ->where('user_id', auth()->id())
            ->findOrFail($pesananId);

        if (! in_array($pesanan->status, ['draft', 'pending', 'failed', 'expired'])) {
            return response()->json(['message' => 'Pesanan ini tidak dapat dibayar.'], 422);
        }

        // Tolak bila ada pesanan lain (paid/pending) untuk produk yang sama
        if (Pesanan::blockingFor(auth()->id(), $pesanan->product_id, $pesanan->id)) {
            return response()->json(['message' => 'Anda sudah memiliki pesanan aktif untuk produk ini.'], 422);
        }

        if (config('services.payment.mode') === 'whatsapp') {
            return $this->processManualPay($pesanan);
        }

        // ===== Sudah ada transaksi di Midtrans? Cek dulu, jangan buat baru. =====
        if (in_array($pesanan->status, ['pending', 'failed']) && $pesanan->order_code) {
            try {
                $remote = $midtrans->getStatus($pesanan->order_code);
            } catch (\Throwable $e) {
                report($e);

                // Fail closed: jangan membuat transaksi baru jika status lama tidak diketahui
                return response()->json(['message' => 'Tidak dapat memeriksa status pembayaran. Coba lagi sebentar.'], 503);
            }

            if ((string) ($remote['status_code'] ?? '') === '404') {
                // Belum pernah di-charge (user menutup popup sebelum memilih metode).
                $umur = $pesanan->tokenAgeMinutes();

                // Token masih hidup di Midtrans: pakai lagi
                if ($pesanan->snap_token && $umur < Pesanan::TOKEN_TTL_MINUTES) {
                    return response()->json(['snap_token' => $pesanan->snap_token]);
                }

                // Baru saja lewat masa berlaku: beri jeda supaya tidak tumpang tindih dengan token lama
                if ($pesanan->snap_token && $umur < Pesanan::TOKEN_TTL_MINUTES + Pesanan::TOKEN_MARGIN_MINUTES) {
                    return response()->json([
                        'message' => 'Pembayaran sebelumnya baru saja berakhir, coba lagi beberapa menit.',
                    ], 409);
                }

                // Sudah lewat TTL + jeda dan tidak pernah di-charge: aman membuat order_code baru (lanjut ke bawah)
            } else {
                $outcome = $midtrans->applyPayload($pesanan, $remote);

                if ($outcome !== 'ok') {
                    return response()->json(['message' => 'Status pembayaran tidak konsisten. Hubungi admin.'], 409);
                }

                if ($pesanan->status === 'paid') {
                    return response()->json([
                        'already_paid' => true,
                        'message'      => 'Pembayaran sudah kami terima.',
                    ]);
                }

                if ($pesanan->status === 'challenge') {
                    return response()->json(['message' => 'Pembayaran sedang diverifikasi.'], 422);
                }

                if ($pesanan->status === 'pending') {
                    // Transaksi masih hidup: buka popup yang sama, jangan buat transaksi baru
                    if ($pesanan->snap_token) {
                        return response()->json(['snap_token' => $pesanan->snap_token]);
                    }

                    return response()->json(['message' => 'Token pembayaran tidak ditemukan. Hubungi admin.'], 409);
                }
                // expired / failed -> transaksi lama sudah mati, lanjut membuat yang baru
            }
        }

        // ===== Buat transaksi baru =====
        $previousStatus = $pesanan->status;
        // $price          = (int) round($pesanan->product->price);
        $listPrice       = (int) round($pesanan->product->price);
        $price           = $pesanan->product->final_price;          // harga setelah diskon produk
        $productDiscount = $listPrice - $price;

        [$voucher, $discount, $voucherError] = $this->reserveVoucher($pesanan, $price);

        if ($voucherError) {
            return response()->json([
                'message' => $voucherError . ' Lepas voucher di halaman pratinjau lalu coba lagi.',
            ], 422);
        }

        if (empty($pesanan->order_code) || $previousStatus !== 'draft') {
            $pesanan->order_code = 'ORD-' . $pesanan->id . '-' . now()->format('YmdHis');
        }

        $grossAmount = $price - $discount;

        $pesanan->gross_amount    = $grossAmount;
        $pesanan->discount_amount = $discount;
        $pesanan->voucher_code    = $voucher?->code;

        $items = [[
            'id'       => 'PRODUCT-' . $pesanan->product->id,
            'price'    => $listPrice,
            'quantity' => 1,
            'name'     => \Illuminate\Support\Str::limit($pesanan->product->name, 50, ''),
        ]];

        if ($productDiscount > 0) {
            $items[] = [
                'id'       => 'DISKON-' . $pesanan->product->id,
                'price'    => -$productDiscount,
                'quantity' => 1,
                'name'     => 'Diskon produk',
            ];
        }

        if ($discount > 0) {
            $items[] = [
                'id'       => 'VOUCHER-' . $voucher->code,
                'price'    => -$discount,
                'quantity' => 1,
                'name'     => 'Voucher ' . $voucher->code,
            ];
        }

        $usePaymentLink = (bool) config('services.midtrans.use_payment_link');

        $payload = [
            'transaction_details' => ['order_id' => $pesanan->order_code, 'gross_amount' => $grossAmount],
            'customer_details'    => ['first_name' => auth()->user()->name, 'email' => auth()->user()->email],
            'item_details'        => $items,
            'expiry'              => ['unit' => 'minutes', 'duration' => Pesanan::TOKEN_TTL_MINUTES],
            'callbacks'           => ['finish' => route('PesananCustPreview', encrypt($pesanan->id))],
        ];

        if ($usePaymentLink) {
            $payload['item_details'] = [[
                'id'       => 'PRODUCT-' . $pesanan->product->id,
                'price'    => $grossAmount,
                'quantity' => 1,
                'name'     => \Illuminate\Support\Str::limit($pesanan->product->name, 50, ''),
            ]];
            $payload['customer_required'] = false;
            $payload['usage_limit']       = 1;
        }

        try {
            $result = $usePaymentLink
                ? $midtrans->createPaymentLink($payload)
                : $midtrans->createSnapTransaction($payload);
        } catch (\Throwable $e) {
            report($e);
            $this->releaseReservation($pesanan, $previousStatus, $voucher);

            return response()->json(['message' => 'Gagal menghubungi payment gateway.'], 500);
        }

        // Snap -> 'token', Payment Link -> 'payment_url'
        $token = $usePaymentLink ? ($result['payment_url'] ?? null) : ($result['token'] ?? null);

        if (empty($token)) {
            \Log::error('Midtrans create payment gagal', [
                'mode'     => $usePaymentLink ? 'payment_link' : 'snap',
                'payload'  => $payload,
                'response' => $result,
            ]);

            $this->releaseReservation($pesanan, $previousStatus, $voucher);

            return response()->json([
                'message' => $result['error_messages'][0] ?? 'Gagal membuat transaksi pembayaran.',
            ], 500);
        }

        $result['token'] = $token; // dipakai blok DB::transaction di bawah

        // $payload = [
        //     'transaction_details' => ['order_id' => $pesanan->order_code, 'gross_amount' => $grossAmount],
        //     'customer_details'    => ['first_name' => auth()->user()->name, 'email' => auth()->user()->email],
        //     'item_details'        => $items,
        //     'expiry'              => ['unit' => 'minutes', 'duration' => Pesanan::TOKEN_TTL_MINUTES],
        //     'callbacks'           => ['finish' => route('PesananCustPreview', encrypt($pesanan->id))],
        // ];

        // try {
        //     $result = $midtrans->createSnapTransaction($payload);
        // } catch (\Throwable $e) {
        //     report($e);
        //     $this->releaseReservation($pesanan, $previousStatus, $voucher);

        //     return response()->json(['message' => 'Gagal menghubungi payment gateway.'], 500);
        // }

        // if (empty($result['token'])) {
        //     $this->releaseReservation($pesanan, $previousStatus, $voucher);

        //     return response()->json([
        //         'message' => $result['error_messages'][0] ?? 'Gagal membuat transaksi pembayaran.',
        //     ], 500);
        // }

        // $pesanan->snap_token    = $result['token'];
        // $pesanan->snap_token_at = now();
        // $pesanan->status        = 'pending';
        // $pesanan->save();

        \Illuminate\Support\Facades\DB::transaction(function () use ($pesanan, $result, $grossAmount, $discount, $voucher) {
            $pesanan->snap_token    = $result['token'];
            $pesanan->snap_token_at = now();
            $pesanan->status        = 'pending';
            $pesanan->save();

            \App\Models\PesananCharge::updateOrCreate(
                ['order_code' => $pesanan->order_code],
                [
                    'pesanan_id'      => $pesanan->id,
                    'gross_amount'    => $grossAmount,
                    'discount_amount' => $discount,
                    'voucher_id'      => $voucher?->id,
                ]
            );
        });

        return response()->json(['snap_token' => $result['token']]);
    }

    /**
     * @return array{0: ?Voucher, 1: int, 2: ?string} [voucher, diskon, pesan error]
     */
    protected function reserveVoucher(Pesanan $pesanan, int $price): array
    {
        if (! $pesanan->voucher_id) {
            return [null, 0, null];
        }

        return DB::transaction(function () use ($pesanan, $price) {
            $voucher = Voucher::query()->lockForUpdate()->find($pesanan->voucher_id);

            if (! $voucher) {
                return [null, 0, 'Voucher tidak ditemukan.'];
            }

            if ($error = $voucher->validationError($price)) {
                return [null, 0, $error];
            }

            if (! is_null($voucher->quota)) {
                $reserved = Pesanan::where('voucher_id', $voucher->id)
                    ->where('id', '!=', $pesanan->id)
                    ->whereIn('status', ['pending', 'challenge'])
                    ->count();

                if ($voucher->used_count + $reserved >= $voucher->quota) {
                    return [null, 0, 'Kuota voucher sudah habis.'];
                }
            }

            // Tandai pending agar langsung terhitung sebagai reservasi kuota
            $pesanan->forceFill(['status' => 'pending'])->save();

            return [$voucher, $voucher->calculateDiscount($price), null];
        });
    }

    protected function releaseReservation(Pesanan $pesanan, string $previousStatus, ?Voucher $voucher): void
    {
        if ($voucher) {
            Pesanan::whereKey($pesanan->id)->update(['status' => $previousStatus]);
        }
    }

    /**
     * Webhook notifikasi dari server Midtrans (bukan dari browser user).
     * Daftarkan URL-nya di Midtrans Dashboard > Settings > Configuration > Payment Notification URL.
     */
    public function notification(Request $request, MidtransService $midtrans)
    {
        $payload = $request->all();

        $orderId      = $payload['order_id'] ?? null;
        $statusCode   = $payload['status_code'] ?? null;
        $grossAmount  = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (! $orderId || ! $statusCode || ! $grossAmount || ! $signatureKey) {
            return response()->json(['message' => 'Payload tidak lengkap.'], 400);
        }

        if (! $midtrans->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $pesanan = Pesanan::with('product')->where('order_code', $orderId)->first();

        if (! $pesanan && preg_match('/^ORD-(\d+)-/', $orderId, $m)) {
            $pesanan = Pesanan::with('product')->find((int) $m[1]);
        }

        if (! $pesanan) {
            report(new \Exception(
                "Webhook Midtrans untuk order_code tidak dikenal: {$orderId} "
                    . "(status: " . ($payload['transaction_status'] ?? '-') . "). Periksa manual, mungkin perlu refund."
            ));

            PaymentIssue::record(
                'unknown_order',
                "Webhook untuk order_code tidak dikenal: {$orderId} (status: " . ($payload['transaction_status'] ?? '-') . '). Mungkin perlu refund.',
                null,
                $orderId,
                $payload['transaction_id'] ?? null,
                $payload
            );

            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        return match ($midtrans->applyPayload($pesanan, $payload)) {
            'amount_mismatch' => response()->json(['message' => 'Jumlah pembayaran tidak sesuai.'], 422),
            'ignored'         => response()->json(['message' => 'Notifikasi diabaikan, status sudah final.'], 200),
            default           => response()->json(['message' => 'OK']),
        };
    }

    // /**
    //  * Daftar ucapan (dipanggil via fetch dari halaman undangan).
    //  */
    // public function wishesIndex($id)
    // {
    //     $pesananId = decrypt($id);

    //     $wishes = Wish::where('pesanan_id', $pesananId)
    //         ->latest()
    //         ->get(['nama', 'kehadiran', 'pesan', 'created_at']);

    //     return response()->json($wishes);
    // }

    // /**
    //  * Simpan ucapan baru dari tamu (endpoint publik, tanpa login).
    //  */
    // public function wishesStore(Request $request, $id)
    // {
    //     $pesananId = decrypt($id);
    //     $pesanan = Pesanan::findOrFail($pesananId);

    //     $validated = $request->validate([
    //         'nama'      => 'required|string|max:255',
    //         'kehadiran' => 'required|in:hadir,tidak_hadir,ragu',
    //         'pesan'     => 'nullable|string|max:1000',
    //     ]);

    //     $wish = Wish::create([
    //         'pesanan_id' => $pesanan->id,
    //         'nama'       => $validated['nama'],
    //         'kehadiran'  => $validated['kehadiran'],
    //         'pesan'      => $validated['pesan'] ?? null,
    //     ]);

    //     return response()->json(['message' => 'Ucapan berhasil dikirim', 'data' => $wish]);
    // }

    public function cancel($id, MidtransService $midtrans)
    {
        $pesananId = $this->decryptId($id);

        $pesanan = Pesanan::with('product')
            ->where('user_id', auth()->id())
            ->findOrFail($pesananId);

        $lock = Cache::lock(Pesanan::payLockKey($pesanan->user_id, $pesanan->product_id), 60);

        if (! $lock->get()) {
            return redirect()->back()->with('error', 'Pesanan sedang diproses, coba lagi sebentar.');
        }

        try {
            $pesanan->refresh(); // status terbaru setelah lock didapat

            if (! in_array($pesanan->status, ['draft', 'pending'])) {
                return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses atau dibayar.');
            }

            // Jika sudah ada transaksi di Midtrans, matikan dulu agar VA/QR lama tidak bisa dibayar
            // if ($pesanan->status === 'pending' && $pesanan->order_code) {
            if ($pesanan->status === 'pending' && $pesanan->order_code && config('services.payment.mode') !== 'whatsapp') {
                try {
                    $remote = $midtrans->getStatus($pesanan->order_code);

                    if ((string) ($remote['status_code'] ?? '') === '404') {
                        // Belum di-charge, jadi tidak ada yang bisa di-cancel di Midtrans.
                        // Token Snap tetap bisa dibayar sampai kedaluwarsa, jadi tolak pembatalan
                        // selama token masih hidup agar tidak muncul pembayaran ganda.
                        if (
                            $pesanan->snap_token
                            && $pesanan->tokenAgeMinutes() < Pesanan::TOKEN_TTL_MINUTES + Pesanan::TOKEN_MARGIN_MINUTES
                        ) {
                            return redirect()->back()->with(
                                'error',
                                'Pembayaran masih aktif dan belum dapat dibatalkan. Pesanan akan kedaluwarsa otomatis atau selesaikan pembayarannya.'
                            );
                        }
                    } else {
                        $midtrans->applyPayload($pesanan, $remote);

                        if ($pesanan->status === 'paid') {
                            return redirect()->back()->with('error', 'Pesanan sudah dibayar dan tidak dapat dibatalkan.');
                        }

                        if (in_array($pesanan->status, ['pending', 'challenge'])) {
                            $res = $midtrans->cancelTransaction($pesanan->order_code);

                            if ((string) ($res['status_code'] ?? '') !== '200') {
                                return redirect()->back()->with('error', 'Gagal membatalkan transaksi di payment gateway. Coba lagi.');
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    report($e);

                    return redirect()->back()->with('error', 'Tidak dapat menghubungi payment gateway. Coba lagi sebentar.');
                }
            }

            $pesanan->update(['status' => 'cancel']);

            return redirect()->route('PesananCustIndex')->with('success', 'Pesanan berhasil dibatalkan.');
        } finally {
            $lock->release();
        }
    }

    /**
     * Ganti semua placeholder sistem (bukan isian user).
     * Nama file foto latar ditulis langsung di template, tidak disimpan di DB.
     */
    // protected function applySystemPlaceholders(string $html, Product $product): string
    // {
    //     $map = [
    //         'base_url'       => asset('storage/background'),
    //         'musik_url'      => $product->musik ? asset('storage/musik/' . $product->musik) : '',
    //         'background_url' => $product->background ? asset('storage/background/' . $product->background) : '',
    //     ];

    //     foreach ($map as $key => $value) {
    //         $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], $value, $html);
    //     }

    //     return $html;
    // }
    protected function applySystemPlaceholders(
        string $html,
        Product $product,
        ?Pesanan $pesanan = null,
        bool $preview = false
    ): string {
        $map = [
            'base_url'       => asset('storage/background'),
            'musik_url'      => $product->musik ? asset('storage/musik/' . $product->musik) : '',
            'background_url' => $product->background ? asset('storage/background/' . $product->background) : '',
            // Preview / belum ada pesanan => data URL kosong; publik => route asli
            'wishes_url'     => ($pesanan && ! $preview)
                ? route('PesananCustWishesIndex', $pesanan->public_token)
                : self::PREVIEW_WISHES_URL,
        ];

        foreach ($map as $key => $value) {
            $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], $value, $html);
        }

        return $html;
    }

    protected function escapeJsString(string $value): string
    {
        return strtr($value, [
            '\\'       => '\\\\',
            '"'        => '\\"',
            "'"        => '\\u0027',
            '<'        => '\\u003C',
            '>'        => '\\u003E',
            '&'        => '\\u0026',
            "\r"       => '',
            "\n"       => '\\n',
            "\u{2028}" => '\\u2028',
            "\u{2029}" => '\\u2029',
        ]);
    }

    protected function sanitizeCeritaItems(?string $json): string
    {
        $items = json_decode($json ?: '[]', true);

        if (! is_array($items)) {
            return '[]';
        }

        $str = fn($v, int $max) => mb_substr(is_scalar($v) ? (string) $v : '', 0, $max);
        $clean = [];

        foreach (array_slice($items, 0, 20) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $clean[] = [
                'tahun'     => $str($item['tahun'] ?? '', 10),
                'judul'     => $str($item['judul'] ?? '', 100),
                'deskripsi' => $str($item['deskripsi'] ?? '', 500),
            ];
        }

        return json_encode($clean, JSON_UNESCAPED_UNICODE);
    }

    // protected function calcDiscount(Pesanan $pesanan): array
    // {
    //     $price   = (int) round($pesanan->product->price);
    //     $voucher = $pesanan->voucher_id ? Voucher::find($pesanan->voucher_id) : null;

    //     if (!$voucher || $voucher->validationError($price)) {
    //         return [null, 0];
    //     }

    //     return [$voucher, $voucher->calculateDiscount($price)];
    // }

    // public function applyVoucher(Request $request, $id)
    // {
    //     $pesanan = Pesanan::with('product')
    //         ->where('user_id', auth()->id())
    //         ->findOrFail(decrypt($id));

    //     if ($pesanan->status !== 'draft') {
    //         return back()->with('voucher_error', 'Voucher hanya bisa dipakai sebelum pembayaran dimulai.');
    //     }

    //     $request->validate(['code' => 'required|string|max:50']);

    //     $voucher = Voucher::where('code', Voucher::normalize($request->code))->first();
    //     if (!$voucher) {
    //         return back()->with('voucher_error', 'Kode voucher tidak ditemukan.');
    //     }

    //     if ($error = $voucher->validationError((int) round($pesanan->product->price))) {
    //         return back()->with('voucher_error', $error);
    //     }

    //     $pesanan->update(['voucher_id' => $voucher->id, 'voucher_code' => $voucher->code]);

    //     return back()->with('success', 'Voucher ' . $voucher->code . ' berhasil dipakai.');
    // }

    // public function removeVoucher($id)
    // {
    //     $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail(decrypt($id));

    //     if ($pesanan->status === 'draft') {
    //         $pesanan->update(['voucher_id' => null, 'voucher_code' => null, 'discount_amount' => 0]);
    //     }

    //     return back()->with('success', 'Voucher dilepas.');
    // }

    /**
     * Pesanan yang boleh diedit: draft, atau paid (edit undangan setelah bayar).
     * pending/failed/expired/cancel TIDAK boleh diedit.
     */
    protected function findEditablePesanan(Product $product, ?int $pesananId): ?Pesanan
    {
        $base = Pesanan::where('user_id', auth()->id())->where('product_id', $product->id);

        if ($pesananId) {
            // ID eksplisit: hanya pesanan itu, tidak pernah berganti diam-diam ke pesanan lain.
            // Draft/paid milik user untuk produk ini, selain itu 404.
            return (clone $base)->whereKey($pesananId)->whereIn('status', ['draft', 'paid'])->firstOrFail();
        }

        // Tanpa ID (alur pesan baru): hanya draft. Pesanan paid hanya lewat ID eksplisit.
        return $base->where('status', 'draft')->latest('id')->first();
    }

    protected function hasActiveTransaction(Product $product): bool
    {
        return Pesanan::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->whereIn('status', ['pending', 'challenge'])
            ->exists();
    }

    protected array $jsStringFields = ['cerita_items_json'];


    protected function paidPesananOrFail(string $token): Pesanan
    {
        $pesanan = Pesanan::where('public_token', $token)->firstOrFail();
        abort_unless($pesanan->status === 'paid', 404);
        abort_if($pesanan->isActivePeriodOver(), 410, 'Masa aktif undangan ini telah berakhir.');

        return $pesanan;
    }

    /** Preview milik owner (semua status), dipakai iframe di halaman preview. */
    public function renderOwner(Request $request, $id)
    {
        $pesanan = Pesanan::with('product')
            ->where('user_id', auth()->id())
            ->findOrFail($this->decryptId($id));

        // return $this->htmlResponse($pesanan, null, preview: true);
        if ($pesanan->status !== 'paid' && $request->header('Sec-Fetch-Dest') !== 'iframe') {
            abort(403);
        }
        $guarded = $pesanan->status !== 'paid';
        $response = $this->htmlResponse($pesanan, null, preview: true);
        if ($guarded) {
            $response->setContent($this->injectPreviewGuard($response->getContent()));
        }
        // return $response;
        return $response
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /** Publik: hanya undangan yang sudah dibayar. */
    public function renderFinal($token, $tamuSlug = null)
    {
        $pesanan = Pesanan::with('product')->where('public_token', $token)->firstOrFail();
        abort_unless($pesanan->status === 'paid', 404);
        abort_if($pesanan->isActivePeriodOver(), 410, 'Masa aktif undangan ini telah berakhir.');

        // $namaTamu = 'Bapak/Ibu/Saudara/i';
        $namaTamu = null;

        if ($tamuSlug) {
            $tamu = Tamu::where('pesanan_id', $pesanan->id)->where('slug', $tamuSlug)->first();

            if ($tamu) {
                $namaTamu = $tamu->nama;

                if (is_null($tamu->opened_at)) {
                    $tamu->update(['opened_at' => now()]);
                }
            }
        }

        return $this->htmlResponse($pesanan, $namaTamu);
    }

    // protected function htmlResponse(Pesanan $pesanan, string $namaTamu = 'Bapak/Ibu/Saudara/i')
    // {
    //     $html = $pesanan->product->tamplate;

    //     foreach (($pesanan->data ?? []) as $key => $value) {
    //         if (is_array($value)) {
    //             continue;
    //         }

    //         $safe = in_array($key, $this->jsStringFields, true)
    //             ? $this->escapeJsString((string) $value)
    //             : e((string) $value);

    //         $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], $safe, $html);
    //     }

    //     $html = str_replace(['{{tamu_undangan}}', '{{ tamu_undangan }}'], e($namaTamu), $html);
    //     $html = $this->applySystemPlaceholders($html, $pesanan->product, $pesanan);

    //     return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    // }
    // protected function htmlResponse(Pesanan $pesanan, string $namaTamu = 'Bapak/Ibu/Saudara/i', bool $preview = false)
    // {
    //     $html = $pesanan->product->tamplate;

    //     foreach ($this->withDerivedFields($pesanan->data ?? []) as $key => $value) {
    //         if (is_array($value)) {
    //             continue;
    //         }

    //         // foto_* disimpan sebagai path relatif => ubah ke URL saat render (poin 7)
    //         if (str_starts_with($key, 'foto_')) {
    //             $value = $this->photoUrl($value);
    //         }

    //         $safe = in_array($key, $this->jsStringFields, true)
    //             ? $this->escapeJsString((string) $value)
    //             : e((string) $value);

    //         $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], $safe, $html);
    //     }

    //     $html = str_replace(['{{tamu_undangan}}', '{{ tamu_undangan }}'], e($namaTamu), $html);
    //     $html = $this->applySystemPlaceholders($html, $pesanan->product, $pesanan, $preview);

    //     return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    // }
    // protected function htmlResponse(Pesanan $pesanan, ?string $namaTamu = 'Bapak/Ibu/Saudara/i', bool $preview = false)
    // {
    //     $html = $pesanan->product->tamplate;

    //     // 1) Nama tamu DULU, toleran terhadap spasi
    //     $html = preg_replace_callback(
    //         '/\{\{\s*tamu_undangan\s*\}\}/',
    //         fn () => e($namaTamu),
    //         $html
    //     );

    //     // 2) Data pesanan
    //     foreach ($this->withDerivedFields($pesanan->data ?? []) as $key => $value) {
    //         if (is_array($value) || $key === 'tamu_undangan') {   // <-- skip data lama
    //             continue;
    //         }

    //         if (str_starts_with($key, 'foto_')) {
    //             $value = $this->photoUrl($value);
    //         }

    //         $safe = in_array($key, $this->jsStringFields, true)
    //             ? $this->escapeJsString((string) $value)
    //             : e((string) $value);

    //         $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], $safe, $html);
    //     }

    //     $html = $this->applySystemPlaceholders($html, $pesanan->product, $pesanan, $preview);

    //     return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    // }

    protected function htmlResponse(
        Pesanan $pesanan,
        ?string $namaTamu = 'Bapak/Ibu/Saudara/i',
        bool $preview = false
    ) {
        $namaTamu = $namaTamu ?? 'Bapak/Ibu/Saudara/i';

        $html = $pesanan->product->tamplate;

        // 1) Nama tamu DULU, toleran terhadap spasi
        $html = preg_replace_callback(
            '/\{\{\s*tamu_undangan\s*\}\}/',
            fn() => e($namaTamu),
            $html
        );

        // 2) Data pesanan
        foreach ($this->withDerivedFields($pesanan->data ?? []) as $key => $value) {
            if (is_array($value) || $key === 'tamu_undangan') {
                continue;
            }

            if (str_starts_with($key, 'foto_')) {
                $value = $this->photoUrl($value);
            }

            $safe = in_array($key, $this->jsStringFields, true)
                ? $this->escapeJsString((string) $value)
                : e((string) $value);

            $html = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], $safe, $html);
        }

        $html = $this->applySystemPlaceholders($html, $pesanan->product, $pesanan, $preview);

        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }


    protected function cleanText(?string $value, bool $multiline = false): string
    {
        $value = strip_tags((string) $value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x{200B}-\x{200F}\x{202A}-\x{202E}]/u', '', $value) ?? '';

        return $multiline
            ? trim($value)
            : trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }

    public function wishesIndex($id)
    {
        $pesanan = $this->paidPesananOrFail($id);

        return response()->json(
            Wish::where('pesanan_id', $pesanan->id)
                ->latest()->limit(500)
                ->get(['nama', 'kehadiran', 'pesan', 'created_at'])
        )->header('X-Content-Type-Options', 'nosniff');
    }

    public function wishesStore(Request $request, $id)
    {
        $pesanan = $this->paidPesananOrFail($id);

        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'kehadiran' => 'required|in:hadir,tidak_hadir,ragu',
            'pesan'     => 'nullable|string|max:1000',
        ]);

        $nama  = $this->cleanText($validated['nama']);
        $pesan = $this->cleanText($validated['pesan'] ?? '', multiline: true);

        if ($nama === '') {
            return response()->json(['message' => 'Nama tidak valid.'], 422);
        }

        if (Wish::where('pesanan_id', $pesanan->id)->count() >= self::MAX_WISHES_PER_ORDER) {
            return response()->json(['message' => 'Kolom ucapan sudah penuh.'], 429);
        }

        // Cegah kiriman ganda/berulang
        $duplicate = Wish::where('pesanan_id', $pesanan->id)
            ->where('nama', $nama)
            ->where('pesan', $pesan !== '' ? $pesan : null)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if ($duplicate) {
            return response()->json(['message' => 'Ucapan serupa sudah terkirim.'], 422);
        }

        $wish = Wish::create([
            'pesanan_id' => $pesanan->id,
            'nama'       => $nama,
            'kehadiran'  => $validated['kehadiran'],
            'pesan'      => $pesan !== '' ? $pesan : null,
        ]);

        try {
            $pesanan->user?->notify(new NewWishNotification($pesanan->id, $nama, $validated['kehadiran']));
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json(['message' => 'Ucapan berhasil dikirim', 'data' => $wish]);
    }

    protected function calcDiscount(Pesanan $pesanan): array
    {
        // $price   = (int) round($pesanan->product->price);
        $price = $pesanan->product->final_price;
        $voucher = $pesanan->voucher_id ? Voucher::find($pesanan->voucher_id) : null;

        if (! $voucher) {
            return [null, 0, $pesanan->voucher_id ? 'Voucher tidak ditemukan.' : null];
        }

        if ($error = $voucher->validationError($price)) {
            return [null, 0, $error];
        }

        return [$voucher, $voucher->calculateDiscount($price), null];
    }

    public function preview($id)
    {
        $pesanan = Pesanan::with('product')
            ->where('user_id', auth()->id())
            ->findOrFail($this->decryptId($id));

        $listPrice = (int) round($pesanan->product->price);

        if (in_array($pesanan->status, ['pending', 'challenge', 'paid'])) {
            $voucher      = $pesanan->voucher;
            $voucherError = null;
            $discount     = (int) $pesanan->discount_amount;
            $total        = (int) ($pesanan->gross_amount ?? ($pesanan->product->final_price - $discount));
        } else {
            [$voucher, $discount, $voucherError] = $this->calcDiscount($pesanan);
            $total = $pesanan->product->final_price - $discount;
        }

        $productDiscount = max(0, $listPrice - $total - $discount);

        return view('cust.pesanan-preview', [
            'title'           => 'Pratinjau',
            'pesanan'         => $pesanan,
            'voucher'         => $voucher,
            'discount'        => $discount,
            'total'           => $total,
            'voucherError'    => $voucherError,
            'productDiscount' => $productDiscount,
        ]);
    }

    protected array $voucherEditableStatuses = ['draft', 'failed', 'expired'];

    public function applyVoucher(Request $request, $id)
    {
        $pesanan = Pesanan::with('product')
            ->where('user_id', auth()->id())
            ->findOrFail($this->decryptId($id));

        if (! in_array($pesanan->status, $this->voucherEditableStatuses)) {
            return back()->with('voucher_error', 'Voucher hanya bisa diubah sebelum pembayaran dimulai.');
        }

        $request->validate(['code' => 'required|string|max:50']);

        $voucher = Voucher::where('code', Voucher::normalize($request->code))->first();

        if (! $voucher) {
            return back()->with('voucher_error', 'Kode voucher tidak ditemukan.');
        }

        if ($error = $voucher->validationError($pesanan->product->final_price)) {
            return back()->with('voucher_error', $error);
        }

        $pesanan->update(['voucher_id' => $voucher->id, 'voucher_code' => $voucher->code]);

        return back()->with('success', 'Voucher ' . $voucher->code . ' berhasil dipakai.');
    }

    public function removeVoucher($id)
    {
        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($this->decryptId($id));

        if (in_array($pesanan->status, $this->voucherEditableStatuses)) {
            $pesanan->update(['voucher_id' => null, 'voucher_code' => null, 'discount_amount' => 0]);
        }

        return back()->with('success', 'Voucher dilepas.');
    }

    /**
     * Path relatif (pesanan-photos/x.jpg) -> URL sesuai APP_URL saat ini.
     * Data lama berupa URL absolut dinormalisasi kalau menunjuk ke /storage/pesanan-photos/...
     */
    protected function photoUrl(?string $value): string
    {
        if (! $value) {
            return '';
        }

        // Legacy: https://domain-lama/storage/pesanan-photos/abc.jpg => pesanan-photos/abc.jpg
        if (preg_match('#/storage/(pesanan-photos/[^?\#]+)$#', $value, $m)) {
            $value = $m[1];
        }

        // URL eksternal lain dibiarkan apa adanya
        if (preg_match('#^(https?:)?//#', $value)) {
            return $value;
        }

        return asset('storage/' . ltrim($value, '/'));
    }

    /**
     * Hapus file foto dari disk public. Hanya menyentuh folder pesanan-photos
     * (mendukung data lama yang tersimpan sebagai URL absolut).
     */
    protected function deletePhoto(?string $value): void
    {
        if (! $value) {
            return;
        }

        if (preg_match('#/storage/(pesanan-photos/[^?\#]+)$#', $value, $m)) {
            $value = $m[1];
        }

        if (str_starts_with($value, 'pesanan-photos/')) {
            Storage::disk('public')->delete($value);
        }
    }

    protected function isoTimestamp($value): ?int
    {
        if (empty($value)) {
            return null;
        }

        try {
            return \Illuminate\Support\Carbon::parse($value, Pesanan::EVENT_TZ)->timestamp;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** True jika salah satu field *_iso berubah nilainya (dibandingkan sebagai waktu, bukan string). */
    protected function eventDatesChanged(array $old, array $new): bool
    {
        $keys = array_unique(array_merge(array_keys($old), array_keys($new)));

        foreach ($keys as $key) {
            if (! str_ends_with($key, '_iso')) {
                continue;
            }

            if ($this->isoTimestamp($old[$key] ?? null) !== $this->isoTimestamp($new[$key] ?? null)) {
                return true;
            }
        }

        return false;
    }

    /** Placeholder yang diisi user: bukan field sistem dan bukan field turunan. */
    protected function customerPlaceholders(array $placeholders): array
    {
        return array_values(array_diff($placeholders, $this->systemFields, array_keys($this->derivedFields)));
    }

    /** Hitung ulang field turunan dari *_iso. Sumber kebenaran tunggal, tidak pernah dari input user. */
    protected function withDerivedFields(array $data): array
    {
        foreach ($this->derivedFields as $target => $source) {
            if (! array_key_exists($source, $data)) {
                continue;
            }

            $ts = $this->isoTimestamp($data[$source]);

            if ($ts === null) {
                $data[$target] = '';
                continue;
            }

            $d = Carbon::createFromTimestamp($ts, Pesanan::EVENT_TZ);

            $data[$target] = match ($target) {
                'tanggal_akad_display' => $d->day . ' ' . $this->monthNames[$d->month - 1] . ' ' . $d->year,
                'hari_akad'            => $this->dayNames[$d->dayOfWeek],
                default                => '',
            };
        }

        return $data;
    }

    /** Validasi rentang tanggal. Hanya tanggal yang BERUBAH yang dicek, jadi edit field lain tetap bisa. */
    protected function validateEventDates(array $old, array $new, ?Pesanan $existing): ?string
    {
        [$min, $max] = Pesanan::eventDateBounds($existing);

        foreach ($new as $key => $value) {
            if (! str_ends_with($key, '_iso')) {
                continue;
            }

            if (empty($value)) {
                if ($existing && $existing->status === 'paid' && ! empty($old[$key])) {
                    return 'Tanggal acara tidak boleh dikosongkan.';
                }
                continue;
            }

            $ts = $this->isoTimestamp($value);

            if ($ts === null) {
                return 'Format tanggal acara tidak valid.';
            }

            if ($ts === $this->isoTimestamp($old[$key] ?? null)) {
                continue; // tidak berubah
            }

            $date = Carbon::createFromTimestamp($ts, Pesanan::EVENT_TZ);

            if ($date->lt($min)) {
                return 'Tanggal acara tidak boleh di masa lalu.';
            }

            if ($date->gt($max)) {
                return 'Tanggal acara maksimal ' . Pesanan::MAX_EVENT_MONTHS_AHEAD
                    . ' bulan ke depan (sampai ' . $max->translatedFormat('d F Y') . ').';
            }
        }

        return null;
    }

    // PesananCustController
    public function previewRender(Request $request, $id)
    {
        $product = Product::findOrFail($this->decryptId($id));

        $html = $product->tamplate;
        $html = preg_replace_callback('/\{\{\s*tamu_undangan\s*\}\}/', fn() => e('Nama Tamu Undangan'), $html);
        foreach ($this->customerPlaceholders($this->extractPlaceholders($html)) as $field) {
            if (str_starts_with($field, 'foto_')) {
                // foto: kirim dataURL dari browser, validasi prefix data:image/
                $v = (string) $request->input($field, '');
                $v = str_starts_with($v, 'data:image/') ? $v : '';
            } else {
                $v = (string) $request->input($field, '');
                $v = in_array($field, $this->jsStringFields, true)
                    ? $this->escapeJsString($v) : e($v);
            }
            $html = preg_replace_callback(
                '/\{\{\s*' . preg_quote($field, '/') . '\s*\}\}/',
                fn() => $v,
                $html
            );
        }

        $html = $this->applySystemPlaceholders($html, $product);
        $html = $this->injectPreviewGuard($html);

        // return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
        return response($html)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    protected function injectPreviewGuard(string $html): string
    {
        $guard = <<<'HTML'
        <style>
        html,body{
        -webkit-user-select:none!important;user-select:none!important;
        -webkit-touch-callout:none!important;
        }
        img,video,canvas,svg{-webkit-user-drag:none!important;user-drag:none!important}
        input,textarea{-webkit-user-select:text!important;user-select:text!important}
        @media print{html,body{display:none!important}}
        .__shield{filter:blur(24px)!important;pointer-events:none!important}
        </style>
        <script>
        (function(){
        var root = document.documentElement;

        function shield(on){
            root.classList.toggle('__shield', on);
        }

        // 1. Klik kanan, salin, potong, seret, pilih teks
        ['contextmenu','copy','cut','dragstart','selectstart'].forEach(function(ev){
            document.addEventListener(ev, function(e){
            var t = e.target;
            if (t && (t.tagName==='INPUT' || t.tagName==='TEXTAREA')) return;
            e.preventDefault();
            }, true);
        });

        // 2. Pintasan keyboard
        document.addEventListener('keydown', function(e){
            var k = (e.key || '').toLowerCase();
            var ctrl = e.ctrlKey || e.metaKey;

            // PrintScreen / Win / Cmd+Shift+3-4-5 -> kaburkan & kosongkan clipboard
            if (k === 'printscreen' || k === 'meta' ||
                (e.metaKey && e.shiftKey && ['3','4','5'].indexOf(k) > -1) ||
                (e.shiftKey && e.metaKey && k === 's')) {
            shield(true);
            try { navigator.clipboard && navigator.clipboard.writeText(''); } catch(_) {}
            setTimeout(function(){ shield(false); }, 1500);
            return;
            }

            var blocked =
            e.key === 'F12' ||
            (ctrl && ['s','u','p','c','x','a'].indexOf(k) > -1) ||
            (ctrl && e.shiftKey && ['i','j','c','k'].indexOf(k) > -1);

            if (blocked) { e.preventDefault(); e.stopPropagation(); }
        }, true);

        document.addEventListener('keyup', function(e){
            if ((e.key||'').toLowerCase() === 'printscreen') {
            try { navigator.clipboard && navigator.clipboard.writeText(''); } catch(_) {}
            }
        }, true);

        // 3. Kaburkan saat tab disembunyikan (alat perekam/switch app sering memicu ini)
        document.addEventListener('visibilitychange', function(){
            shield(document.visibilityState !== 'visible');
        });
        })();
        </script>
        HTML;

        return stripos($html, '</body>') !== false
            ? preg_replace('~</body>~i', addcslashes($guard, '\\$') . '</body>', $html, 1)
            : $html . $guard;
    }

    protected function processManualPay(Pesanan $pesanan)
    {
        // Sudah menunggu konfirmasi: buka WhatsApp lagi, jangan buat order baru
        if ($pesanan->status === 'pending' && $pesanan->order_code) {
            return response()->json(['whatsapp_url' => $this->whatsappUrl($pesanan)]);
        }

        $price = $pesanan->product->final_price;

        [$voucher, $discount, $voucherError] = $this->reserveVoucher($pesanan, $price);

        if ($voucherError) {
            return response()->json([
                'message' => $voucherError . ' Lepas voucher di halaman pratinjau lalu coba lagi.',
            ], 422);
        }

        $grossAmount = $price - $discount;

        DB::transaction(function () use ($pesanan, $grossAmount, $discount, $voucher) {
            $pesanan->order_code      = 'ORD-' . $pesanan->id . '-' . now()->format('YmdHis');
            $pesanan->gross_amount    = $grossAmount;
            $pesanan->discount_amount = $discount;
            $pesanan->voucher_code    = $voucher?->code;
            $pesanan->snap_token_at   = now();
            $pesanan->status          = 'pending';
            $pesanan->save();

            \App\Models\PesananCharge::updateOrCreate(
                ['order_code' => $pesanan->order_code],
                [
                    'pesanan_id'      => $pesanan->id,
                    'gross_amount'    => $grossAmount,
                    'discount_amount' => $discount,
                    'voucher_id'      => $voucher?->id,
                ]
            );
        });

        return response()->json(['whatsapp_url' => $this->whatsappUrl($pesanan)]);
    }

    protected function whatsappUrl(Pesanan $pesanan): string
    {
        $text = "Halo Admin Niskala, saya ingin konfirmasi pembayaran.\n\n"
            . "Kode pesanan: {$pesanan->order_code}\n"
            . "Produk: {$pesanan->product->name}\n"
            . 'Total: Rp ' . number_format((int) $pesanan->gross_amount, 0, ',', '.') . "\n"
            . 'Nama akun: ' . auth()->user()->name . "\n\n"
            . 'Berikut bukti transfernya:';

        return 'https://wa.me/' . config('services.payment.whatsapp_number') . '?text=' . rawurlencode($text);
    }
}
