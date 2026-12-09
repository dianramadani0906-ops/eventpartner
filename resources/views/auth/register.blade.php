@extends('layouts.app', ['hideFooter' => true, 'smoothScroll' => 'off'])

@section('title', 'Daftar Akun - EVENTPARTNER')

@section('content')
<section class="min-h-screen pt-28 pb-16 px-4 sm:px-6 flex items-center justify-center">
    <div class="w-full max-w-xl">
        <div class="clay-surface rounded-[32px] p-8 sm:p-10" x-data="{ role: '{{ old('role', 'sponsor') }}' }">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <iconify-icon icon="solar:user-plus-bold-duotone" class="text-white text-3xl"></iconify-icon>
                </div>
                <h1 class="font-heading font-black text-3xl text-foreground mb-2">Buat Akun EVENTPARTNER</h1>
                <p class="text-sm text-muted font-medium">Pilih peran Anda dan mulai bangun kerja sama event yang berdampak.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <!-- Role Selector -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Daftar Sebagai</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label @click="role = 'sponsor'"
                               :class="role === 'sponsor' ? 'border-primary clay-surface-pressed' : 'border-transparent clay-surface'"
                               class="rounded-[20px] p-4 border-2 cursor-pointer transition-all flex items-center gap-3">
                            <input type="radio" name="role" value="sponsor" x-model="role" class="sr-only">
                            <div class="w-10 h-10 rounded-xl bg-secondary/15 text-secondary flex items-center justify-center shrink-0">
                                <iconify-icon icon="solar:hand-money-bold-duotone" class="text-2xl"></iconify-icon>
                            </div>
                            <div>
                                <p class="font-heading font-bold text-sm text-foreground">Sponsor / Mitra</p>
                                <p class="text-[11px] text-muted">Ajukan proposal & sponsori event</p>
                            </div>
                        </label>

                        <label @click="role = 'organizer'"
                               :class="role === 'organizer' ? 'border-primary clay-surface-pressed' : 'border-transparent clay-surface'"
                               class="rounded-[20px] p-4 border-2 cursor-pointer transition-all flex items-center gap-3">
                            <input type="radio" name="role" value="organizer" x-model="role" class="sr-only">
                            <div class="w-10 h-10 rounded-xl bg-primary/15 text-primary flex items-center justify-center shrink-0">
                                <iconify-icon icon="solar:clapperboard-edit-bold-duotone" class="text-2xl"></iconify-icon>
                            </div>
                            <div>
                                <p class="font-heading font-bold text-sm text-foreground">Event Organizer</p>
                                <p class="text-[11px] text-muted">Publikasi event & paket sponsor</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Nama Lengkap PIC</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                               placeholder="Anita Wijaya"
                               class="w-full clay-input px-4 py-3 text-sm font-medium">
                    </div>

                    <div>
                        <label for="organization_name" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2"
                               x-text="role === 'organizer' ? 'Nama Organisasi / EO' : 'Nama Perusahaan'"></label>
                        <input id="organization_name" type="text" name="organization_name" value="{{ old('organization_name') }}" required
                               placeholder="PT GoTech Solutions"
                               class="w-full clay-input px-4 py-3 text-sm font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               placeholder="nama@perusahaan.id"
                               class="w-full clay-input px-4 py-3 text-sm font-medium">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">No. Telepon / WA</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                               placeholder="+62 812 3456 7890"
                               class="w-full clay-input px-4 py-3 text-sm font-medium">
                    </div>
                </div>

                <div>
                    <label for="city" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Kota</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}"
                           placeholder="Jakarta"
                           class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Kata Sandi</label>
                        <input id="password" type="password" name="password" required
                               placeholder="Min. 8 karakter"
                               class="w-full clay-input px-4 py-3 text-sm font-medium">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               placeholder="Ulangi kata sandi"
                               class="w-full clay-input px-4 py-3 text-sm font-medium">
                    </div>
                </div>

                <button type="submit" class="w-full clay-btn-primary py-4 text-base font-bold flex items-center justify-center gap-2 mt-2">
                    <iconify-icon icon="solar:check-circle-bold-duotone" class="text-xl"></iconify-icon>
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-muted/15 text-center">
                <p class="text-sm text-muted font-medium">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-bold text-primary hover:underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
