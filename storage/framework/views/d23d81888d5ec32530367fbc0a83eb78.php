<?php $__env->startSection('title', 'Activities'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-4xl font-extrabold">Activities</h1>
        <p class="text-slate-400 text-sm">Discover what's happening, or create your own.</p>
    </div>
    <a href="<?php echo e(route('activities.create')); ?>" 
       class="btn-primary rounded-full font-semibold px-4 py-2 text-sm hidden sm:inline-flex items-center gap-1">
        <i class="fa-solid fa-plus"></i>New activity
    </a>
    <a href="<?php echo e(route('activities.create')); ?>" 
       class="btn-primary rounded-full font-semibold w-10 h-10 flex items-center justify-center sm:hidden">
        <i class="fa-solid fa-plus"></i>
    </a>
</div>

<!-- TABS PENTRU ACTIVE / ARHIVĂ -->
<div class="flex border-b border-slate-800 mb-6 gap-2">
    <a href="<?php echo e(route('activities.index', array_merge(request()->except('view'), ['view' => 'active']))); ?>" 
       class="pb-3 px-4 text-sm font-semibold border-b-2 transition <?php echo e(request('view', 'active') !== 'archive' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200'); ?>">
        <i class="fa-solid fa-bolt mr-1.5"></i>Active & Upcoming
    </a>
    <a href="<?php echo e(route('activities.index', array_merge(request()->except('view'), ['view' => 'archive']))); ?>" 
       class="pb-3 px-4 text-sm font-semibold border-b-2 transition <?php echo e(request('view') === 'archive' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200'); ?>">
        <i class="fa-solid fa-box-archive mr-1.5"></i>Archived & Ended
    </a>
</div>

<!-- FILTRU -->
<form method="GET" class="card p-4 mb-6 flex flex-col md:flex-row gap-3">
    <input type="hidden" name="view" value="<?php echo e(request('view', 'active')); ?>">
    <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Search title, location, description..." class="input flex-1">
    <select name="category" class="input md:w-56">
        <option value="">All categories</option>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <option value="<?php echo e($c->slug); ?>" <?php echo e(request('category')===$c->slug?'selected':''); ?>><?php echo e($c->name); ?></option>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </select>
    <button class="btn-primary px-5 py-2 rounded-full font-semibold">Filter</button>
</form>

<!-- ACTIVITĂȚI -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activities->isEmpty()): ?>
    <div class="card p-10 text-center text-slate-400">
        No activities yet in this view. <a href="<?php echo e(route('activities.create')); ?>" class="accent">Be the first to create one.</a>
    </div>
