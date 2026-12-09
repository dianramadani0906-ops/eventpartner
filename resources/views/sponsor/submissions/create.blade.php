@extends('layouts.app', ['smoothScroll' => 'off'])

@section('title', 'Pengajuan Sponsorship - ' . $event->title . ' | EVENTPARTNER')

@section('content')
@php
    $initialStep = 1;
    if ($errors->hasAny(['proposal_file', 'supporting_file'])) {
        $initialStep = 4;
    } elseif ($errors->hasAny(['company_name', 'industry', 'pic_name', 'pic_title', 'pic_email', 'pic_phone', 'proposed_amount', 'cooperation_goals', 'special_requests'])) {
        $initialStep = 3;
    } elseif ($errors->has('package_id')) {
        $initialStep = 2;
    }

    $wizardConfig = [
        'initialStep' => $initialStep,
        'maxStep' => max(1, $initialStep),
        'selectedPackageId' => (string) old('package_id', $selectedPackageId ?: ($event->packages->first()?->id ?? '')),
        'companyName' => (string) old('company_name', $sponsor->sponsorProfile->company_name ?? $sponsor->name),
        'industry' => (string) old('industry', $sponsor->sponsorProfile->industry ?? ''),
        'picName' => (string) old('pic_name', $sponsor->sponsorProfile->pic_name ?? $sponsor->name),
        'picTitle' => (string) old('pic_title', $sponsor->sponsorProfile->pic_title ?? ''),
        'picEmail' => (string) old('pic_email', $sponsor->email),
        'picPhone' => (string) old('pic_phone', $sponsor->sponsorProfile->phone ?? $sponsor->phone ?? ''),
        'proposedAmount' => (string) old('proposed_amount', ''),
        'goals' => (string) old('cooperation_goals', ''),
        'maxBytes' => ($maxUploadKb ?? 2048) * 1024,
        'maxLabel' => (string) ($maxUploadLabel ?? '2 MB'),
    ];
@endphp
<script>
    window.__submissionWizardConfig = @json($wizardConfig);
