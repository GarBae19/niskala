<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Dekripsi ID wajib. Gagal/terpotong/null => 404 (bukan 500). */
    protected function decryptId(?string $value): int
    {
        $id = $this->decryptOptionalId($value);

        abort_if($id === null, 404);

        return $id;
    }

    /** Dekripsi ID opsional (mis. {pesananId?}). Kosong => null, rusak => 404. */
    protected function decryptOptionalId(?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            $decrypted = decrypt($value);
        } catch (\Throwable $e) {
            abort(404);
        }

        return is_numeric($decrypted) ? (int) $decrypted : null;
    }
}