<?php else: ?>
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <a href="<?php echo e(route('activities.show', $a)); ?>" class="card p-5 hover:border-yellow-300/40 transition block group">
        
        <!-- HEADER: Category + Status -->
        <div class="flex items-center gap-2 mb-3 justify-between">
            <span class="chip" style="color: <?php echo e($a->category->color ?? '#FCD34D'); ?>">
                <i class="fa-solid <?php echo e($a->category->icon ?? 'fa-bolt'); ?>"></i>
                <?php echo e($a->category->name); ?>

            </span>
            
            <!-- Status Badge -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->status === 'pending_participants'): ?>
                <span class="text-[11px] bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded-full font-medium">👥 Recruiting</span>
            <?php elseif($a->status === 'active'): ?>
                <span class="text-[11px] bg-green-500/20 text-green-400 px-2 py-0.5 rounded-full font-medium">🟢 Active</span>
            <?php elseif($a->status === 'pending_confirmation'): ?>
                <span class="text-[11px] bg-yellow-500/20 text-yellow-400 px-2 py-0.5 rounded-full font-medium">⏳ Voting</span>
            <?php elseif($a->status === 'auto_finalized'): ?>
                <span class="text-[11px] bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded-full font-medium">✓ Finalized</span>
            <?php elseif($a->status === 'admin_review'): ?>
                <span class="text-[11px] bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded-full font-medium">👨‍⚖️ In Review</span>
            <?php elseif($a->status === 'expired'): ?>
                <span class="text-[11px] bg-slate-700/40 text-slate-400 px-2 py-0.5 rounded-full font-medium">Expired</span>
            <?php else: ?>
                <span class="text-[11px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-full font-medium capitalize"><?php echo e($a->status); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- TITLU -->
        <h3 class="text-xl font-bold group-hover:text-amber-400 transition"><?php echo e($a->title); ?></h3>
        
        <!-- DESCRIPȚIE -->
        <p class="text-slate-400 text-sm mt-1 line-clamp-2"><?php echo e($a->description); ?></p>

        <!-- PARTICIPANTS PROGRESS -->
        <?php
            $participantCount = $a->participants->count();
            $maxParticipants = $a->max_participants;
            $percentage = $maxParticipants > 0 ? ($participantCount / $maxParticipants) * 100 : 0;
        ?>
        
        <div class="mt-3 mb-3">
            <div class="flex justify-between items-center mb-1">
                <span class="text-xs font-semibold text-slate-400">
                    <i class="fa-solid fa-users me-1"></i><?php echo e($participantCount); ?>/<?php echo e($maxParticipants); ?>

                </span>
                <span class="text-xs text-slate-500"><?php echo e(round($percentage)); ?>%</span>
            </div>
            <div class="w-full bg-slate-700 h-2 rounded-full overflow-hidden">
                <div class="bg-amber-400 h-full transition-all" style="width: <?php echo e($percentage); ?>%"></div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="flex items-center justify-between mt-4 text-xs text-slate-500 pt-3 border-t border-slate-700">
            <span>
                <i class="fa-solid fa-location-dot mr-1"></i>
                <?php echo e(Str::limit($a->location, 20)); ?>

            </span>
            <span>by <?php echo e($a->creator->name); ?></span>
        </div>

        <!-- DATA ȘI ORA -->
        <div class="mt-2 text-xs text-slate-400">
            <i class="fa-solid fa-clock me-1 text-amber-400"></i>
            <?php echo e($a->starts_at->format('M j, H:i')); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->ends_at): ?>
                - <?php echo e($a->ends_at->format($a->ends_at->isSameDay($a->starts_at) ? 'H:i' : 'M j, H:i')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- VOTE BUTTONS FOR PARTICIPANTS -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->status === 'pending_confirmation' && auth()->check() && $a->hasJoined(auth()->user())): ?>
            <?php
                $myConfirmation = $a->confirmations->where('user_id', auth()->id())->first();
            ?>
            <div class="mt-4 pt-3 border-t border-slate-750/80" onclick="event.preventDefault(); event.stopPropagation();">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$myConfirmation || $myConfirmation->confirmation_status === 'pending'): ?>
                    <div class="text-[11px] text-amber-400 font-bold uppercase tracking-wider mb-2">Did this activity complete?</div>
                    <div class="flex gap-2">
                        <form method="POST" action="<?php echo e(route('activities.confirm-completion', $a)); ?>" class="flex-1">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 text-xs font-semibold py-1.5 px-3 rounded-lg w-full transition">
                                Finalizată
                            </button>
                        </form>
                        <form method="POST" action="<?php echo e(route('activities.confirm-completion', $a)); ?>" class="flex-1">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="status" value="not_completed">
                            <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-slate-950 text-xs font-semibold py-1.5 px-3 rounded-lg w-full transition">
                                Nefinalizată
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="text-xs font-medium text-slate-400">
                        Votul tău: 
                        <span class="<?php echo e($myConfirmation->confirmation_status === 'completed' ? 'text-emerald-400' : 'text-rose-400'); ?> font-bold">
                            <?php echo e($myConfirmation->confirmation_status === 'completed' ? 'Finalizată' : 'Nefinalizată'); ?>

                        </span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </a>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>

<div class="mt-6"><?php echo e($activities->links()); ?></div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/activities/index.blade.php ENDPATH**/ ?>