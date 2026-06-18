
<?php $__env->startSection('title', $activity->title); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    
    <!-- HEADER -->
    <div class="card p-8 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <span class="chip mb-3" style="color: <?php echo e($activity->category->color ?? '#FCD34D'); ?>">
                    <i class="fa-solid <?php echo e($activity->category->icon ?? 'fa-bolt'); ?>"></i>
                    <?php echo e($activity->category->name); ?>

                </span>
                <h1 class="text-4xl font-extrabold"><?php echo e($activity->title); ?></h1>
            </div>
            
            <!-- CREATORULUI I SE ARATĂ OPȚIUNI DE EDIT -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->id() === $activity->creator_id): ?>
            <div class="flex gap-2">
                <a href="<?php echo e(route('activities.edit', $activity)); ?>" class="btn-secondary px-4 py-2 rounded-full">
                    <i class="fa-solid fa-edit"></i> Edit
                </a>
                <form method="POST" action="<?php echo e(route('activities.destroy', $activity)); ?>" class="inline" onsubmit="return confirm('Delete activity?');">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn-danger px-4 py-2 rounded-full">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- INFO -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-700">
            <div>
                <span class="text-xs text-slate-400 block mb-1">DATE & TIME</span>
                <span class="font-semibold">
                    <?php echo e($activity->starts_at->format('M j, H:i')); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->ends_at): ?>
                        <br><small class="text-slate-400">to <?php echo e($activity->ends_at->format('H:i')); ?></small>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </span>
            </div>
            <div>
                <span class="text-xs text-slate-400 block mb-1">LOCATION</span>
                <span class="font-semibold"><?php echo e($activity->location); ?></span>
            </div>
            <div>
                <span class="text-xs text-slate-400 block mb-1">CREATOR</span>
                <span class="font-semibold"><?php echo e($activity->creator->name); ?></span>
            </div>
            <div>
                <span class="text-xs text-slate-400 block mb-1">STATUS</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->status === 'pending_participants'): ?>
                    <span class="font-semibold text-blue-400">👥 Recruiting</span>
                <?php elseif($activity->status === 'active'): ?>
                    <span class="font-semibold text-green-400">🟢 Active</span>
                <?php elseif($activity->status === 'pending_confirmation'): ?>
                    <span class="font-semibold text-yellow-400">⏳ Voting</span>
                <?php elseif($activity->status === 'auto_finalized'): ?>
                    <span class="font-semibold text-emerald-400">✓ Finalized</span>
                <?php elseif($activity->status === 'admin_review'): ?>
                    <span class="font-semibold text-orange-400">👨‍⚖️ In Review</span>
                <?php elseif($activity->status === 'expired'): ?>
                    <span class="font-semibold text-slate-400">Expired</span>
                <?php else: ?>
                    <span class="font-semibold text-slate-300 capitalize"><?php echo e($activity->status); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="card p-8 mb-6">
        <h2 class="text-2xl font-bold mb-4">About</h2>
        <p class="text-slate-300 leading-relaxed"><?php echo e($activity->description); ?></p>
    </div>

    <!-- PARTICIPANTS -->
    <div class="card p-8 mb-6">
        <h2 class="text-2xl font-bold mb-4">Participants</h2>
        
        <?php
            $participantCount = $activity->participants()->count();
            $maxParticipants = $activity->max_participants;
            $percentage = $maxParticipants > 0 ? ($participantCount / $maxParticipants) * 100 : 0;
        ?>

        <div class="mb-4">
            <div class="flex justify-between items-center mb-2">
                <span class="font-semibold"><?php echo e($participantCount); ?>/<?php echo e($maxParticipants); ?> joined</span>
                <span class="text-sm text-slate-400"><?php echo e(round($percentage)); ?>%</span>
            </div>
            <div class="w-full bg-slate-700 h-3 rounded-full overflow-hidden">
                <div class="bg-amber-400 h-full transition-all" style="width: <?php echo e($percentage); ?>%"></div>
            </div>
        </div>

        <!-- LISTA PARTICIPANȚI -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->participants->count() > 0): ?>
            <div class="space-y-2 mb-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activity->participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-amber-400/20 flex items-center justify-center">
                            <span class="font-bold text-amber-400"><?php echo e(strtoupper($participant->name[0])); ?></span>
                        </div>
                        <div>
                            <span class="font-semibold"><?php echo e($participant->name); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($participant->id === $activity->creator_id): ?>
                                <span class="text-xs bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded ml-2">Creator</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- JOIN/LEAVE BUTTONS -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->check()): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->id() === $activity->creator_id): ?>
                <!-- Creator nu poate join/leave -->
                <div class="alert alert-info rounded-lg py-3 text-center bg-slate-800 text-slate-400 border border-slate-700">
                    You are the creator of this activity
                </div>
            <?php elseif($activity->participants->contains(auth()->id())): ?>
                <!-- LEAVE BUTTON -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->starts_at && now()->isBefore($activity->starts_at)): ?>
                    <form method="POST" action="<?php echo e(route('activities.leave', $activity)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn-outline w-full rounded-lg py-3 font-semibold text-red-400">
                            <i class="fa-solid fa-sign-out-alt me-2"></i>Leave Activity
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert bg-slate-800 text-slate-400 border border-slate-700 rounded-lg py-3 text-center">
                        <i class="fa-solid fa-lock me-2"></i>Activity has started or ended (cannot leave)
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <!-- JOIN BUTTON -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->starts_at && now()->isAfter($activity->starts_at->copy()->subHours(2))): ?>
                    <div class="alert bg-slate-800 text-slate-400 border border-slate-700 rounded-lg py-3 text-center">
                        <i class="fa-solid fa-lock me-2"></i>Registrations closed (deadline passed)
                    </div>
                <?php elseif($participantCount < $maxParticipants): ?>
                    <form method="POST" action="<?php echo e(route('activities.join', $activity)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn-primary w-full rounded-lg py-3 font-semibold">
                            <i class="fa-solid fa-user-plus me-2"></i>Join Activity
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning rounded-lg py-3 text-center bg-slate-800 text-amber-400 border border-slate-700">
                        Activity is full
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info rounded-lg py-3 text-center bg-slate-800 text-slate-400 border border-slate-700">
                <a href="<?php echo e(route('login')); ?>" class="accent">Login</a> to join this activity
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- CONFIRMATION STATUS (apare după ce data se termină) -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->status === 'pending_confirmation' && auth()->check() && $activity->participants->contains(auth()->id())): ?>
    <?php
        $approvedCount = $activity->approvedParticipants->count();
        $completedVotes = $activity->confirmations->where('confirmation_status', 'completed')->count();
        $notCompletedVotes = $activity->confirmations->where('confirmation_status', 'not_completed')->count();
        
        $myConf = $activity->confirmations->where('user_id', auth()->id())->first();
        $progressPct = $approvedCount > 0 ? ($completedVotes / $approvedCount) * 100 : 0;
    ?>
    <div class="card p-8 mb-6 border-amber-400/50 bg-amber-400/5">
        <h2 class="text-2xl font-bold mb-1">Activity Completion</h2>
        <p class="text-slate-400 text-sm mb-4">Did this activity complete successfully as planned?</p>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($myConf && $myConf->confirmation_status !== 'pending'): ?>
            <div class="p-3 bg-slate-850 rounded-xl border border-slate-700/50 mb-4 text-sm">
                Votul tău înregistrat: 
                <span class="<?php echo e($myConf->confirmation_status === 'completed' ? 'text-emerald-400' : 'text-rose-400'); ?> font-bold">
                    <?php echo e($myConf->confirmation_status === 'completed' ? 'Finalizată (Completed)' : 'Nefinalizată (Cancelled)'); ?>

                </span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex gap-4">
            <form method="POST" action="<?php echo e(route('activities.confirm-completion', $activity)); ?>" class="flex-1">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 w-full rounded-lg py-3 font-bold transition shadow-md">
                    <i class="fa-solid fa-check-circle me-2"></i>Finalizată
                </button>
            </form>
            
            <form method="POST" action="<?php echo e(route('activities.confirm-completion', $activity)); ?>" class="flex-1">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="status" value="not_completed">
                <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-slate-950 w-full rounded-lg py-3 font-bold transition shadow-md">
                    <i class="fa-solid fa-times-circle me-2"></i>Nefinalizată
                </button>
            </form>
        </div>

        <!-- LIVE PROGRESS -->
        <div class="mt-6 p-4 bg-slate-800/50 rounded-lg">
            <div class="text-xs text-slate-400 mb-2 font-semibold uppercase tracking-wider flex justify-between">
                <span>Voturi "Finalizată": <?php echo e($completedVotes); ?> din <?php echo e($approvedCount); ?></span>
                <span>Trecere automată la 80%</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex-1 bg-slate-700 h-2 rounded-full overflow-hidden">
                    <div class="bg-emerald-400 h-full transition-all" style="width: <?php echo e($progressPct); ?>%"></div>
                </div>
                <span class="font-bold text-sm text-emerald-400"><?php echo e(round($progressPct)); ?>%</span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notCompletedVotes > 0): ?>
                <div class="text-xs text-rose-400 mt-2 font-medium">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                    <?php echo e($notCompletedVotes); ?> participant(i) au raportat activitatea ca fiind "Nefinalizată".
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/activities/show.blade.php ENDPATH**/ ?>