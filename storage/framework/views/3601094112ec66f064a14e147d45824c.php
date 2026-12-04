<?php $__env->startSection('title', 'Aktivasi Berhasil — '.$labels['brand_name']); ?>

<?php $__env->startSection('body'); ?>
<?php
    $replicaUrl = rtrim(config('app.url'), '/').'/'.$summary['member_code'];
?>
<main class="min-h-screen flex items-center justify-center px-4 py-10">
    <section x-data="{ copied: false }" class="w-full max-w-xl bg-white border border-[#DCE4F0] rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-[#002B6B] to-[#003D99] text-white px-6 py-5 border-b-2 border-[#C89B3C]/60">
            <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 mb-2">
                Aktivasi Terverifikasi
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold">Selamat Bergabung, <?php echo e($summary['name']); ?>!</h1>
            <p class="text-sm text-slate-200 mt-1">Produk <?php echo e($summary['product_name']); ?> berhasil diaktifkan.</p>
        </div>

        <div class="p-6 space-y-5">
            <div class="rounded-xl bg-[#F4F7FB] border border-[#DCE4F0] p-4 space-y-2.5 text-sm">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">ID <?php echo e($labels['member']); ?> Anda</span>
                    <strong class="font-mono text-[#002B6B] text-base"><?php echo e($summary['member_code']); ?></strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Kata Sandi Login</span>
                    <strong class="font-mono text-slate-900"><?php echo e($summary['plain_password']); ?></strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500"><?php echo e($labels['sponsor']); ?></span>
                    <strong class="text-slate-800"><?php echo e($summary['sponsor_name']); ?> (<?php echo e($summary['sponsor_code']); ?>)</strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Status Notifikasi WA</span>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full <?php echo e($summary['wa_status'] === 'failed' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'); ?>">
                        <?php echo e($summary['wa_status'] === 'sent' ? 'Terkirim ke WA' : ($summary['wa_status'] === 'simulated' ? 'Tercatat (Simulasi Log)' : 'Menunggu Pengiriman')); ?>

                    </span>
                </div>
            </div>

            <div class="rounded-xl bg-[#EBF4FF] border border-[#0066CC]/25 p-4">
                <div class="text-xs font-bold uppercase tracking-wide text-[#002B6B] mb-1">URL Website Replika Anda</div>
                <p class="text-xs text-slate-600 mb-2">Bagikan link ini untuk mengundang calon <?php echo e(strtolower($labels['member'])); ?> agar otomatis tercatat di referensi Anda:</p>
                <div class="flex items-center gap-2">
                    <input type="text" readonly value="<?php echo e($replicaUrl); ?>" class="flex-1 rounded-lg border border-[#DCE4F0] bg-white px-3 py-2 text-xs font-mono text-slate-800">
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('<?php echo e($replicaUrl); ?>'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="px-3 py-2 rounded-lg bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-bold cursor-pointer"
                    >
                        <span x-text="copied ? 'Disalin!' : 'Salin Link'">Salin Link</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?php echo e(route('login')); ?>" class="flex-1 text-center py-3 px-4 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm">
                    Masuk ke Area <?php echo e($labels['member']); ?>

                </a>
                <a href="<?php echo e(route('home')); ?>" class="text-center py-3 px-4 rounded-xl border border-[#DCE4F0] text-slate-700 font-semibold text-sm hover:bg-slate-50">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/public/success.blade.php ENDPATH**/ ?>