<?php $__env->startSection('title', ($labels['brand_name'] ?? 'Terapi Mbahkung').' — Aktivasi Kode Produk & Pendaftaran '.$labels['member']); ?>

<?php $__env->startSection('body'); ?>
<header class="sticky top-0 z-40 bg-gradient-to-r from-[#002B6B] to-[#00398A] text-white border-b-2 border-[#C89B3C]/60 shadow-md">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
        <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-[#0D3B2E] border border-[#C89B3C] flex items-center justify-center font-extrabold text-amber-200 text-sm shadow">TM</span>
            <span>
                <span class="block font-extrabold text-base tracking-tight"><?php echo e($labels['brand_name']); ?></span>
                <span class="block text-xs text-slate-300"><?php echo e($labels['brand_tagline']); ?></span>
            </span>
        </a>
        <div class="flex items-center gap-2.5">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard')); ?>" class="text-xs sm:text-sm font-semibold px-3.5 py-2 rounded-xl bg-white text-[#002B6B] hover:bg-slate-100 shadow-sm">
                    Ke Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="text-xs sm:text-sm font-semibold px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20">
                    Masuk Area <?php echo e($labels['member']); ?>

                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-[1.05fr_0.95fr] gap-6 items-start">
        <!-- Left Hero Product Panel -->
        <section class="rounded-2xl bg-gradient-to-br from-[#002B6B] via-[#003D99] to-[#0052A3] text-white p-6 sm:p-8 shadow-lg border border-white/10 flex flex-col justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/40 mb-4">
                    <?php echo e($labels['brand_tagline']); ?>

                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight mb-3">
                    <?php echo e($labels['brand_name']); ?> — Solusi Herbal Alami &amp; Kemitraan Resmi
                </h1>
                <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
                    Diformulasikan secara tradisional untuk kebugaran dan vitalitas optimal. Daftarkan kode keaslian yang tertera pada kemasan untuk mengaktifkan akun <?php echo e($labels['member']); ?> dan mendapatkan URL replika pribadi Anda.
                </p>

                <div class="mt-6 rounded-2xl bg-[#001B44]/55 border border-white/15 p-4 flex items-center justify-center">
                    <img
                        src="<?php echo e(asset('images/produk-utama.png')); ?>"
                        alt="Produk Resmi <?php echo e($labels['brand_name']); ?> dengan stiker kode aktivasi"
                        class="max-h-72 w-auto object-contain rounded-xl drop-shadow-xl"
                    >
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 text-center text-xs">
                <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                    <div class="font-bold text-amber-200 mb-0.5">Bahan Alami</div>
                    <div class="text-slate-200">Racikan Pilihan</div>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                    <div class="font-bold text-amber-200 mb-0.5">Kode Segel</div>
                    <div class="text-slate-200">Verifikasi Asli</div>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                    <div class="font-bold text-amber-200 mb-0.5">Web Replika</div>
                    <div class="text-slate-200">Otomatis Aktif</div>
                </div>
            </div>
        </section>

        <!-- Right Simple Activation Form -->
        <section x-data="{ editingRef: false }" class="bg-white border border-[#DCE4F0] rounded-2xl p-6 sm:p-7 shadow-md">
            <div class="mb-5">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full bg-[#FEF7E6] text-[#926815] border border-[#C89B3C]/40 mb-2">
                    Langkah Mudah &bull; 30 Detik
                </span>
                <h2 class="text-xl font-extrabold text-[#002B6B]">Aktivasi Kode Produk &amp; Daftar <?php echo e($labels['member']); ?></h2>
                <p class="text-sm text-slate-600 mt-1">
                    Masukkan kode yang tertempel pada kemasan untuk verifikasi keaslian sekaligus aktivasi akun <?php echo e($labels['member']); ?> Anda.
                </p>
            </div>

            <!-- Active Sponsor / Replica Banner -->
            <div class="rounded-xl bg-[#EBF4FF] border border-[#0066CC]/25 px-4 py-3 mb-5 flex items-center justify-between gap-3">
                <div class="text-sm">
                    <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500"><?php echo e($labels['sponsor']); ?> Anda:</span>
                    <strong class="text-[#002B6B]"><?php echo e($sponsor->name); ?></strong>
                    <span class="font-mono font-bold text-[#0066CC]">(<?php echo e($sponsor->member_code); ?>)</span>
                </div>
                <button type="button" @click="editingRef = !editingRef" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-white border border-[#DCE4F0] text-[#002B6B] hover:bg-slate-50 cursor-pointer">
                    <span x-text="editingRef ? 'Tutup' : 'Ubah'">Ubah</span>
                </button>
            </div>

            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-4 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('activation.store')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div x-show="editingRef" x-cloak class="rounded-xl bg-slate-50 border border-[#DCE4F0] p-3">
                    <label for="sponsor_code" class="block text-xs font-bold text-slate-700 mb-1">ID <?php echo e($labels['sponsor']); ?> (Opsional)</label>
                    <input
                        id="sponsor_code"
                        name="sponsor_code"
                        type="text"
                        value="<?php echo e(old('sponsor_code', $sponsor->member_code)); ?>"
                        placeholder="<?php echo e($labels['company_root_code'] ?? 'MBAHKUNG'); ?>"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                    <p class="text-[11px] text-slate-500 mt-1">Kosongkan untuk mendaftar langsung di bawah <?php echo e($labels['company_root_code'] ?? 'MBAHKUNG'); ?>.</p>
                </div>
                <template x-if="!editingRef">
                    <input type="hidden" name="sponsor_code" value="<?php echo e(old('sponsor_code', $sponsor->member_code)); ?>">
                </template>

                <div>
                    <label for="activation_code" class="block text-sm font-bold text-slate-800 mb-1">
                        Kode Aktivasi Kemasan <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="activation_code"
                        name="activation_code"
                        type="text"
                        required
                        value="<?php echo e(old('activation_code', $prefillCode)); ?>"
                        placeholder="Contoh: TMK-DEMO-0001"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                    <p class="text-xs text-slate-500 mt-1">Tertera pada stiker segel kemasan produk.</p>
                </div>

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-800 mb-1">
                        Nama Lengkap <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        autocomplete="name"
                        value="<?php echo e(old('name')); ?>"
                        placeholder="Sesuai nama rekening pencairan"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                </div>

                <div>
                    <label for="phone" class="block text-sm font-bold text-slate-800 mb-1">
                        Nomor WhatsApp Aktif <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="phone"
                        name="phone"
                        type="tel"
                        required
                        autocomplete="tel"
                        value="<?php echo e(old('phone')); ?>"
                        placeholder="081234567890"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                    <p class="text-xs text-slate-500 mt-1">Notifikasi berhasil, ID <?php echo e($labels['member']); ?>, &amp; link replika dikirim ke nomor ini.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-800 mb-1">
                            Email <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            value="<?php echo e(old('email')); ?>"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                        >
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-800 mb-1">
                            Kata Sandi <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Otomatis jika kosong"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                        >
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm sm:text-base shadow-sm transition cursor-pointer">
                    Aktifkan Produk &amp; Daftar <?php echo e($labels['member']); ?> &rarr;
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-slate-500">
                Sudah punya akun <?php echo e($labels['member']); ?>?
                <a href="<?php echo e(route('login')); ?>" class="font-bold text-[#0066CC] hover:underline">Masuk ke Area <?php echo e($labels['member']); ?></a>
            </p>
        </section>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/public/replica.blade.php ENDPATH**/ ?>