</script>
<div class="pt-32 pb-24 px-4 sm:px-6 relative z-10 max-w-4xl mx-auto"
     x-data="submissionWizard(window.__submissionWizardConfig)">

    <!-- Breadcrumb & Header -->
    <div class="mb-10">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-muted font-medium mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-muted shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
            <a href="{{ route('events.index') }}" class="hover:text-primary transition-colors">Event</a>
            <svg class="w-4 h-4 text-muted shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
            <a href="{{ route('events.show', $event->slug) }}" class="hover:text-primary transition-colors truncate max-w-[160px] sm:max-w-none">{{ $event->title }}</a>
            <svg class="w-4 h-4 text-muted shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
            <span class="text-primary font-bold">Pengajuan Sponsorship</span>
        </nav>
        <h1 class="font-heading font-black text-3xl md:text-4xl text-foreground">Pengajuan Sponsorship</h1>
        <p class="text-muted mt-2">Lengkapi form 5 langkah di bawah ini untuk mengajukan penawaran kerja sama.</p>
    </div>

    <!-- Progress Indicator -->
    <div class="mb-12 relative">
        <div class="absolute top-5 left-0 w-full h-1.5 bg-canvas shadow-inner rounded-full"></div>
        <div class="absolute top-5 left-0 h-1.5 bg-gradient-to-r from-primary to-secondary rounded-full transition-all duration-500"
             :style="`width: ${((step - 1) / 4) * 100}%`"></div>

        <div class="relative z-10 flex justify-between">
            @foreach([
                1 => ['icon' => 'solar:calendar-bold-duotone', 'label' => 'Event Info'],
                2 => ['icon' => 'solar:box-bold-duotone', 'label' => 'Paket'],
                3 => ['icon' => 'solar:buildings-bold-duotone', 'label' => 'Sponsor'],
                4 => ['icon' => 'solar:document-add-bold-duotone', 'label' => 'Dokumen'],
                5 => ['icon' => 'solar:eye-bold-duotone', 'label' => 'Review'],
            ] as $num => $meta)
                <button type="button" @click="goTo({{ $num }})" class="flex flex-col items-center gap-2 focus:outline-none">
                    <div :class="step >= {{ $num }} ? 'bg-primary text-white shadow-lg' : 'clay-surface text-muted'"
                         class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm transition-all duration-300">
                        <iconify-icon icon="{{ $meta['icon'] }}" class="text-xl"></iconify-icon>
                    </div>
                    <span :class="step >= {{ $num }} ? 'text-primary' : 'text-muted'"
                          class="text-[10px] sm:text-xs font-bold hidden sm:block">{{ $meta['label'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Main Form Container -->
    <form method="POST" action="{{ route('sponsor.submissions.store', $event->slug) }}" enctype="multipart/form-data" novalidate
          @submit="submitting = true"
          class="clay-surface rounded-[32px] p-6 sm:p-10">
        @csrf

        <div x-show="stepError" x-cloak class="mb-6 rounded-2xl bg-secondary/10 border border-secondary/30 p-4 text-sm font-bold text-secondary flex items-center gap-3">
            <iconify-icon icon="solar:danger-circle-bold-duotone" class="text-xl shrink-0"></iconify-icon>
            <span x-text="stepError"></span>
        </div>

        <!-- STEP 1: EVENT INFO -->
        <div x-show="step === 1" x-transition>
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                    <span class="font-heading font-black text-xl">1</span>
                </div>
                <h2 class="font-heading font-bold text-2xl">Informasi Event</h2>
            </div>

            <div class="flex flex-col md:flex-row gap-8 bg-canvas shadow-inner rounded-[24px] p-4 sm:p-6 mb-8">
                <div class="w-full md:w-1/3 aspect-[4/3] rounded-[16px] overflow-hidden relative">
                    <img src="{{ $event->poster_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-3 py-1 bg-white/90 backdrop-blur-sm rounded-lg text-xs font-bold text-primary shadow-sm">{{ $event->category->name }}</span>
                </div>
                <div class="w-full md:w-2/3 flex flex-col justify-center">
                    <h3 class="font-heading font-bold text-2xl mb-2">{{ $event->title }}</h3>
                    <p class="text-sm text-muted mb-4">{{ $event->short_description }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center gap-2 font-semibold text-foreground">
                            <iconify-icon icon="solar:calendar-bold-duotone" class="text-primary text-lg"></iconify-icon>
                            {{ $event->formatted_date_range }}
                        </div>
                        <div class="flex items-center gap-2 font-semibold text-foreground">
                            <iconify-icon icon="solar:map-point-bold-duotone" class="text-secondary text-lg"></iconify-icon>
                            {{ $event->location }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="button" @click="next()" class="clay-btn-primary px-8 py-3.5 text-sm font-bold flex items-center gap-2">
                    Lanjut Pilih Paket
                    <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                </button>
            </div>
        </div>

        <!-- STEP 2: PACKAGE SELECTION -->
        <div x-show="step === 2" x-cloak x-transition>
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary">
                    <span class="font-heading font-black text-xl">2</span>
                </div>
                <h2 class="font-heading font-bold text-2xl">Pilih Paket Sponsorship</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                @foreach($event->packages as $pkg)
                    <label @click="selectedPackageId = '{{ $pkg->id }}'"
                           :class="selectedPackageId == '{{ $pkg->id }}' ? 'border-primary clay-surface-pressed' : 'border-transparent clay-surface'"
                           class="rounded-[24px] p-6 border-2 cursor-pointer transition-all flex flex-col justify-between {{ $pkg->remaining_slots <= 0 ? 'opacity-50 pointer-events-none' : '' }}">
                        <input type="radio" name="package_id" value="{{ $pkg->id }}" x-model="selectedPackageId" class="sr-only" {{ $pkg->remaining_slots <= 0 ? 'disabled' : '' }}>
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-heading font-black text-xl text-foreground">{{ $pkg->name }}</span>
                                @if($pkg->badge_label)
                                    <span class="px-2.5 py-1 rounded-lg bg-primary/10 text-primary text-xs font-bold">{{ $pkg->badge_label }}</span>
                                @endif
                            </div>
                            <p class="text-2xl font-black text-primary mb-3">{{ $pkg->formatted_amount }}</p>
                            <p class="text-xs text-muted mb-4">{{ $pkg->description }}</p>
                            <ul class="space-y-1.5 text-xs text-foreground">
                                @foreach(array_slice($pkg->benefits ?? [], 0, 3) as $benefit)
                                    <li class="flex items-start gap-2">
                                        <iconify-icon icon="solar:check-circle-bold" class="text-success shrink-0 mt-0.5"></iconify-icon>
                                        <span>{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <p class="mt-4 pt-3 border-t border-muted/15 text-xs font-bold text-muted">Sisa Kuota: {{ $pkg->remaining_slots }} / {{ $pkg->quota }}</p>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-between gap-4">
                <button type="button" @click="prev()" class="clay-btn-outline px-6 py-3 text-sm font-bold">Kembali</button>
                <button type="button" @click="next()" class="clay-btn-primary px-8 py-3 text-sm font-bold flex items-center gap-2">
                    Lanjut Data Sponsor
                    <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                </button>
            </div>
        </div>

        <!-- STEP 3: SPONSOR DETAILS -->
        <div x-show="step === 3" x-cloak x-transition>
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                    <span class="font-heading font-black text-xl">3</span>
                </div>
                <h2 class="font-heading font-bold text-2xl">Informasi Sponsor & Kebutuhan</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Nama Perusahaan / Brand *</label>
                    <input type="text" name="company_name" x-model="companyName" required class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Bidang Industri</label>
                    <input type="text" name="industry" x-model="industry" placeholder="Contoh: Teknologi, FMCG, Fintech" class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Nama PIC *</label>
                    <input type="text" name="pic_name" x-model="picName" required class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Jabatan PIC</label>
                    <input type="text" name="pic_title" x-model="picTitle" placeholder="Marketing Director" class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Email PIC *</label>
                    <input type="email" name="pic_email" x-model="picEmail" required class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">No. Telepon / WA *</label>
                    <input type="text" name="pic_phone" x-model="picPhone" required class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
            </div>

            <div class="space-y-5 mb-8">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Penawaran Nilai Kontribusi (Opsional, Rp)</label>
                    <input type="number" name="proposed_amount" x-model="proposedAmount" placeholder="Kosongkan jika sesuai harga paket" class="w-full clay-input px-4 py-3 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Tujuan & Harapan Kerja Sama *</label>
                    <textarea name="cooperation_goals" x-model="goals" rows="3" required placeholder="Jelaskan tujuan brand Anda berpartisipasi sebagai sponsor pada event ini..." class="w-full clay-input px-4 py-3 text-sm font-medium"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted mb-2">Permintaan Khusus / Catatan (Opsional)</label>
                    <textarea name="special_requests" rows="2" placeholder="Contoh: Eksklusivitas kategori industri, kebutuhan booth khusus..." class="w-full clay-input px-4 py-3 text-sm font-medium">{{ old('special_requests') }}</textarea>
                </div>
            </div>

            <div class="flex justify-between gap-4">
                <button type="button" @click="prev()" class="clay-btn-outline px-6 py-3 text-sm font-bold">Kembali</button>
                <button type="button" @click="next()" class="clay-btn-primary px-8 py-3 text-sm font-bold flex items-center gap-2">
                    Lanjut Upload Dokumen
                    <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                </button>
            </div>
        </div>

        <!-- STEP 4: DOCUMENT UPLOAD -->
        <div x-show="step === 4" x-cloak x-transition>
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-xl bg-warning/15 flex items-center justify-center text-warning">
                    <span class="font-heading font-black text-xl">4</span>
                </div>
                <h2 class="font-heading font-bold text-2xl">Unggah Proposal & Dokumen</h2>
            </div>

            <div class="space-y-6 mb-8">
                <div class="clay-surface rounded-[24px] p-6 border-2 border-dashed border-primary/30">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label class="block text-sm font-bold text-foreground">Proposal Sponsorship *</label>
                        <span class="px-2.5 py-1 rounded-lg bg-primary/10 text-primary text-xs font-bold">Maks. {{ $maxUploadLabel ?? '2 MB' }}</span>
                    </div>
                    <p class="text-xs text-muted mb-3">Format didukung: PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, TXT, CSV, RTF, ODT/ODS/ODP, JPG/PNG/WEBP, ZIP.</p>
                    <input type="file" name="proposal_file" x-ref="proposalInput" required accept="{{ $acceptAttr ?? '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.rtf,.odt,.ods,.odp,.jpg,.jpeg,.png,.webp,.zip' }}"
                           @change="handleFile($event, 'proposal')"
                           class="w-full text-sm text-muted file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-primary/15 file:text-primary hover:file:bg-primary hover:file:text-white cursor-pointer">
                    <div x-show="proposalName" x-cloak class="mt-3 flex items-center justify-between gap-3 bg-canvas rounded-xl px-4 py-2.5">
                        <p class="text-xs font-bold text-success truncate" x-text="proposalName + ' (' + proposalSize + ')'"></p>
                        <button type="button" @click="clearFile('proposal')" class="text-xs font-bold text-secondary hover:underline shrink-0">Ganti / Hapus</button>
                    </div>
                    @error('proposal_file')
                        <p class="mt-2 text-xs font-bold text-secondary">{{ $message }}</p>
                    @enderror
                </div>

                <div class="clay-surface rounded-[24px] p-6 border-2 border-dashed border-muted/25">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label class="block text-sm font-bold text-foreground">Dokumen Pendukung / Company Profile (Opsional)</label>
                        <span class="px-2.5 py-1 rounded-lg bg-canvas text-muted text-xs font-bold">Maks. {{ $maxUploadLabel ?? '2 MB' }}</span>
                    </div>
                    <p class="text-xs text-muted mb-3">Format didukung: PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, TXT, CSV, RTF, ODT/ODS/ODP, JPG/PNG/WEBP, ZIP.</p>
                    <input type="file" name="supporting_file" x-ref="supportingInput" accept="{{ $acceptAttr ?? '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.rtf,.odt,.ods,.odp,.jpg,.jpeg,.png,.webp,.zip' }}"
                           @change="handleFile($event, 'supporting')"
                           class="w-full text-sm text-muted file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-canvas file:text-foreground cursor-pointer">
                    <div x-show="supportingName" x-cloak class="mt-3 flex items-center justify-between gap-3 bg-canvas rounded-xl px-4 py-2.5">
                        <p class="text-xs font-bold text-success truncate" x-text="supportingName + ' (' + supportingSize + ')'"></p>
                        <button type="button" @click="clearFile('supporting')" class="text-xs font-bold text-secondary hover:underline shrink-0">Ganti / Hapus</button>
                    </div>
                    @error('supporting_file')
                        <p class="mt-2 text-xs font-bold text-secondary">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-between gap-4">
                <button type="button" @click="prev()" class="clay-btn-outline px-6 py-3 text-sm font-bold">Kembali</button>
                <button type="button" @click="next()" class="clay-btn-primary px-8 py-3 text-sm font-bold flex items-center gap-2">
                    Review Pengajuan
                    <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                </button>
            </div>
        </div>

        <!-- STEP 5: REVIEW & SUBMIT -->
        <div x-show="step === 5" x-cloak x-transition>
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-xl bg-success/15 flex items-center justify-center text-success">
                    <span class="font-heading font-black text-xl">5</span>
                </div>
                <h2 class="font-heading font-bold text-2xl">Review & Kirim Pengajuan</h2>
            </div>

            <div class="bg-canvas rounded-[24px] p-6 space-y-4 mb-8 text-sm">
                <div class="flex justify-between border-b border-muted/15 pb-3">
                    <span class="text-muted">Event Tujuan</span>
                    <span class="font-bold text-foreground">{{ $event->title }}</span>
                </div>
                <div class="flex justify-between border-b border-muted/15 pb-3">
                    <span class="text-muted">Perusahaan Sponsor</span>
                    <span class="font-bold text-foreground" x-text="companyName"></span>
                </div>
                <div class="flex justify-between border-b border-muted/15 pb-3">
                    <span class="text-muted">PIC Kontak</span>
                    <span class="font-bold text-foreground" x-text="picName + ' (' + picEmail + ')'"></span>
                </div>
                <div class="flex justify-between border-b border-muted/15 pb-3">
                    <span class="text-muted">File Proposal</span>
                    <span class="font-bold text-primary" x-text="proposalName || 'Belum dipilih'"></span>
                </div>
                <div>
                    <span class="text-muted block mb-1">Tujuan Kerja Sama</span>
                    <p class="font-medium text-foreground" x-text="goals || '-'"></p>
                </div>
            </div>

            <div class="flex justify-between gap-4">
                <button type="button" @click="prev()" class="clay-btn-outline px-6 py-3 text-sm font-bold">Kembali</button>
                <button type="submit" :disabled="submitting" class="clay-btn-primary px-10 py-4 text-base font-bold flex items-center gap-2">
                    <iconify-icon icon="solar:plain-bold-duotone" class="text-xl"></iconify-icon>
                    <span x-text="submitting ? 'Mengirim Pengajuan...' : 'Kirim Pengajuan Sekarang'"></span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
