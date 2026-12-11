@extends('layouts.admin.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
        <h4 class="mb-0">Produk</h4>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama">
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i>
                Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th></th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Pesanan</th>
                        <th></th>
                    </tr>
                </thead>
                @forelse ($products as $p)
                    <tr>
                        <td><img src="{{ asset('storage/product-photo/' . $p->gambar) }}"
                                style="height:46px;width:46px;object-fit:cover" class="rounded"></td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->jenis }}</td>
                        {{-- <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td> --}}
                        <td>
                            @if ($p->diskon > 0)
                                <s class="text-muted small">Rp {{ number_format($p->price, 0, ',', '.') }}</s><br>
                            @endif
                            Rp {{ number_format($p->final_price, 0, ',', '.') }}
                        </td>
                        <td>{{ $p->pesanans_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.preview', $p) }}" class="btn btn-sm btn-outline-secondary"
                                title="Preview"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i
                                    class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline"
                                onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
