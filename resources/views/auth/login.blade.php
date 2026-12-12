@extends('layouts.app')

@section('title', 'Masuk - Tadah Uwuk')

@section('content')
<section class="bg-[#f4f1e8] px-6 py-16 md:py-24">
    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-md rounded-2xl border border-[#d8d2c4] bg-white p-7 shadow-sm sm:p-8">
            <p class="text-[11px] font-bold uppercase tracking-widest text-[#b18b43]">Akun Pengunjung</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-[#19483d]">Masuk</h1>
            <p class="mt-2 text-sm leading-relaxed text-[#69756d]">
                Masuk untuk melanjutkan pengalaman kunjungan Anda di Tadah Uwuk.
            </p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold">Periksa kembali data Anda.</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                        placeholder="nama@email.com"
                        class="mt-2 w-full rounded-xl border border-[#748077]/40 bg-white px-4 py-3 text-sm text-[#1C3B2B] placeholder-[#748077]/60 shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B] @error('email') border-red-500 @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">Kata sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="mt-2 w-full rounded-xl border border-[#748077]/40 bg-white px-4 py-3 text-sm text-[#1C3B2B] placeholder-[#748077]/60 shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B] @error('password') border-red-500 @enderror"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="mt-2 inline-flex w-full items-center justify-center rounded-xl bg-[#1C3B2B] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#152e22] focus:outline-none focus:ring-2 focus:ring-[#1C3B2B] focus:ring-offset-2"
                >
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#69756d]">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#19483d] underline decoration-[#d9ae55] underline-offset-4 hover:text-[#b18b43]">
                    Daftar sekarang
                </a>
            </p>
        </div>
    </div>
</section>
@endsection
