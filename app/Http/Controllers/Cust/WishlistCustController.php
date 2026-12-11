<?php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;

class WishlistCustController extends Controller
{
    public function index()
    {
        $title = 'Wishlist';

        $wishlists = Wishlist::with('product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('cust.wishlist', compact('title', 'wishlists'));
    }

    /** Tambah jika belum ada, hapus jika sudah ada. */
    public function toggle($id)
    {
        $product = Product::findOrFail($this->decryptId($id));

        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $message = $product->name . ' dihapus dari wishlist.';
        } else {
            Wishlist::firstOrCreate([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
            ]);
            $message = $product->name . ' ditambahkan ke wishlist.';
        }

        return back()->with('success', $message);
    }
}