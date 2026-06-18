
<?php $__env->startSection('title', $user->name); ?>
<?php $__env->startSection('content'); ?>


<div class="relative -mx-6 -mt-8 mb-0">
    <div class="h-48 md:h-64 w-full bg-gradient-to-br from-slate-800 to-slate-900 overflow-hidden">
        <img src="<?php echo e($user->coverUrl()); ?>"
             class="w-full h-full object-cover opacity-60 cursor-pointer"
             onclick="openLightbox('<?php echo e($user->coverUrl()); ?>', '<?php echo e($user->name); ?>', 'Cover photo')">
    </div>

    
    <div class="absolute -bottom-12 left-6 md:left-10">
        <img src="<?php echo e($user->avatarUrl()); ?>"
             class="w-24 h-24 rounded-full border-4 border-slate-900 shadow-xl cursor-pointer"
             onclick="openLightbox('<?php echo e($user->avatarUrl()); ?>', '<?php echo e($user->name); ?>', 'Profile photo')">
    </div>

    
    <div class="absolute bottom-4 right-6 flex gap-2">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id === auth()->id()): ?>
            <a href="<?php echo e(route('profile.edit')); ?>"
               class="btn-outline px-4 py-1.5 rounded-full text-sm">
                <i class="fa-solid fa-pen mr-1"></i>Edit profile
            </a>
        <?php elseif($isFriend): ?>
            <a href="<?php echo e(route('messages.show', $user)); ?>"
               class="btn-primary px-4 py-1.5 rounded-full text-sm font-semibold">
                <i class="fa-solid fa-comment-dots mr-1"></i>Message
            </a>
            <form method="POST" action="<?php echo e(route('friends.remove', $user)); ?>"
                  onsubmit="return confirm('Remove friend?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn-outline px-4 py-1.5 rounded-full text-sm">
                    <i class="fa-solid fa-user-minus mr-1"></i>Unfriend
                </button>
            </form>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('friends.request', $user)); ?>"><?php echo csrf_field(); ?>
                <button class="btn-primary px-4 py-1.5 rounded-full text-sm font-semibold">
                    <i class="fa-solid fa-user-plus mr-1"></i>Add friend
                </button>
            </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>



