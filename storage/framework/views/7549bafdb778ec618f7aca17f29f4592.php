<?php $__env->startSection('body'); ?>
<div x-data="{ mobileNav: false }" class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-gradient-to-r from-[#002B6B] to-[#00398A] text-white border-b-2 border-[#C89B3C]/60 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileNav = !mobileNav" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-lg bg-[#0D3B2E] border border-[#C89B3C] flex items-center justify-center font-extrabold text-amber-200 text-sm">TM</span>
                    <span>
                        <span class="block font-extrabold text-sm sm:text-base leading-tight"><?php echo e($labels['brand_name'] ?? 'Terapi Mbahkung'); ?></span>
                        <span class="block text-[11px] text-amber-200">Panel Admin Pusat</span>
                    </span>
                </a>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('home')); ?>" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 border border-white/15">
                    Halaman Aktivasi
                </a>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-white text-[#002B6B] hover:bg-slate-100 cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 grid grid-cols-1 lg:grid-cols-[248px_1fr] gap-6 items-start">
        <aside :class="mobileNav ? 'block' : 'hidden lg:block'" class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm lg:sticky lg:top-20">
            <div class="pb-3 mb-3 border-b border-[#DCE4F0]">
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-sm font-bold text-slate-900">Admin Pusat</strong>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#EBF4FF] text-[#002B6B]">Superadmin</span>
                </div>
                <div class="text-xs text-slate-500 mt-1"><?php echo e(auth()->user()->email); ?></div>
            </div>

            <nav class="space-y-1 text-sm font-semibold">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Dashboard Admin
                </a>
                <a href="<?php echo e(route('admin.codes.index')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.codes.*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Kode Aktivasi Produk
                </a>
                <a href="<?php echo e(route('admin.members.index')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.members.*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Data <?php echo e($labels['member'] ?? 'Mitra'); ?>

                </a>
                <div class="pt-2 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-400 font-bold">Laporan &amp; Komisi</div>
                <a href="<?php echo e(route('admin.reports.sponsor')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.reports.sponsor*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Report <?php echo e($labels['sponsor_bonus'] ?? 'Bonus Sponsor'); ?>

                </a>
                <?php if(!empty($levelEnabled)): ?>
                <a href="<?php echo e(route('admin.reports.level')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.reports.level*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Report <?php echo e($labels['level_bonus'] ?? 'Bonus Generasi'); ?>

                </a>
                <?php endif; ?>
                <a href="<?php echo e(route('admin.reports.transfer')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.reports.transfer*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Report Transfer Gabungan
                </a>
                <div class="pt-2 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-400 font-bold">Sistem</div>
                <a href="<?php echo e(route('admin.rules.edit')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.rules.*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Setting Nilai (Rules Config)
                </a>
                <a href="<?php echo e(route('admin.wa-logs.index')); ?>" class="block px-3 py-2.5 rounded-xl transition <?php echo e(request()->routeIs('admin.wa-logs.*') ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-600 hover:bg-slate-50'); ?>">
                    Log WA Gateway
                </a>
            </nav>
        </aside>

        <main class="min-w-0 space-y-5">
            <?php if(session('success')): ?>
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-800">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/layouts/admin.blade.php ENDPATH**/ ?>