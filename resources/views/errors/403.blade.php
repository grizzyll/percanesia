@extends('main')

@section('title', 'Akses Ditolak - Percanesia')

@section('content')
<div class="bg-[#FAF7F2] min-h-[70vh] flex items-center justify-center px-4 py-16">
    <div class="max-w-md w-full text-center space-y-5">
        <img src="{{ asset('images/logo-percanesia.png') }}" alt="Percanesia" width="1200" height="489" class="h-14 w-auto mx-auto">
        <p class="text-xs font-semibold tracking-widest uppercase text-[#C07A65]">Error 403</p>
        <h1 class="text-3xl sm:text-4xl font-serif text-[#2C3A3F] font-normal">Halaman ini khusus admin</h1>
        <p class="text-sm text-stone-600 font-light leading-relaxed">
            Akunmu tidak punya akses ke panel admin. Kalau kamu pengunjung toko, silakan lanjut berbelanja.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
            <a href="{{ url('/') }}" class="px-7 py-3 rounded-full bg-[#C07A65] text-white text-sm font-medium hover:bg-[#a96653] transition">Kembali ke Beranda</a>
            <a href="{{ url('/katalog') }}" class="px-7 py-3 rounded-full border border-[#EBE5DC] bg-white text-[#2C3A3F] text-sm font-medium hover:bg-[#FAF7F2] transition">Lihat Katalog</a>
        </div>
    </div>
</div>
@endsection
