
<?php $__env->startSection('title', 'Chat with '.$partner->name); ?>
<?php $__env->startSection('content'); ?>
<div class="card p-6">
    <div class="flex items-center gap-3 mb-4">
        <a href="<?php echo e(route('messages.index')); ?>" class="text-slate-400 hover:accent"><i class="fa-solid fa-arrow-left"></i></a>
        <img src="<?php echo e($partner->avatarUrl()); ?>" class="w-10 h-10 rounded-full">
        <div>
            <a href="<?php echo e(route('profile.show', $partner)); ?>" class="font-bold"><?php echo e($partner->name); ?></a>
            <div class="text-xs text-slate-500"><?php echo e($partner->location); ?></div>
        </div>
    </div>

    <div class="space-y-3 mb-4 max-h-[500px] overflow-y-auto" id="chat">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php $mine = $m->sender_id === auth()->id(); ?>
            <div class="flex <?php echo e($mine ? 'justify-end' : ''); ?>">
                <div class="max-w-md <?php echo e($mine ? 'bg-yellow-300 text-slate-900' : 'bg-slate-800'); ?> px-4 py-2 rounded-2xl">
                    <div class="text-sm"><?php echo e($m->body); ?></div>
                    <div class="text-[10px] mt-1 opacity-60 text-right"><?php echo e($m->created_at->format('H:i')); ?></div>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <p class="text-slate-500 text-sm text-center py-6">Say hi 👋</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <form method="POST" action="<?php echo e(route('messages.store', $partner)); ?>" class="flex gap-2"><?php echo csrf_field(); ?>
        <input name="body" class="input flex-1" placeholder="Type a message..." required autofocus>
        <button class="btn-primary px-5 rounded-full font-semibold"><i class="fa-solid fa-paper-plane"></i></button>
    </form>
</div>
<script>document.getElementById('chat')?.scrollTo(0, 1e9);</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/messages/show.blade.php ENDPATH**/ ?>