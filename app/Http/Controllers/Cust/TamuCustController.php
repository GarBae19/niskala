<?php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TamuCustController extends Controller
{
    public function index($id)
    {
        $pesananId = $this->decryptId($id);

        $pesanan = Pesanan::where('user_id', auth()->id())
            ->with('product')
            ->findOrFail($pesananId);

        abort_unless(
            $pesanan->status === 'paid',
            403,
            'Fitur tamu undangan hanya tersedia untuk undangan yang sudah dibayar.'
        );

        $tamus = $pesanan->tamus()->latest()->get();

        return view('cust.tamu', [
            'title'   => 'Tamu Undangan',
            'pesanan' => $pesanan,
            'tamus'   => $tamus,
        ]);
    }

    public function store(Request $request, $id)
    {
        $pesananId = $this->decryptId($id);

        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($pesananId);
        abort_unless($pesanan->status === 'paid', 403);
        abort_if($pesanan->isActivePeriodOver(), 403, 'Masa aktif undangan sudah berakhir.');

        $request->validate([
            'nama' => 'required|string|max:20000',
        ]);

        // Satu nama per baris
        $names = collect(preg_split('/\R/u', $request->input('nama')))
            ->map(fn ($n) => trim($n))
            ->filter()
            ->unique()
            ->values();

        if ($names->isEmpty()) {
            return back()->withErrors(['nama' => 'Masukkan minimal satu nama tamu.'])->withInput();
        }

        if ($names->count() > 200) {
            return back()->withErrors(['nama' => 'Maksimal 200 nama sekali tambah.'])->withInput();
        }

        $tooLong = $names->first(fn ($n) => mb_strlen($n) > 255);
        if ($tooLong !== null) {
            return back()->withErrors([
                'nama' => 'Setiap nama maksimal 255 karakter. Periksa: "' . \Illuminate\Support\Str::limit($tooLong, 40) . '"',
            ])->withInput();
        }

        DB::transaction(function () use ($pesanan, $names) {
            foreach ($names as $nama) {
                $pesanan->tamus()->create(['nama' => $nama]);
            }
        });

        return redirect()
            ->route('TamuCustIndex', encrypt($pesanan->id))
            ->with('success', $names->count() > 1
                ? $names->count() . ' tamu berhasil ditambahkan.'
                : 'Tamu berhasil ditambahkan.');
    }

    public function destroy($id, $tamuId)
    {
        $pesananId = $this->decryptId($id);

        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($pesananId);
        abort_unless($pesanan->status === 'paid', 403);
        

        $tamu = Tamu::where('pesanan_id', $pesanan->id)->findOrFail($tamuId);
        $tamu->delete();

        return redirect()
            ->route('TamuCustIndex', encrypt($pesanan->id))
            ->with('success', 'Tamu dihapus.');
    }
}
