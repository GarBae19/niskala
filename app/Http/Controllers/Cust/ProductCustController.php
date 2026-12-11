<?php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Pesanan;
use App\Models\Wishlist;
use App\Services\SampleTemplateRenderer;



class ProductCustController extends Controller
{
    function index(Request $request)
    {
        $title  = 'Product';
        $search = $request->input('search');
        $jenis  = $request->input('jenis');

        // Daftar kategori unik dari kolom `jenis`
        $jenisList = Product::whereNotNull('jenis')
            ->where('jenis', '!=', '')
            ->distinct()
            ->orderBy('jenis')
            ->pluck('jenis');

        $products = Product::query()
            ->when($search, function ($q) use ($search) {
                // dibungkus group supaya orWhere tidak bocor ke filter jenis
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('price', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($jenis, fn($q) => $q->where('jenis', $jenis))
            ->get();

        // Ambil pesanan terbaru milik user untuk tiap produk yang tampil
        $pesanans = Pesanan::where('user_id', auth()->id())
            ->whereIn('product_id', $products->pluck('id'))
            ->latest()
            ->get()
            ->groupBy('product_id')
            ->map(fn($group) => $group->first());

        $blockingPesanans = Pesanan::where('user_id', auth()->id())
            ->whereIn('product_id', $products->pluck('id'))
            ->whereIn('status', ['pending', 'challenge', 'paid'])
            ->get()
            ->filter(fn($o) => $o->blocksRepurchase())
            ->groupBy('product_id')
            ->map(fn($group) => $group->first());

        $unpaidPesanans = Pesanan::with('product')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['draft', 'pending', 'challenge'])
            ->latest()
            ->get();

        $wishlistIds = Wishlist::where('user_id', auth()->id())->pluck('product_id')->all();

        return view('cust.product', compact(
            'title',
            'products',
            'pesanans',
            'jenisList',
            'jenis',
            'blockingPesanans',
            'unpaidPesanans',
            'wishlistIds'
        ));
    }

    function show($id)
    {
        $id = $this->decryptId($id);
        $title = 'Detail Product';
        $product = Product::findOrFail($id);

        $pesanan = Pesanan::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->latest()
            ->first();

        $blocking = Pesanan::blockingFor(auth()->id(), $product->id);

        $isWishlisted = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->exists();


        return view('cust.product-detail', compact('title', 'product', 'pesanan', 'blocking', 'isWishlisted'));
    }

    public function demo($id, SampleTemplateRenderer $renderer)
    {
        $product = Product::findOrFail($this->decryptId($id));

        return response($renderer->render($product))
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    // public function render($id)
    // {
    //     $id = $this->decryptId($id);
    //     $product = Product::findOrFail($id);

    //     return response($product->tamplate)
    //         ->header('Content-Type', 'text/html; charset=UTF-8');
    // }
}
