@extends('layouts.cust.app')

@section('title', 'Profil')

@section('content')
    <section class="page-section active">
        <div class="mb-3">
            <div class="font-display fs-4 fw-semibold">Profil Saya</div>
            <div class="text-muted-soft small">Kelola informasi akun dan keamanan password.</div>
        </div>

        @php
            $profileErr  = $errors->getBag('profile');
            $passwordErr = $errors->getBag('password');
        @endphp

        <div class="row g-3">
            {{-- ===== Ringkasan akun ===== --}}
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="nav-avatar-btn mx-auto mb-3 d-flex align-items-center justify-content-center"
                            style="width:64px;height:64px;font-size:1.2rem;">
                            {{ strtoupper(Str::limit($user->name, 2, '')) }}
                        </div>
                        <div class="fw-semibold font-display">{{ $user->name }}</div>
                        <div class="text-muted-soft small mb-3">{{ $user->email }}</div>

                        <hr>

                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted-soft">Bergabung</span>
                            <span>{{ $user->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted-soft">Total pesanan</span>
                            <span class="font-mono">{{ $totalPesanan }}</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted-soft">Undangan aktif</span>
                            <span class="font-mono">{{ $totalAktif }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                {{-- ===== Informasi akun ===== --}}
                <div class="card mb-3">
                    <div class="card-header bg-white">
                        <span class="fw-semibold font-display">Informasi Akun</span>
                    </div>
                    <div class="card-body">
                        @if (session('success_profile'))
                            <div class="alert alert-success py-2 small">{{ session('success_profile') }}</div>
                        @endif

                        <form method="POST" action="{{ route('ProfilCustUpdate') }}">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Nama</label>
                                <input type="text" name="name"
                                    class="form-control {{ $profileErr->has('name') ? 'is-invalid' : '' }}"
                                    value="{{ old('name', $user->name) }}" required>
                                @if ($profileErr->has('name'))
                                    <div class="invalid-feedback">{{ $profileErr->first('name') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Email</label>
                                <input type="email" name="email" id="emailInput"
                                    class="form-control {{ $profileErr->has('email') ? 'is-invalid' : '' }}"
                                    value="{{ old('email', $user->email) }}" required>
                                @if ($profileErr->has('email'))
                                    <div class="invalid-feedback">{{ $profileErr->first('email') }}</div>
                                @endif
                            </div>

                            <div class="mb-3 {{ old('email', $user->email) !== $user->email ? '' : 'd-none' }}" id="emailConfirmWrap">
                                <label class="form-label small fw-semibold text-muted">Password saat ini (untuk konfirmasi ganti email)</label>
                                <input type="password" name="konfirmasi_password"
                                    class="form-control {{ $profileErr->has('konfirmasi_password') ? 'is-invalid' : '' }}"
                                    autocomplete="current-password">
                                @if ($profileErr->has('konfirmasi_password'))
                                    <div class="invalid-feedback">{{ $profileErr->first('konfirmasi_password') }}</div>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check2-circle"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>

                {{-- ===== Ubah password ===== --}}
                <div class="card">
                    <div class="card-header bg-white">
                        <span class="fw-semibold font-display">Ubah Password</span>
                    </div>
                    <div class="card-body">
                        @if (session('success_password'))
                            <div class="alert alert-success py-2 small">{{ session('success_password') }}</div>
                        @endif

                        <form method="POST" action="{{ route('ProfilCustPassword') }}">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Password Saat Ini</label>
                                <input type="password" name="current_password"
                                    class="form-control {{ $passwordErr->has('current_password') ? 'is-invalid' : '' }}"
                                    autocomplete="current-password" required>
                                @if ($passwordErr->has('current_password'))
                                    <div class="invalid-feedback">{{ $passwordErr->first('current_password') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Password Baru</label>
                                <input type="password" name="password"
                                    class="form-control {{ $passwordErr->has('password') ? 'is-invalid' : '' }}"
                                    autocomplete="new-password" required>
                                @if ($passwordErr->has('password'))
                                    <div class="invalid-feedback">{{ $passwordErr->first('password') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    autocomplete="new-password" required>
                            </div>

                            <div class="form-text mb-3">Perangkat lain yang sedang masuk akan otomatis keluar.</div>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-shield-lock"></i> Ubah Password
                            </button>
                        </form>
                        
                    </div>

                    <div class="card mt-3">
                        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="fw-semibold font-display">Keluar dari Akun</div>
                                <div class="text-muted-soft small">Akhiri sesi di perangkat ini.</div>
                            </div>

                            <form method="POST" action="{{ route('logout') }}"
                                onsubmit="return confirm('Yakin ingin keluar?')">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-box-arrow-right"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Tampilkan kolom konfirmasi password hanya saat email diubah
        (function () {
            const input = document.getElementById('emailInput');
            const wrap = document.getElementById('emailConfirmWrap');
            const original = @json($user->email);
            input.addEventListener('input', () => {
                wrap.classList.toggle('d-none', input.value === original);
            });
        })();
    </script>
@endsection