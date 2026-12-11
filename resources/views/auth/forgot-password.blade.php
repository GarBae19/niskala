@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-2 text-center text-gray-800">Lupa Password</h1>
    <p class="text-sm text-gray-600 text-center mb-6">
        Masukkan email akunmu. Kami akan mengirim tautan untuk membuat password baru.
    </p>

    @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-sm">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        <button type="submit"
            class="w-full bg-emerald-600 text-white py-2 rounded-md hover:bg-emerald-700 transition font-medium">
            Kirim Tautan Reset
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        <a href="{{ route('login') }}" class="text-emerald-600 hover:underline font-medium">Kembali ke halaman masuk</a>
    </p>
</div>
@endsection