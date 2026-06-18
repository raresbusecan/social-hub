
<?php $__env->startSection('title', 'Messages'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-4xl font-extrabold mb-1">Messages</h1>
<p class="text-slate-400 text-sm mb-6">Private conversations with friends.</p>

<div class="card p-2">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $threads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php $p = $partners[$t->partner_id] ?? null; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p): ?>
        <a href="<?php echo e(route('messages.show', $p)); ?>" class="flex items-center gap-3 p-3 hover:bg-slate-800/60 rounded-lg">
            <img src="<?php echo e($p->avatarUrl()); ?>" class="w-10 h-10 rounded-full">
            <div class="flex-1">
                <div class="font-semibold"><?php echo e($p->name); ?></div>
                <div class="text-xs text-slate-500">Last activity <?php echo e(\Carbon\Carbon::parse($t->last_at)->diffForHumans()); ?></div>
            </div>
            <i class="fa-solid fa-chevron-right text-slate-600"></i>
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <p class="p-6 text-slate-500 text-sm">No conversations yet. <a href="<?php echo e(route('friends.index')); ?>" class="accent">Find a friend</a> to start chatting.</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/messages/index.blade.php ENDPATH**/ ?>