<div class="w-full text-slate-200">
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isEditMode): ?>
    <div class="mb-6">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-400 mb-2">
            <span>Step <?php echo e($currentStep); ?> of 4</span>
            <span>Progress</span>
        </div>
        <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
            <div class="bg-amber-400 h-full transition-all duration-300" style="width: <?php echo e($currentStep * 25); ?>%;"></div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form wire:submit.prevent="save" class="space-y-5">
        
        <!-- STEP 1: CATEGORY & TITLE -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEditMode || $currentStep === 1): ?>
        <div class="space-y-4">
            <div>
                <label class="text-sm block mb-2 font-medium text-slate-300">Category</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" 
                                wire:click="$set('category_id', <?php echo e($c->id); ?>)"
                                class="p-3 text-sm rounded-xl border text-left transition flex items-center gap-2 <?php echo e($category_id == $c->id ? 'border-amber-400 bg-amber-400/10 text-amber-400' : 'border-slate-700 bg-slate-800/40 text-slate-300 hover:border-amber-400/50'); ?>">
                            <span style="color: <?php echo e($c->color ?? '#FCD34D'); ?>"><i class="fa-solid <?php echo e($c->icon ?? 'fa-bolt'); ?>"></i></span>
                            <span class="truncate"><?php echo e($c->name); ?></span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-xs mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label class="text-sm block mb-1 font-medium text-slate-300">Title</label>
                <input class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-amber-400" 
                       wire:model="title" 
                       placeholder="e.g., Casual Football Match">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-xs mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isEditMode): ?>
                <div class="flex justify-end pt-4 border-t border-slate-800/40 mt-4">
                    <button type="button" wire:click="goToStep(2)" class="bg-amber-400 text-slate-900 px-6 py-2.5 rounded-full font-semibold hover:bg-amber-300 transition">Continue</button>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- STEP 2: DATE & TIME -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEditMode || $currentStep === 2): ?>
        <div class="space-y-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['time_error'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-3 rounded-xl text-sm"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div>
                <label class="text-sm block mb-2 font-medium text-slate-300">Select Date</label>
                <div class="flex overflow-x-auto gap-2 pb-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i <= 30; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $day = now()->addDays($i); $dayValue = $day->format('Y-m-d'); ?>
                        <button type="button" wire:click="$set('selectedDate', '<?php echo e($dayValue); ?>')"
                                class="shrink-0 min-w-[75px] p-3 rounded-xl border text-center transition flex flex-col items-center <?php echo e($selectedDate === $dayValue ? 'border-amber-400 bg-amber-400/10 text-amber-400' : 'border-slate-700 bg-slate-800/40 text-slate-400'); ?>">
                            <span class="text-xs font-medium"><?php echo e($day->isToday() ? 'Today' : ($day->isTomorrow() ? 'Tomorrow' : $day->format('D'))); ?></span>
                            <span class="text-lg font-bold mt-0.5"><?php echo e($day->format('j')); ?></span>
                            <span class="text-[10px] uppercase font-semibold mt-0.5"><?php echo e($day->format('M')); ?></span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div>
                <label class="text-sm block font-medium text-slate-300 mb-2">Starts At</label>
                <div class="flex overflow-x-auto gap-2 pb-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($h = 0; $h < 24; $h++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT); ?>
                        <button type="button" wire:click="$set('startHour', '<?php echo e($hourStr); ?>')" class="shrink-0 px-5 py-2 text-sm font-bold rounded-xl border transition <?php echo e($startHour === $hourStr ? 'border-amber-400 bg-amber-400/10 text-amber-400' : 'border-slate-700 bg-slate-800/40 text-slate-300'); ?>"><?php echo e($hourStr); ?>:00</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div>
                <label class="text-sm block font-medium text-slate-300 mb-2">Ends At</label>
                <div class="flex overflow-x-auto gap-2 pb-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($h = 0; $h < 24; $h++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT); ?>
                        <button type="button" wire:click="$set('endHour', '<?php echo e($hourStr); ?>')" class="shrink-0 px-5 py-2 text-sm font-bold rounded-xl border transition <?php echo e($endHour === $hourStr ? 'border-amber-400 bg-amber-400/10 text-amber-400' : 'border-slate-700 bg-slate-800/40 text-slate-300'); ?>"><?php echo e($hourStr); ?>:00</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isEditMode): ?>
                <div class="flex justify-between pt-4 border-t border-slate-800/40 mt-4">
                    <button type="button" wire:click="goToStep(1)" class="border border-slate-700 px-6 py-2.5 rounded-full font-semibold hover:bg-slate-800 transition">Back</button>
                    <button type="button" wire:click="goToStep(3)" class="bg-amber-400 text-slate-900 px-6 py-2.5 rounded-full font-semibold hover:bg-amber-300 transition">Continue</button>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- STEP 3: LOCATION -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEditMode || $currentStep === 3): ?>
        <div class="space-y-4">

            <!-- Search bar with locate button -->
            <div>
                <label class="text-sm block font-medium text-slate-300 mb-1">Location</label>
                <div class="relative">
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input 
                                id="location-search"
                                type="text"
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-amber-400" 
                                placeholder="Type a street or location..."
                                autocomplete="off"
                            >
                            <!-- Suggestions dropdown -->
                            <div id="location-suggestions" 
                                 class="hidden absolute left-0 right-0 top-full z-50 mt-1 max-h-60 overflow-y-auto bg-slate-900 border border-slate-700 rounded-xl shadow-xl">
                            </div>
                        </div>
                        <button 
                            type="button" 
                            id="locate-btn"
                            class="bg-slate-800 border border-slate-700 hover:border-amber-400 hover:text-amber-400 px-4 rounded-xl text-slate-300 transition flex items-center justify-center gap-1.5 shrink-0"
                            title="Detectează locația mea"
                        >
                            <i class="fa-solid fa-location-crosshairs text-sm"></i>
                            <span class="hidden sm:inline text-xs font-semibold">Locate</span>
                        </button>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-xs mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Map container — wire:ignore prevents Livewire from touching it -->
            <div id="activity-map" wire:ignore class="w-full h-64 rounded-xl border border-slate-700 bg-slate-900/50 z-10"></div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isEditMode): ?>
                <div class="flex justify-between pt-4 border-t border-slate-800/40 mt-4">
                    <button type="button" wire:click="goToStep(2)" class="border border-slate-700 px-6 py-2.5 rounded-full font-semibold hover:bg-slate-800 transition">Back</button>
                    <button type="button" wire:click="goToStep(4)" class="bg-amber-400 text-slate-900 px-6 py-2.5 rounded-full font-semibold hover:bg-amber-300 transition">Continue</button>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- STEP 4: PARTICIPANTS & DESCRIPTION -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEditMode || $currentStep === 4): ?>
        <div class="space-y-4">
            <div>
                <label class="text-sm block mb-2 font-medium text-slate-300">Max participants</label>
                <div class="flex items-center bg-slate-800 border border-slate-700 rounded-xl p-1 w-36">
                    <button type="button" wire:click="changeParticipants(-1)" class="w-10 h-10 font-bold text-slate-400 hover:text-white rounded-lg">-</button>
                    <span class="w-14 text-center font-bold text-white"><?php echo e($maxParticipants); ?></span>
                    <button type="button" wire:click="changeParticipants(1)" class="w-10 h-10 font-bold text-slate-400 hover:text-white rounded-lg">+</button>
                </div>
            </div>

            <div>
                <label class="text-sm block mb-1 font-medium text-slate-300">Description</label>
                <textarea class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-amber-400" 
                          wire:model="description" 
                          rows="4" 
                          placeholder="Description..."></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-xs mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="flex justify-between pt-4 border-t border-slate-800/40 mt-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isEditMode): ?>
                    <button type="button" wire:click="goToStep(3)" class="border border-slate-700 px-6 py-2.5 rounded-full font-semibold hover:bg-slate-800 transition">Back</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <button type="submit" class="bg-amber-400 text-slate-900 px-6 py-2.5 rounded-full font-semibold hover:bg-amber-300 transition">
                    <?php echo e($isEditMode ? 'Update Activity 💾' : 'Publish Activity 🚀'); ?>

                </button>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </form>

        <?php
        $__scriptKey = '2015931836-0';
        ob_start();
    ?>
    <script>
    (function() {
        // State pentru hartă
        let mapInstance = null;
        let mapMarker = null;
        let searchDebounceTimer = null;

        // Funcție principală de inițializare hartă
        function initMap() {
            const mapEl = document.getElementById('activity-map');
            if (!mapEl) return;
            if (mapInstance) {
                // Dacă harta există deja, doar refresh size
                setTimeout(() => mapInstance.invalidateSize(), 100);
                return;
            }

            const initLat = <?php echo \Illuminate\Support\Js::from($latitude)->toHtml() ?> || 44.4396;
            const initLng = <?php echo \Illuminate\Support\Js::from($longitude)->toHtml() ?> || 26.0964;

            mapInstance = L.map('activity-map', { 
                zoomControl: true,
                attributionControl: true 
            }).setView([initLat, initLng], 14);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(mapInstance);

            mapMarker = L.marker([initLat, initLng], { draggable: true }).addTo(mapInstance);

            // La drag marker
            mapMarker.on('dragend', function() {
                const pos = mapMarker.getLatLng();
                updateWireCoords(pos.lat, pos.lng);
                reverseGeocode(pos.lat, pos.lng);
            });

            // La click pe hartă
            mapInstance.on('click', function(e) {
                mapMarker.setLatLng(e.latlng);
                updateWireCoords(e.latlng.lat, e.latlng.lng);
                reverseGeocode(e.latlng.lat, e.latlng.lng);
            });

            // Dacă nu avem locație salvată, detectăm automat
            if (!<?php echo \Illuminate\Support\Js::from($latitude)->toHtml() ?> && !<?php echo \Illuminate\Support\Js::from($longitude)->toHtml() ?>) {
                detectMyLocation();
            }

            // Atașăm search și locate button
            setupSearch();
        }

        // Trimite coordonatele spre Livewire
        function updateWireCoords(lat, lng) {
            window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('latitude', lat);
            window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('longitude', lng);
        }

        // Actualizare text location spre Livewire
        function updateWireLocation(text) {
            window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('location', text);
            const searchEl = document.getElementById('location-search');
            if (searchEl) searchEl.value = text;
        }

        // Geolocalizare browser
        function detectMyLocation() {
            if (!navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    updateWireCoords(lat, lng);
                    if (mapInstance && mapMarker) {
                        mapInstance.setView([lat, lng], 15);
                        mapMarker.setLatLng([lat, lng]);
                    }
                    reverseGeocode(lat, lng);
                },
                function(err) {
                    console.warn('Geolocation denied:', err.message);
                },
                { timeout: 8000 }
            );
        }

        // Nominatim reverse geocode
        async function reverseGeocode(lat, lng) {
            try {
                const res = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=ro,en`,
                    { headers: { 'User-Agent': 'Activitio/1.0' } }
                );
                const data = await res.json();
                if (data && data.display_name) {
                    updateWireLocation(data.display_name);
                }
            } catch(e) { /* silent */ }
        }

        // Nominatim search autocomplete
        async function searchNominatim(query) {
            if (!query || query.length < 3) {
                hideSuggestions();
                return;
            }
            try {
                const res = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5&accept-language=ro,en`,
                    { headers: { 'User-Agent': 'Activitio/1.0' } }
                );
                const results = await res.json();
                showSuggestions(results);
            } catch(e) { hideSuggestions(); }
        }

        function showSuggestions(results) {
            const container = document.getElementById('location-suggestions');
            if (!container) return;
            if (!results || results.length === 0) {
                container.classList.add('hidden');
                return;
            }
            container.innerHTML = results.map(item => `
                <button type="button" 
                    class="w-full px-4 py-3 text-left text-sm text-slate-200 hover:bg-slate-700 hover:text-white transition flex items-start gap-2.5 border-b border-slate-700/50 last:border-0"
                    data-lat="${item.lat}" data-lon="${item.lon}" data-name="${item.display_name.replace(/"/g, '&quot;')}">
                    <i class="fa-solid fa-location-dot mt-0.5 text-amber-400/80 shrink-0"></i>
                    <span class="line-clamp-2">${item.display_name}</span>
                </button>
            `).join('');
            container.classList.remove('hidden');

            // Click pe sugestie
            container.querySelectorAll('button').forEach(btn => {
                btn.addEventListener('mousedown', function(e) {
                    e.preventDefault();
                    const lat = parseFloat(this.dataset.lat);
                    const lng = parseFloat(this.dataset.lon);
                    const name = this.dataset.name;
                    updateWireLocation(name);
                    updateWireCoords(lat, lng);
                    if (mapInstance && mapMarker) {
                        mapInstance.setView([lat, lng], 16);
                        mapMarker.setLatLng([lat, lng]);
                    }
                    hideSuggestions();
                });
            });
        }

        function hideSuggestions() {
            const container = document.getElementById('location-suggestions');
            if (container) container.classList.add('hidden');
        }

        function setupSearch() {
            const searchEl = document.getElementById('location-search');
            const locateBtn = document.getElementById('locate-btn');

            if (searchEl) {
                // Populează inputul cu valoarea curentă
                searchEl.value = <?php echo \Illuminate\Support\Js::from($location)->toHtml() ?> || '';

                searchEl.addEventListener('input', function() {
                    const val = this.value;
                    clearTimeout(searchDebounceTimer);
                    searchDebounceTimer = setTimeout(() => searchNominatim(val), 350);
                });

                searchEl.addEventListener('blur', function() {
                    // Actualizăm location spre Livewire la blur
                    setTimeout(hideSuggestions, 200);
                    window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('location', this.value);
                });
            }

            if (locateBtn) {
                locateBtn.addEventListener('click', detectMyLocation);
            }
        }

        // Inițializăm harta când Livewire a terminat render-ul
        // Folosim Livewire.hook pentru a prinde momentul corect
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('morph.updated', ({ component, el }) => {
                setTimeout(initMap, 50);
            });
        });

        // Prima inițializare la încărcarea scriptului
        setTimeout(initMap, 100);

    })();
    </script>
        <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>
</div><?php /**PATH C:\dev\LaravelProject\aXo-SocialHUB\social-hub\resources\views/livewire/activity-form.blade.php ENDPATH**/ ?>