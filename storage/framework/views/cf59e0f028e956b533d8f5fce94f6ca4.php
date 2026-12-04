<?php $__env->startSection('title', 'Report '.$labels['level_bonus'].' — '.$labels['brand_name']); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">Laporan <?php echo e($labels['level_bonus']); ?></h1>
            <p class="text-xs text-slate-500">Total nominal pada filter aktif: <strong class="font-mono text-[#002B6B]">Rp <?php echo e(number_format($totalNominal, 0, ',', '.')); ?></strong></p>
        </div>
        <a href="<?php echo e(route('admin.reports.level.export', request()->query())); ?>" class="px-4 py-2 rounded-xl bg-[#15803D] text-white text-xs font-bold">
            Export CSV / Excel
        </a>
    </div>

    <form action="<?php echo e(route('admin.reports.level')); ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-2 mb-4">
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari penerima..." class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="from" value="<?php echo e($from); ?>" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="to" value="<?php echo e($to); ?>" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="pending" <?php if($status === 'pending'): echo 'selected'; endif; ?>>Pending</option>
            <option value="paid" <?php if($status === 'paid'): echo 'selected'; endif; ?>>Dibayar</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#0066CC] text-white text-sm font-bold cursor-pointer">Filter</button>
    </form>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Penerima</th>
                    <th class="px-4 py-3">Generasi</th>
                    <th class="px-4 py-3">Pemicu</th>
                    <th class="px-4 py-3 text-right">Netto</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                <?php $__empty_1 = true; $__currentLoopData = $bonuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 text-xs"><?php echo e($b->bonus_date?->format('d M Y')); ?></td>
                        <td class="px-4 py-3"><span class="font-mono font-bold text-[#0066CC]"><?php echo e($b->recipient?->member_code); ?></span> <?php echo e($b->recipient?->name); ?></td>
                        <td class="px-4 py-3 text-xs font-bold">Gen <?php echo e($b->generation); ?></td>
                        <td class="px-4 py-3 text-xs"><span class="font-mono"><?php echo e($b->sourceMember?->member_code); ?></span></td>
                        <td class="px-4 py-3 text-right font-mono font-bold">Rp <?php echo e(number_format($b->net_amount, 0, ',', '.')); ?></td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full <?php echo e($b->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'); ?>">
                                <?php echo e($b->status === 'paid' ? 'Dibayar' : 'Pending'); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data bonus generasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($bonuses->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/admin/reports/level.blade.php ENDPATH**/ ?>