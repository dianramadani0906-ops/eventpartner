@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 clay-surface rounded-[24px] p-4 border-l-4 border-success flex items-center justify-between gap-4 max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-success/15 text-success flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:check-circle-bold-duotone" class="text-2xl"></iconify-icon>
            </div>
            <p class="text-sm font-bold text-foreground">{{ session('success') }}</p>
        </div>
        <button @click="show = false" class="text-muted hover:text-foreground">
            <iconify-icon icon="heroicons:x-mark-20-solid" class="text-xl"></iconify-icon>
        </button>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 clay-surface rounded-[24px] p-4 border-l-4 border-secondary flex items-center justify-between gap-4 max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-secondary/15 text-secondary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:danger-circle-bold-duotone" class="text-2xl"></iconify-icon>
            </div>
            <p class="text-sm font-bold text-foreground">{{ session('error') }}</p>
        </div>
        <button @click="show = false" class="text-muted hover:text-foreground">
            <iconify-icon icon="heroicons:x-mark-20-solid" class="text-xl"></iconify-icon>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 clay-surface rounded-[24px] p-4 border-l-4 border-secondary max-w-7xl mx-auto">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-secondary/15 text-secondary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:shield-warning-bold-duotone" class="text-2xl"></iconify-icon>
            </div>
            <div>
                <p class="text-sm font-bold text-foreground mb-1">Terdapat kesalahan pada input:</p>
                <ul class="list-disc pl-5 text-xs text-secondary space-y-0.5 font-medium">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
