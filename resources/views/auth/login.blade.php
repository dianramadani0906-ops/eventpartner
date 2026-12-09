@extends('layouts.app', ['hideFooter' => true, 'smoothScroll' => 'off'])

@section('title', 'Masuk - EVENTPARTNER')

@section('content')
<section class="min-h-screen pt-28 pb-16 px-4 sm:px-6 flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="clay-surface rounded-[32px] p-8 sm:p-10">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <iconify-icon icon="solar:login-3-bold-duotone" class="text-white text-3xl"></iconify-icon>
                </div>
                <h1 class="font-heading font-black text-3xl text-foreground mb-2">Selamat Datang Kembali</h1>
                <p class="text-sm text-muted font-medium">Masuk ke akun EVENTPARTNER Anda untuk melanjutkan kolaborasi.</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@perusahaan.id"
                           class="w-full clay-input px-4 py-3.5 text-sm font-medium">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full clay-input px-4 py-3.5 text-sm font-medium">
                </div>

                <div class="flex items-center justify-between text-xs font-semibold">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-muted">
                        <input type="checkbox" name="remember" class="w-4 h-4 accent-primary rounded">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="w-full clay-btn-primary py-4 text-base font-bold flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:login-2-bold-duotone" class="text-xl"></iconify-icon>
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-muted/15 text-center">
                <p class="text-sm text-muted font-medium">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-primary hover:underline">Daftar Gratis</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
