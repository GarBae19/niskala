<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class VoucherAdminController extends Controller
{
    public function index()
    {
        return view('admin.vouchers.index', [
            'title'    => 'Voucher',
            'vouchers' => Voucher::latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.vouchers.form', ['title' => 'Voucher', 'voucher' => new Voucher(['type' => 'percent', 'is_active' => true, 'min_purchase' => 0])]);
    }

    public function store(Request $request)
    {
        Voucher::create($this->validated($request));

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher dibuat.');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.form', ['title' => 'Voucher', 'voucher' => $voucher]);
    }

    public function update(Request $request, Voucher $voucher)
    {
        $voucher->update($this->validated($request, $voucher));

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        if ($voucher->used_count > 0) {
            return back()->with('error', 'Voucher sudah pernah dipakai. Nonaktifkan saja agar riwayat tetap utuh.');
        }

        $voucher->delete();

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher dihapus.');
    }

    protected function validated(Request $request, ?Voucher $voucher = null): array
    {
        $request->merge(['code' => Voucher::normalize((string) $request->input('code'))]);

        $data = $request->validate([
            'code'         => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('vouchers', 'code')->ignore($voucher?->id)],
            'type'         => 'required|in:percent,fixed',
            'value'        => ['required', 'integer', 'min:1', $request->input('type') === 'percent' ? 'max:100' : 'max:100000000'],
            'max_discount' => 'nullable|integer|min:1',
            'min_purchase' => 'nullable|integer|min:0',
            'quota'        => 'nullable|integer|min:1',
            'starts_at'    => 'nullable|date',
            'expires_at'   => 'nullable|date|after:starts_at',
        ]);

        // Input datetime-local dianggap WIB, DB menyimpan zona waktu aplikasi (UTC)
        foreach (['starts_at', 'expires_at'] as $f) {
            $data[$f] = ! empty($data[$f])
                ? Carbon::parse($data[$f], \App\Models\Pesanan::EVENT_TZ)->setTimezone(config('app.timezone'))
                : null;
        }

        $data['min_purchase'] = $data['min_purchase'] ?? 0;
        $data['is_active']    = $request->boolean('is_active');

        if ($data['type'] === 'fixed') {
            $data['max_discount'] = null;
        }

        return $data;
    }
}