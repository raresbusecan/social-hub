
<?php $__env->startSection('title', 'Log in'); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-md mx-auto card p-8 mt-10">
    <h1 class="text-3xl font-extrabold mb-1">Welcome back</h1>
    <p class="text-slate-400 text-sm mb-6">Log in to continue your journey.</p>
    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4"><?php echo csrf_field(); ?>
        <div><label class="text-sm">Email</label><input class="input" type="email" name="email" value="<?php echo e(old('email')); ?>" required></div>
        <div><label class="text-sm">Password</label><input class="input" type="password" name="password" required></div>
        <label class="text-sm flex items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
        <button class="btn-primary px-5 py-2.5 rounded-full font-semibold w-full">Log in</button>
    </form>
    <p class="text-sm text-slate-400 mt-4">No account? <a href="<?php echo e(route('register')); ?>" class="accent">Create one</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/auth/login.blade.php ENDPATH**/ ?>