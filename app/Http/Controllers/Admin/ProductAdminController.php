<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\SampleTemplateRenderer;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->withCount('pesanans')
            ->when($request->q, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', ['title' => 'Produk', 'products' => $products]);
    }

    public function create()
    {
        return view('admin.products.form', ['title' => 'Produk', 'product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(null));

        $data['tamplate']   = $this->resolveTemplate($request);
        $data['diskon']     = $data['diskon'] ?? 0;
        $data['gambar']     = basename($request->file('gambar')->store('product-photo', 'public'));
        $data['background'] = $request->hasFile('background')
            ? basename($request->file('background')->store('background', 'public'))
            : '';
        $data['musik'] = $request->hasFile('musik')
            ? basename($request->file('musik')->store('musik', 'public'))
            : null;

        Product::create(collect($data)->except(['tamplate_file', 'hapus_musik'])->all());

        return redirect()->route('admin.products.index')->with('success', 'Produk dibuat.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['title' => 'Produk', 'product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules($product));

        $data['diskon'] = $data['diskon'] ?? 0;

        if ($tpl = $this->resolveTemplate($request)) {
            $data['tamplate'] = $tpl;
        } else {
            unset($data['tamplate']);
        }

        if ($request->hasFile('gambar')) {
            $this->deleteFile('product-photo', $product->gambar);
            $data['gambar'] = basename($request->file('gambar')->store('product-photo', 'public'));
        }

        if ($request->hasFile('background')) {
            $this->deleteFile('background', $product->background);
            $data['background'] = basename($request->file('background')->store('background', 'public'));
        }

        if ($request->hasFile('musik')) {
            $this->deleteFile('musik', $product->musik);
            $data['musik'] = basename($request->file('musik')->store('musik', 'public'));
        } elseif ($request->boolean('hapus_musik')) {
            $this->deleteFile('musik', $product->musik);
            $data['musik'] = null;
        }

        $product->update(collect($data)->except(['tamplate_file', 'hapus_musik'])->all());

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        // pesanans.product_id = cascadeOnDelete: menghapus produk akan menghapus semua pesanan (termasuk yang sudah dibayar)
        if ($product->pesanans()->exists()) {
            return back()->with('error', 'Produk sudah punya pesanan dan tidak bisa dihapus.');
        }

        $this->deleteFile('product-photo', $product->gambar);
        $this->deleteFile('background', $product->background);
        $this->deleteFile('musik', $product->musik);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    protected function rules(?Product $product): array
    {
        return [
            'name'          => 'required|string|max:255',
            'jenis'         => 'required|string|max:100',
            'description'   => 'required|string|max:5000',
            'price'         => 'required|integer|min:1000|max:100000000',
            'diskon'        =>  [
                'nullable',
                'integer',
                'min:0',
                function ($attr, $value, $fail) {
                    if ((int) request('price') - (int) $value < \App\Models\Product::MIN_PAYABLE) {
                        $fail('Harga setelah diskon minimal Rp 1.000.');
                    }
                },
            ],
            'tamplate'      => ($product ? 'nullable' : 'required_without:tamplate_file') . '|string',
            'tamplate_file' => 'nullable|file|extensions:html,htm,txt|max:2048',
            'gambar'        => ($product ? 'nullable' : 'required') . '|image|max:4096',
            'background' => 'nullable|file|mimetypes:video/mp4,video/webm,image/jpeg,image/png,image/webp|max:15360',
            'musik'         => 'nullable|file|extensions:mp3,wav,ogg,m4a|max:15360',
            'hapus_musik'   => 'nullable|boolean',
        ];
    }

    /** Isi template: file .html yang diunggah mengalahkan textarea. */
    protected function resolveTemplate(Request $request): ?string
    {
        if ($request->hasFile('tamplate_file')) {
            return file_get_contents($request->file('tamplate_file')->getRealPath());
        }

        return $request->input('tamplate');
    }

    protected function deleteFile(string $dir, ?string $name): void
    {
        if ($name) {
            Storage::disk('public')->delete($dir . '/' . $name);
        }
    }

    public function preview(Product $product)
    {
        return view('admin.products.preview', ['title' => 'Preview Produk', 'product' => $product]);
    }

    /** HTML mentah template dengan data contoh (dipakai iframe). */
    // public function render(Product $product)
    // {
    //     return response($this->renderSample($product->tamplate, $product))
    //         ->header('Content-Type', 'text/html; charset=UTF-8');
    // }
    public function render(Product $product, SampleTemplateRenderer $renderer)
    {
        return response($renderer->render($product))
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    protected function renderSample(string $html, Product $product): string
    {
        preg_match_all('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', $html, $m);

        $tz    = \App\Models\Pesanan::EVENT_TZ;
        $event = now($tz)->addMonths(2)->setTime(10, 0);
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

        $jsEscape = fn(string $v) => strtr($v, [
            '\\' => '\\\\',
            '"' => '\\"',
            "'" => '\\u0027',
            '<' => '\\u003C',
            '>' => '\\u003E',
            '&' => '\\u0026',
            "\r" => '',
            "\n" => '\\n',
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
            fn($mm) => $values[$mm[1]] ?? '',
            $html
        );
    }
}
