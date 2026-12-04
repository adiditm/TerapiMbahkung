<?php $__env->startSection('title', 'Visual Pohon Matahari — '.$labels['brand_name']); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">Visual Pohon Matahari (<?php echo e($labels['network']); ?>)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Klik salah satu node untuk fokus melihat cabang hingga 3 generasi ke bawah.</p>
        </div>
        <div class="flex items-center gap-2">
            <?php if($focusUser->id !== $user->id): ?>
                <a href="<?php echo e(route('member.network.visual')); ?>" class="px-3 py-1.5 rounded-lg bg-[#EBF4FF] text-[#002B6B] text-xs font-bold">Kembali ke Pohon Saya</a>
            <?php endif; ?>
            <a href="<?php echo e(route('member.network')); ?>" class="px-3 py-1.5 rounded-lg border border-[#DCE4F0] text-slate-700 text-xs font-semibold">Mode Tabel</a>
        </div>
    </div>

    <div class="overflow-x-auto pb-4">
        <?php echo $__env->make('member.partials.tree_node', ['node' => $tree], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/member/network_visual.blade.php ENDPATH**/ ?>