<div class="mt-16 grid lg:grid-cols-3 gap-6">

    
    <div class="space-y-4">
        <div class="card p-5">
            <h1 class="text-2xl font-extrabold"><?php echo e($user->name); ?></h1>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->bio): ?>
                <p class="text-slate-300 text-sm mt-2"><?php echo e($user->bio); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="mt-4 space-y-2 text-sm text-slate-400">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->location): ?>
                    <div><i class="fa-solid fa-location-dot mr-2 text-yellow-300/70"></i><?php echo e($user->location); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->age()): ?>
                    <div><i class="fa-solid fa-cake-candles mr-2 text-yellow-300/70"></i><?php echo e($user->age()); ?> years old</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->website): ?>
                    <div>
                        <i class="fa-solid fa-link mr-2 text-yellow-300/70"></i>
                        <a href="<?php echo e($user->website); ?>" target="_blank"
                           class="text-yellow-300 hover:underline truncate">
                            <?php echo e(parse_url($user->website, PHP_URL_HOST)); ?>

                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div><i class="fa-solid fa-calendar mr-2 text-yellow-300/70"></i>Joined <?php echo e($user->created_at->format('M Y')); ?></div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->interests && count($user->interests)): ?>
                <div class="mt-4 flex flex-wrap gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $user->interests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <span class="chip text-xs"><?php echo e($interest); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="card p-5">
            <h3 class="font-bold text-sm text-slate-400 uppercase tracking-wider mb-3">Stats</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent"><?php echo e($stats['activities_created']); ?></div>
                    <div class="text-xs text-slate-400 mt-0.5">Created</div>
                </div>
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent"><?php echo e($stats['activities_joined']); ?></div>
                    <div class="text-xs text-slate-400 mt-0.5">Joined</div>
                </div>
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent"><?php echo e($stats['friends']); ?></div>
                    <div class="text-xs text-slate-400 mt-0.5">Friends</div>
                </div>
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent"><?php echo e($stats['groups']); ?></div>
                    <div class="text-xs text-slate-400 mt-0.5">Groups</div>
                </div>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($friendsList->count()): ?>
        <div class="card p-5">
            <h3 class="font-bold mb-3">Friends <span class="text-slate-500 font-normal text-sm">(<?php echo e($friendsList->count()); ?>)</span></h3>
            <div class="grid grid-cols-4 gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $friendsList->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('profile.show', $f)); ?>" class="text-center group">
                    <img src="<?php echo e($f->avatarUrl()); ?>"
                         class="w-12 h-12 rounded-full mx-auto group-hover:ring-2 ring-yellow-300/50 transition">
                    <div class="text-xs mt-1 truncate text-slate-400"><?php echo e(explode(' ', $f->name)[0]); ?></div>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($friendsList->count() > 8): ?>
                <p class="text-xs text-slate-500 mt-2 text-center">+<?php echo e($friendsList->count() - 8); ?> more</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="lg:col-span-2 space-y-6">

        
        <div class="card p-5">
            <h3 class="font-bold mb-4 flex items-center justify-between">
                <span>
                    <i class="fa-solid fa-bolt mr-1 accent"></i>
                    Active Activities
                </span>
                <span class="text-slate-500 font-normal text-xs bg-slate-800 px-2.5 py-0.5 rounded-full"><?php echo e($activeActivities->count()); ?></span>
            </h3>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activeActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('activities.show', $a)); ?>"
                   class="flex items-center justify-between py-3 border-b border-slate-800 last:border-0 hover:pl-1 transition-all">
                    <div>
                        <div class="font-semibold text-sm flex items-center gap-1.5">
                            <?php echo e($a->title); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->status === 'pending_participants'): ?>
                                <span class="text-[9px] bg-blue-500/20 text-blue-400 px-1.5 py-0.5 rounded font-medium">Recruiting</span>
                            <?php elseif($a->status === 'active'): ?>
                                <span class="text-[9px] bg-green-500/20 text-green-400 px-1.5 py-0.5 rounded font-medium">Active</span>
                            <?php elseif($a->status === 'pending_confirmation'): ?>
                                <span class="text-[9px] bg-yellow-500/20 text-yellow-400 px-1.5 py-0.5 rounded font-medium">Voting</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            <i class="fa-solid fa-location-dot mr-1"></i><?php echo e(Str::limit($a->location, 35)); ?>

                            · <?php echo e($a->starts_at->format('d M, H:i')); ?>

                        </div>
                    </div>
                    <span class="chip text-xs" style="color:<?php echo e($a->category->color); ?>">
                        <i class="fa-solid <?php echo e($a->category->icon); ?>"></i><?php echo e($a->category->name); ?>

                    </span>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-slate-500 text-sm">No active activities.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="card p-5">
            <h3 class="font-bold mb-4 flex items-center justify-between">
                <span>
                    <i class="fa-solid fa-box-archive mr-1 accent"></i>
                    Archive & History
                </span>
                <span class="text-slate-500 font-normal text-xs bg-slate-800 px-2.5 py-0.5 rounded-full"><?php echo e($archiveActivities->count()); ?></span>
            </h3>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $archiveActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('activities.show', $a)); ?>"
                   class="flex items-center justify-between py-3 border-b border-slate-800 last:border-0 hover:pl-1 transition-all">
                    <div>
                        <div class="font-semibold text-sm flex items-center gap-1.5">
                            <?php echo e($a->title); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->status === 'auto_finalized'): ?>
                                <span class="text-[9px] bg-emerald-500/20 text-emerald-450 px-1.5 py-0.5 rounded font-bold">✓ Done</span>
                            <?php elseif($a->status === 'admin_review'): ?>
                                <span class="text-[9px] bg-orange-500/20 text-orange-450 px-1.5 py-0.5 rounded font-bold">👨‍⚖️ Review</span>
                            <?php elseif($a->status === 'expired'): ?>
                                <span class="text-[9px] bg-slate-700/40 text-slate-450 px-1.5 py-0.5 rounded font-medium">Expired</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            <i class="fa-solid fa-location-dot mr-1"></i><?php echo e(Str::limit($a->location, 35)); ?>

                            · <?php echo e($a->starts_at->format('d M Y')); ?>

                        </div>
                    </div>
                    <span class="chip text-xs" style="color:<?php echo e($a->category->color); ?>">
                        <i class="fa-solid <?php echo e($a->category->icon); ?>"></i><?php echo e($a->category->name); ?>

                    </span>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-slate-500 text-sm">No archived activities.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold">
                    <i class="fa-solid fa-images mr-1 accent"></i>
                    Photos
                    <span class="text-slate-500 font-normal text-sm">(<?php echo e($photos->count()); ?>)</span>
                </h3>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id === auth()->id()): ?>
                    <button onclick="document.getElementById('upload-modal').classList.remove('hidden')"
                            class="btn-outline px-3 py-1 rounded-full text-xs">
                        <i class="fa-solid fa-plus mr-1"></i>Add photos
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photos->isEmpty()): ?>
                <p class="text-slate-500 text-sm">No photos yet.</p>
            <?php else: ?>
                <div class="grid grid-cols-3 gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="relative group aspect-square">
                            <img src="<?php echo e($photo->url()); ?>"
                                class="w-full h-full object-cover rounded-xl cursor-pointer"
                                onclick="openLightbox('<?php echo e($photo->url()); ?>', '<?php echo e($photo->caption); ?>', '<?php echo e($photo->activity->title); ?>')">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id === auth()->id()): ?>
                                <form method="POST" action="<?php echo e(route('photos.destroy', $photo)); ?>"
                                    class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition"
                                    onsubmit="return confirm('Delete photo?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="w-6 h-6 bg-black/70 rounded-full text-white text-xs hover:bg-red-500 transition">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photo->caption): ?>
                                <div class="absolute bottom-0 inset-x-0 bg-black/60 text-xs text-white p-1.5 rounded-b-xl opacity-0 group-hover:opacity-100 transition truncate">
                                    <?php echo e($photo->caption); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id === auth()->id()): ?>
        <div id="upload-modal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
            <div class="card p-6 w-full max-w-md">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg">Add photos</h3>
                    <button onclick="document.getElementById('upload-modal').classList.add('hidden')"
                            class="text-slate-400 hover:text-white">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('photos.store')); ?>" enctype="multipart/form-data" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="text-sm text-slate-400">Activity</label>
                        <select name="activity_id" class="input mt-1" required>
                            <option value="">Select an activity...</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = auth()->user()->joinedActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($a->id); ?>"><?php echo e($a->title); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = auth()->user()->activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($a->id); ?>"><?php echo e($a->title); ?> (yours)</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-slate-400">Photos</label>
                        <input type="file" name="photos[]" accept="image/*" multiple required
                            class="mt-1 text-sm text-slate-400 w-full">
                    </div>
                    <div>
                        <label class="text-sm text-slate-400">Caption <span class="text-slate-600">(optional)</span></label>
                        <input class="input mt-1" name="caption" placeholder="What happened here?" maxlength="200">
                    </div>
                    <div class="flex gap-3">
                        <button class="btn-primary px-5 py-2 rounded-full font-semibold">Upload</button>
                        <button type="button"
                                onclick="document.getElementById('upload-modal').classList.add('hidden')"
                                class="btn-outline px-5 py-2 rounded-full">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <div id="lightbox" class="hidden fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4"
            onclick="document.getElementById('lightbox').classList.add('hidden')">
            <div class="max-w-3xl w-full text-center">
                <img id="lightbox-img" src="" class="max-h-[80vh] mx-auto rounded-xl object-contain">
                <div class="mt-3">
                    <p id="lightbox-caption" class="text-white text-sm"></p>
                    <p id="lightbox-activity" class="text-slate-400 text-xs mt-1"></p>
                </div>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->groups->count()): ?>
        <div class="card p-5">
            <h3 class="font-bold mb-4">
                <i class="fa-solid fa-users mr-1 accent"></i>
                Groups
                <span class="text-slate-500 font-normal text-sm">(<?php echo e($user->groups->count()); ?>)</span>
            </h3>
            <div class="grid sm:grid-cols-2 gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $user->groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('groups.show', $g)); ?>"
                   class="flex items-center gap-3 p-3 bg-slate-800/50 rounded-xl hover:bg-slate-800 transition">
                    <div class="w-10 h-10 rounded-lg bg-slate-700 flex items-center justify-center text-yellow-300">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-sm"><?php echo e($g->name); ?></div>
                        <div class="text-xs text-slate-500 capitalize"><?php echo e($g->pivot->role); ?></div>
                    </div>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</div>
<script>
        function openLightbox(url, caption, activity) {
            document.getElementById('lightbox-img').src = url;
            document.getElementById('lightbox-caption').textContent = caption || '';
            document.getElementById('lightbox-activity').textContent = activity ? '📍 ' + activity : '';
            document.getElementById('lightbox').classList.remove('hidden');
        }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/profile/show.blade.php ENDPATH**/ ?>