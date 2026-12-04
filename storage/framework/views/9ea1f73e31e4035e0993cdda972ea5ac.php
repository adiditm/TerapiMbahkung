<?php $__env->startSection('title', $labels['network'].' — '.$labels['brand_name']); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]"><?php echo e($labels['network']); ?> (Struktur Matahari)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar seluruh <?php echo e(strtolower($labels['member'])); ?> dalam garis referensi Anda berdasarkan generasi.</p>
        </div>
        <?php if(!empty($visualEnabled)): ?>
            <a href="<?php echo e(route('member.network.visual')); ?>" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-[#EBF4FF] text-[#002B6B] text-xs font-bold hover:bg-blue-100">
                Buka Tampilan Pohon Visual
            </a>
        <?php endif; ?>
    </div>

    <!-- Generation Filter Pills -->
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="<?php echo e(route('member.network', array_filter(['q' => $search]))); ?>" class="px-3 py-1.5 rounded-full text-xs font-bold border <?php echo e(!$selectedGen ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0] hover:bg-slate-100'); ?>">
            Semua (<?php echo e(number_format(array_sum($genSummary))); ?>)
        </a>
        <?php $__currentLoopData = $genSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gen => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('member.network', array_filter(['gen' => $gen, 'q' => $search]))); ?>" class="px-3 py-1.5 rounded-full text-xs font-bold border <?php echo e($selectedGen === $gen ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0] hover:bg-slate-100'); ?>">
                Gen <?php echo e($gen); ?> (<?php echo e(number_format($count)); ?>)
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form action="<?php echo e(route('member.network')); ?>" method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
        <?php if($selectedGen): ?>
            <input type="hidden" name="gen" value="<?php echo e($selectedGen); ?>">
        <?php endif; ?>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari ID Mitra, nama, atau nomor WA..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#0066CC] hover:bg-[#0052A3] text-white text-sm font-bold cursor-pointer">Cari</button>
    </form>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Generasi</th>
                    <th class="px-4 py-3">ID <?php echo e($labels['member']); ?></th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">No. WhatsApp</th>
                    <th class="px-4 py-3"><?php echo e($labels['sponsor']); ?> Langsung</th>
                    <th class="px-4 py-3">Tanggal Gabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                <?php $__empty_1 = true; $__currentLoopData = $nodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $node): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $relGen = max(1, $node->level - $baseLevel);
                    ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EBF4FF] text-[#002B6B]">
                                Gen <?php echo e($relGen); ?>

                            </span>
                        </td>
                        <td class="px-4 py-3 font-mono font-bold text-[#0066CC]"><?php echo e($node->user?->member_code); ?></td>
                        <td class="px-4 py-3 font-semibold text-slate-900"><?php echo e($node->user?->name); ?></td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600"><?php echo e(\App\Services\PhoneNormalizer::formatLocal($node->user?->phone)); ?></td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <?php echo e($node->sponsor?->name ?? '-'); ?>

                            <?php if($node->sponsor): ?>
                                <span class="font-mono text-slate-500">(<?php echo e($node->sponsor->member_code); ?>)</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500"><?php echo e($node->joined_at?->format('d M Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data anggota pada filter ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($nodes->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/member/network.blade.php ENDPATH**/ ?>