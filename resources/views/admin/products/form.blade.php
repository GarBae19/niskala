@extends('layouts.admin.admin')

@section('content')
    @php $isEdit = $product->exists; @endphp
    <h4 class="mb-3">
        {{ $isEdit ? 'Edit' : 'Tambah' }} Produk</h4>

    <form method="POST" enctype="multipart/form-data"
        action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3"><label class="form-label">Nama</label>
                            <input name="name" class="form-control" required value="{{ old('name', $product->name) }}">
                        </div>
                        <div class="mb-3"><label class="form-label">Jenis / kategori</label>
                            <input name="jenis" class="form-control" required value="{{ old('jenis', $product->jenis) }}">
                        </div>
                        <div class="mb-3"><label class="form-label">Deskripsi</label>
                            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col"><label class="form-label">Harga (Rp)</label>
                                <input type="number" name="price" min="1000" class="form-control" required
                                    value="{{ old('price', $product->price) }}">
                            </div>
                            <div class="col"><label class="form-label">Diskon (Rp)</label>
                                <input type="number" name="diskon" min="0" class="form-control"
                                    value="{{ old('diskon', $product->diskon ?? 0) }}">
                            </div>
                        </div>

                        <hr>
                        <div class="mb-3"><label class="form-label">Gambar
                                {{ $isEdit ? '(kosongkan jika tidak diganti)' : '' }}</label>
                            <input type="file" name="gambar" accept="image/*" class="form-control" @required(!$isEdit)>
                            @if ($isEdit && $product->gambar)
                                <img src="{{ asset('storage/product-photo/' . $product->gambar) }}" class="mt-2 rounded"
                                    style="height:70px">
                            @endif
                        </div>
                        <div class="mb-3"><label class="form-label">Background (opsional)</label>
                            <input type="file" name="background" accept="image/*" class="form-control">
                            @if ($isEdit && $product->background)
                                <div class="form-text">Saat ini: {{ $product->background }}</div>
                            @endif
                        </div>
                        <div class="mb-3"><label class="form-label">Musik (mp3/wav/ogg/m4a, opsional)</label>
                            <input type="file" name="musik" accept="audio/*" class="form-control">
                            @if ($isEdit && $product->musik)
                                <audio controls src="{{ asset('storage/musik/' . $product->musik) }}"
                                    class="mt-2 w-100"></audio>
                                <div class="form-check"><input class="form-check-input" type="checkbox" name="hapus_musik"
                                        value="1" id="hm"><label for="hm"
                                        class="form-check-label small">Hapus musik</label></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body">
                        <label class="form-label">Template HTML</label>
                        <div class="form-text mb-2">Placeholder: <code>@{{ nama_pria }}</code>,
                            <code>@{{ foto_xxx }}</code>, <code>@{{ tamu_undangan }}</code>, sistem:
                            <code>musik_url</code>, <code>background_url</code>, <code>base_url</code>,
                            <code>wishes_url</code>.</div>
                        <input type="file" name="tamplate_file" accept=".html,.htm,.txt" class="form-control mb-2">
                        <div class="form-text mb-2">Jika file diunggah, isinya menggantikan textarea di bawah.</div>
                        <textarea name="tamplate" rows="22" class="form-control font-monospace small" @required(!$isEdit)>{{ old('tamplate', $product->tamplate) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            @if ($isEdit)
                <a href="{{ route('admin.products.preview', $product) }}" target="_blank"
                    class="btn btn-outline-primary"><i class="bi bi-eye"></i> Preview</a>
            @endif
        </div>
    </form>
@endsection
