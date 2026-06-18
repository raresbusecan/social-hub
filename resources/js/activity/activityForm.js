// resources/js/components/activity-form.js

document.addEventListener("DOMContentLoaded", function() {
    // Verificăm dacă suntem pe o pagină care conține formularul nostru
    const formContainer = document.getElementById('activity-form-container');
    if (!formContainer) return;

    // Citim starea direct din containerul HTML definit în Blade
    const isEditMode = formContainer.dataset.isEdit === 'true';

    let selectedDate = "";
    let startHour = "18"; 
    let startMinute = "00";
    let endHour = "20";   
    let endMinute = "00";

    // Variabile globale interne pentru Hartă
    let map;
    let marker;
    let searchTimeout;

    // Inițializări la încărcarea paginii
    generateFixedHours();
    initMap();
    setupAutocomplete();

    const currentStart = document.getElementById('starts_at_hidden').value;
    const currentEnd = document.getElementById('ends_at_hidden').value;

    if (currentStart) {
        const parts = currentStart.split('T');
        selectedDate = parts[0];
        if(parts[1]) {
            const t = parts[1].substring(0, 5).split(':');
            startHour = t[0];
            startMinute = t[1] || "00";
        }
        if (currentEnd && currentEnd.includes('T')) {
            const tEnd = currentEnd.split('T')[1].substring(0, 5).split(':');
            endHour = tEnd[0];
            endMinute = tEnd[1] || "00";
        }

        const savedDateCard = document.querySelector(`.date-card[data-date="${selectedDate}"]`);
        if (savedDateCard) highlightDateCard(savedDateCard);
    } else {
        if (!isEditMode) {
            const firstCard = document.querySelector('.date-card');
            if (firstCard) {
                // Simulăm click-ul nativ pe prima zi disponibilă
                selectedDate = firstCard.dataset.date;
                highlightDateCard(firstCard);
                updateHiddenInputs();
            }
        }
    }

    // Evidențiem vizual stările inițiale
    highlightHour('start', startHour);
    highlightMinute('start', startMinute);
    highlightHour('end', endHour);
    highlightMinute('end', endMinute);
    
    const activeCategorySelect = document.getElementById('category_select');
    if (activeCategorySelect && activeCategorySelect.value) {
        const activeBtn = document.querySelector(`.category-btn[data-id="${activeCategorySelect.value}"]`);
        if (activeBtn) highlightBtn(activeBtn);
    }

    // ==========================================
    // LOGICĂ GENERARE TIMP FIX
    // ==========================================
    function generateFixedHours() {
        const startContainer = document.getElementById('start-hours-container');
        const endContainer = document.getElementById('end-hours-container');
        if (!startContainer || !endContainer) return;
        
        startContainer.innerHTML = '';
        endContainer.innerHTML = '';

        for (let h = 0; h < 24; h++) {
            let hourStr = String(h).padStart(2, '0');

            startContainer.innerHTML += `
                <button type="button" onclick="selectHour('start', '${hourStr}', this)" data-hour="${hourStr}"
                        class="hour-start-btn snap-center shrink-0 px-5 py-2 text-sm font-bold rounded-xl border border-slate-700 bg-slate-800/40 transition">
                    ${hourStr}:00
                </button>
            `;

            endContainer.innerHTML += `
                <button type="button" onclick="selectHour('end', '${hourStr}', this)" data-hour="${hourStr}"
                        class="hour-end-btn snap-center shrink-0 px-5 py-2 text-sm font-bold rounded-xl border border-slate-700 bg-slate-800/40 transition">
                    ${hourStr}:00
                </button>
            `;
        }
    }

    // ==========================================
    // LOGICĂ INTERFAȚĂ ȘI SELECȚIE
    // ==========================================
    window.selectDate = function(dateString, element) {
        selectedDate = dateString;
        highlightDateCard(element);
        updateHiddenInputs();
    }

    window.selectHour = function(type, hourStr, element) {
        if (type === 'start') {
            startHour = hourStr;
            highlightHour('start', hourStr);
            
            let autoEndHour = String((parseInt(hourStr) + 2) % 24).padStart(2, '0');
            endHour = autoEndHour;
            highlightHour('end', autoEndHour);
        } else {
            endHour = hourStr;
            highlightHour('end', hourStr);
        }
        updateHiddenInputs();
    }

    window.selectMinute = function(type, minStr, element) {
        if (type === 'start') {
            startMinute = minStr;
            highlightMinute('start', minStr);
            endMinute = minStr;
            highlightMinute('end', minStr);
        } else {
            endMinute = minStr;
            highlightMinute('end', minStr);
        }
        updateHiddenInputs();
    }

    window.selectCategory = function(id, btn) {
        document.getElementById('category_select').value = id;
        highlightBtn(btn);
        if (!isEditMode && document.getElementById('title_input').value.trim() !== "") {
            setTimeout(() => goToStep(2), 200);
        }
    }

    window.changeParticipants = function(amount) {
        const input = document.getElementById('max_participants');
        let val = parseInt(input.value) + amount;
        if(val >= 2 && val <= 500) input.value = val;
    }

    // ==========================================
    // LOGICĂ HIERARHIE STATU-URI (HIGHLIGHTS)
    // ==========================================
    function highlightHour(type, hourStr) {
        const className = type === 'start' ? '.hour-start-btn' : '.hour-end-btn';
        document.querySelectorAll(className).forEach(b => b.classList.remove('border-amber-400', 'bg-amber-400/10', 'text-amber-400'));
        
        const activeBtn = document.querySelector(`${className}[data-hour="${hourStr}"]`);
        if (activeBtn) {
            activeBtn.classList.add('border-amber-400', 'bg-amber-400/10', 'text-amber-400');
            activeBtn.parentNode.scrollTo({ left: activeBtn.offsetLeft - 120, behavior: 'smooth' });
        }
    }

    function highlightMinute(type, minStr) {
        const containerId = type === 'start' ? 'start-minutes-container' : 'end-minutes-container';
        const buttons = document.querySelectorAll(`#${containerId} button`);
        
        buttons.forEach(b => {
            b.classList.remove('border-amber-400', 'bg-amber-400/10', 'text-amber-400');
            if (b.innerText === `:${minStr}`) {
                b.classList.add('border-amber-400', 'bg-amber-400/10', 'text-amber-400');
            }
        });
    }

    function highlightBtn(selectedBtn) {
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('border-amber-400', 'bg-amber-400/10'));
        selectedBtn.classList.add('border-amber-400', 'bg-amber-400/10');
    }

    function highlightDateCard(selectedElement) {
        document.querySelectorAll('.date-card').forEach(c => c.classList.remove('border-amber-400', 'bg-amber-400/10'));
        selectedElement.classList.add('border-amber-400', 'bg-amber-400/10');
    }

    function updateHiddenInputs() {
        if (selectedDate) {
            document.getElementById('starts_at_hidden').value = `${selectedDate}T${startHour}:${startMinute}`;
            document.getElementById('ends_at_hidden').value = `${selectedDate}T${endHour}:${endMinute}`;
        }
    }

    // ==========================================
    // LOGICĂ INTEGRALĂ HARTĂ ȘI GEOLOCAȚIE
    // ==========================================
    function initMap() {
        const mapContainer = document.getElementById('map');
        if (!mapContainer) return;

        const savedLat = document.getElementById('latitude_hidden').value;
        const savedLng = document.getElementById('longitude_hidden').value;
        
        const defaultLat = savedLat ? parseFloat(savedLat) : 44.4396;
        const defaultLng = savedLng ? parseFloat(savedLng) : 26.0964;
        const defaultZoom = savedLat ? 16 : 13;

        map = L.map('map', { zoomControl: false }).setView([defaultLat, defaultLng], defaultZoom);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        }).addTo(map);

        L.control.zoom({ position: 'bottomright' }).addTo(map);
        marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        marker.on('dragend', function () {
            const position = marker.getLatLng();
            updateCoordinates(position.lat, position.lng);
            fetchAddressFromCoords(position.lat, position.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateCoordinates(e.latlng.lat, e.latlng.lng);
            fetchAddressFromCoords(e.latlng.lat, e.latlng.lng);
        });

        const observer = new MutationObserver(function() {
            if (document.getElementById('step-3') && !document.getElementById('step-3').classList.contains('hidden')) {
                setTimeout(() => { map.invalidateSize(); }, 200);
            }
        });
        observer.observe(document.getElementById('step-3'), { attributes: true, attributeFilter: ['class'] });
    }

    function setupAutocomplete() {
        const input = document.getElementById('location_input');
        const resultsContainer = document.getElementById('autocomplete-results');
        const loader = document.getElementById('search-loader');
        if (!input) return;

        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = input.value.trim();

            if (query.length < 3) {
                resultsContainer.classList.add('hidden');
                return;
            }

            loader.classList.remove('hidden');

            searchTimeout = setTimeout(() => {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=ro&limit=5`)
                    .then(res => res.json())
                    .then(data => {
                        loader.classList.add('hidden');
                        resultsContainer.innerHTML = '';

                        if (data.length === 0) {
                            resultsContainer.classList.add('hidden');
                            return;
                        }

                        resultsContainer.classList.remove('hidden');
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'p-3 text-sm text-slate-200 hover:bg-slate-700/50 cursor-pointer transition truncate';
                            div.innerText = item.display_name;
                            
                            div.addEventListener('click', function() {
                                input.value = item.display_name;
                                document.getElementById('location_hidden').value = item.display_name;
                                resultsContainer.classList.add('hidden');

                                const lat = parseFloat(item.lat);
                                const lng = parseFloat(item.lon);

                                updateCoordinates(lat, lng);
                                marker.setLatLng([lat, lng]);
                                map.setView([lat, lng], 16);
                            });

                            resultsContainer.appendChild(div);
                        });
                    })
                    .catch(() => loader.classList.add('hidden'));
            }, 400);
        });

        document.addEventListener('click', function(e) {
            if (e.target !== input && e.target !== resultsContainer) {
                resultsContainer.classList.add('hidden');
            }
        });
    }

    function updateCoordinates(lat, lng) {
        document.getElementById('latitude_hidden').value = lat;
        document.getElementById('longitude_hidden').value = lng;
    }

    function fetchAddressFromCoords(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    document.getElementById('location_input').value = data.display_name;
                    document.getElementById('location_hidden').value = data.display_name;
                }
            });
    }

    // ==========================================
    // LOGICĂ CAROUSEL / PAȘI (ACTUALIZATĂ LA 4 PAȘI)
    // ==========================================
    window.goToStep = function(step) {
        if (isEditMode) return;

        // Validare Pas 1 -> Pas 2 (Categorie & Titlu)
        if (step === 2) {
            const category = document.getElementById('category_select').value;
            const title = document.getElementById('title_input').value.trim();
            if (!category) { alert('Please select a category first.'); return; }
            if (!title) { alert('Please enter a title.'); return; }
        }
        
        // Validare Pas 2 -> Pas 3 (Dată & Ore)
        if (step === 3) {
            if (!selectedDate) { alert('Please select a date.'); return; }
            
            const startFull = `${startHour}:${startMinute}`;
            const endFull = `${endHour}:${endMinute}`;
            if (startFull >= endFull) {
                alert('The end time must be after the start time.');
                return;
            }
        }

        // Validare Pas 3 -> Pas 4 (Locație/Hartă)
        if (step === 4) {
            const loc = document.getElementById('location_input').value.trim();
            document.getElementById('location_hidden').value = loc;
            if (!loc) { alert('Please enter a location or drop a pin on the map.'); return; }
        }

        // Schimbarea vizibilității claselor CSS Tailwind
        document.querySelectorAll('.carousel-step').forEach(el => el.classList.add('hidden'));
        document.getElementById(`step-${step}`).classList.remove('hidden');

        // Sincronizare Header Progres
        const stepIndicator = document.getElementById('step-indicator');
        const progressBar = document.getElementById('progress-bar');
        if (stepIndicator && progressBar) {
            stepIndicator.innerText = `Step ${step} of 4`;
            const percents = { 1: 25, 2: 50, 3: 75, 4: 100 };
            progressBar.style.width = `${percents[step]}%`;
        }
    }
});