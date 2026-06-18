<?php $__env->startSection('title', 'Welcome'); ?>
<?php $__env->startSection('content'); ?>
<section class="text-center py-16">
    <h1 class="text-5xl md:text-6xl font-extrabold">Find people who do <span class="accent">what you love</span>.</h1>
    <p class="mt-6 text-lg text-slate-400 max-w-2xl mx-auto">Activitio is a social platform built around shared activities. Discover what's happening near you, create your own meetups, chat in groups, and make friends along the way.</p>
    <div class="mt-8 flex justify-center gap-3">
        <a href="<?php echo e(route('register')); ?>" class="btn-primary px-6 py-3 rounded-full font-semibold">Get started</a>
        <a href="<?php echo e(route('login')); ?>" class="btn-outline px-6 py-3 rounded-full font-semibold">I already have an account</a>
    </div>
</section>
<section class="grid md:grid-cols-3 gap-4 mt-10">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['fa-bolt','Activities','Create or join meetups with a few clicks.'],['fa-users','Groups','Build communities around shared interests.'],['fa-comment-dots','Chat','DM friends or talk together in group chats.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <div class="card p-6">
        <i class="fa-solid <?php echo e($f[0]); ?> text-2xl accent"></i>
        <h3 class="mt-3 text-xl font-bold"><?php echo e($f[1]); ?></h3>
        <p class="text-slate-400 text-sm mt-1"><?php echo e($f[2]); ?></p>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/welcome.blade.php ENDPATH**/ ?>