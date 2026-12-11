<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\Product;

class SampleTemplateRenderer
{
    public function render(Product $product): string
    {
        $html = (string) $product->tamplate;

        preg_match_all('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', $html, $m);

        $tz     = Pesanan::EVENT_TZ;
        $event  = now($tz)->addMonths(2)->setTime(10, 0);
        $days   = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $photo = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="800">'
            . '<rect width="100%" height="100%" fill="#d9dee3"/>'
            . '<text x="50%" y="50%" fill="#6b7280" font-size="32" font-family="sans-serif" text-anchor="middle">FOTO CONTOH</text></svg>'
        );

        $ceritaJson = json_encode([
            ['tahun' => '2019', 'judul' => 'Pertama Bertemu', 'deskripsi' => 'Kami dipertemukan di sebuah acara kampus.'],
            ['tahun' => '2022', 'judul' => 'Lamaran', 'deskripsi' => 'Dengan restu keluarga, kami melangkah lebih serius.'],
        ], JSON_UNESCAPED_UNICODE);

        $jsEscape = fn (string $v) => strtr($v, [
            '\\' => '\\\\', '"' => '\\"', "'" => '\\u0027',
            '<' => '\\u003C', '>' => '\\u003E', '&' => '\\u0026',
            "\r" => '', "\n" => '\\n',
        ]);

        $values = [];
        foreach (array_unique($m[1]) as $key) {
            $values[$key] = match (true) {
                $key === 'base_url'             => asset('storage/background'),
                $key === 'musik_url'            => $product->musik ? asset('storage/musik/' . $product->musik) : '',
                $key === 'background_url'       => $product->background ? asset('storage/background/' . $product->background) : '',
                $key === 'wishes_url'           => 'data:application/json,%5B%5D',
                $key === 'tamu_undangan'        => e('Nama Tamu Undangan'),
                $key === 'tanggal_akad_display' => $event->day . ' ' . $months[$event->month - 1] . ' ' . $event->year,
                $key === 'hari_akad'            => $days[$event->dayOfWeek],
                $key === 'cerita_items_json'    => $jsEscape($ceritaJson),
                str_ends_with($key, '_iso')     => $event->format('Y-m-d\TH:i:sP'),
                str_starts_with($key, 'foto_')  => $photo,
                str_contains($key, 'tautan_peta') || str_contains($key, 'url') => 'https://maps.google.com',
                str_starts_with($key, 'waktu_') => '10:00',
                $key === 'nama_pria'            => 'Rizky',
                $key === 'nama_wanita'          => 'Aisyah',
                str_starts_with($key, 'inisial_pria')   => 'R',
                str_starts_with($key, 'inisial_wanita') => 'A',
                default                         => e(ucwords(str_replace('_', ' ', $key))),
            };
        }

        return preg_replace_callback(
            '/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/',
            fn ($mm) => $values[$mm[1]] ?? '',
            $html
        );
    }
}