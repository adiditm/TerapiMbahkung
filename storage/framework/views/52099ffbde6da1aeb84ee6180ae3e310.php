<div class="inline-flex flex-col items-center">
    <a href="<?php echo e(route('member.network.visual', ['root' => $node['user']->member_code])); ?>" class="min-w-[165px] rounded-xl border <?php echo e($node['generation'] === 0 ? 'bg-[#002B6B] text-white border-[#002B6B]' : 'bg-white text-slate-900 border-[#DCE4F0] hover:border-[#0066CC]'); ?> px-3.5 py-2.5 shadow-sm text-center transition">
        <div class="text-[10px] font-bold uppercase tracking-wider <?php echo e($node['generation'] === 0 ? 'text-amber-200' : 'text-slate-400'); ?>">
            <?php echo e($node['generation'] === 0 ? 'Akar Fokus' : 'Gen '.$node['generation']); ?>

        </div>
        <div class="font-mono text-xs font-bold mt-0.5 <?php echo e($node['generation'] === 0 ? 'text-white' : 'text-[#0066CC]'); ?>"><?php echo e($node['user']->member_code); ?></div>
        <div class="text-xs font-bold truncate max-w-[150px]"><?php echo e($node['user']->name); ?></div>
        <div class="text-[10px] mt-1 <?php echo e($node['generation'] === 0 ? 'text-slate-200' : 'text-slate-500'); ?>">Cabang langsung: <?php echo e($node['direct_count']); ?></div>
    </a>

    <?php if(!empty($node['children'])): ?>
        <div class="w-px h-5 bg-slate-300"></div>
        <div class="flex items-start gap-4 pt-3 border-t border-slate-300">
            <?php $__currentLoopData = $node['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('member.partials.tree_node', ['node' => $child], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/member/partials/tree_node.blade.php ENDPATH**/ ?>