
<?php $__env->startSection('title', 'Friends'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-4xl font-extrabold mb-1">Friends</h1>
<p class="text-slate-400 text-sm mb-6">Manage your connections and discover new people.</p>

<div class="grid md:grid-cols-2 gap-6">
    <div class="card p-6">
        <h3 class="font-bold mb-3">Friend requests (<?php echo e($incoming->count()); ?>)</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $incoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="flex items-center gap-3 py-2 border-b border-slate-800 last:border-0">
                <img src="<?php echo e($r->requester->avatarUrl()); ?>" class="w-9 h-9 rounded-full">
                <a href="<?php echo e(route('profile.show', $r->requester)); ?>" class="flex-1 text-sm"><?php echo e($r->requester->name); ?></a>
                <form method="POST" action="<?php echo e(route('friends.accept', $r)); ?>"><?php echo csrf_field(); ?>
                    <button class="btn-primary px-3 py-1.5 rounded-full text-xs font-semibold">Accept</button>
                </form>
                <form method="POST" action="<?php echo e(route('friends.decline', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn-outline px-3 py-1.5 rounded-full text-xs">Decline</button>
                </form>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <p class="text-slate-500 text-sm">No pending requests.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="card p-6">
        <h3 class="font-bold mb-3">Your friends (<?php echo e($friends->count()); ?>)</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $friends; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="flex items-center gap-3 py-2 border-b border-slate-800 last:border-0">
                <img src="<?php echo e($f->avatarUrl()); ?>" class="w-9 h-9 rounded-full">
                <a href="<?php echo e(route('profile.show', $f)); ?>" class="flex-1 text-sm"><?php echo e($f->name); ?></a>
                <a href="<?php echo e(route('messages.show', $f)); ?>" class="btn-outline px-3 py-1.5 rounded-full text-xs">Message</a>
                <form method="POST" action="<?php echo e(route('friends.remove', $f)); ?>" onsubmit="return confirm('Remove friend?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="text-slate-500 hover:text-rose-400 text-xs"><i class="fa-solid fa-xmark"></i></button>
                </form>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <p class="text-slate-500 text-sm">No friends yet — send a request below.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outgoing->isNotEmpty()): ?>
<div class="card p-6 mt-6">
    <h3 class="font-bold mb-3">Sent requests</h3>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $outgoing; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="flex items-center gap-3 py-1">
            <img src="<?php echo e($o->addressee->avatarUrl()); ?>" class="w-7 h-7 rounded-full">
            <span class="text-sm"><?php echo e($o->addressee->name); ?></span><span class="text-xs text-slate-500">· pending</span>
        </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="card p-6 mt-6">
    <h3 class="font-bold mb-3">Discover people</h3>
    <div class="grid md:grid-cols-3 gap-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $discover; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="card p-4 flex items-center gap-3">
            <img src="<?php echo e($u->avatarUrl()); ?>" class="w-10 h-10 rounded-full">
            <div class="flex-1">
                <a href="<?php echo e(route('profile.show', $u)); ?>" class="text-sm font-semibold"><?php echo e($u->name); ?></a>
                <div class="text-xs text-slate-500"><?php echo e($u->location); ?></div>
            </div>
            <form method="POST" action="<?php echo e(route('friends.request', $u)); ?>"><?php echo csrf_field(); ?>
                <button class="btn-primary px-3 py-1.5 rounded-full text-xs font-semibold">Add</button>
            </form>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/friends/index.blade.php ENDPATH**/ ?>