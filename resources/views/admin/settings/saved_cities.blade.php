@extends('admin.layouts.main')

@section('title', 'Location Boundary')

@push('head')
    <style>
        #savedCityMap {
            width: 100%;
            height: 480px;
            border: 1px solid #e6e6e6;
            border-radius: 8px;
        }

        .controls {
            margin-top: 12px;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        /* Ensure spacing between action elements (forms/buttons) in saved cities list */
        .saved-city-actions>* {
            margin-left: 8px;
        }

        .saved-city-actions>*:first-child {
            margin-left: 0;
        }

        .modal .modal-header {
            position: relative;
            z-index: 1060;
        }
    </style>

@endpush

@section('content')
    @can('saved_city.view')
        <div class="container-fluid">
            <h1 class="h3 mb-3">Location Boundary (Saved Cities)</h1>
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div> @endif

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="saveCityForm" method="POST" action="{{ route('admin.settings.saved-cities.store') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="cityInput">Search City (Google Places)</label>
                                    <input id="cityInput" name="name" class="form-control" placeholder="Type city name">
                                </div>
                                <input type="hidden" name="place_id" id="placeIdInput">
                                <input type="hidden" name="country" id="countryInput">
                                <div class="controls">
                                    @can('saved_city.create')
                                        <button type="submit" class="btn btn-primary">Save City</button>
                                    @endcan
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        Geometry is not persisted automatically — use <strong>Backfill geom</strong> or
                                        <strong>Pick OSM Relation</strong> to import the polygon.
                                    </small>
                                </div>
                            </form>
                            <hr>
                            <h5>Saved Cities</h5>
                            <ul class="list-group" id="savedCitiesList">
                                @foreach($cities as $c)
                                    <li class="list-group-item d-flex align-items-center justify-content-between"
                                        data-bbox="{{ htmlspecialchars(json_encode($c->bbox)) }}" data-city-id="{{ $c->id }}">
                                        <div>
                                            <strong>{{ $c->name }}</strong>
                                            @if($c->geom)
                                                <span class="badge badge-success ml-2">Has geom</span>
                                            @else
                                                <span class="badge badge-secondary ml-2">No geom</span>
                                            @endif
                                        </div>
                                        <div class="d-flex gap-2 saved-city-actions">
                                            @can('saved_city.create')
                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    onclick="openRelationsModal({{ $c->id }}, '{{ addslashes($c->name) }}')">Pick OSM
                                                    Relation</button>
                                                <form method="POST" action="{{ route('admin.settings.saved-cities.backfill', $c->id) }}"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">Backfill geom</button>
                                                </form>
                                            @endcan
                                            @can('saved_city.delete')
                                                <form method="POST" action="{{ route('admin.settings.saved-cities.destroy', $c->id) }}"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Delete saved city & boundary for {{ addslashes($c->name) }}? This cannot be undone.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div id="savedCityMap"></div>
                </div>
            </div>
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection

@push('scripts')
    <script>
        let cityAutocomplete;
        const SAVED_CITIES_CSRF = '{{ csrf_token() }}';
        let currentModalCityId = null;
        function initSavedCityPage() {
            try {
                const input = document.getElementById('cityInput');
                cityAutocomplete = new google.maps.places.Autocomplete(input, { types: ['(cities)'], fields: ['place_id', 'name', 'geometry'] });
                cityAutocomplete.addListener('place_changed', function () {
                    const p = cityAutocomplete.getPlace();
                    if (!p || !p.geometry) return;
                    document.getElementById('placeIdInput').value = p.place_id || '';
                });
            } catch (e) { console.warn('Places init failed', e); }
            // list click to view bbox
            document.querySelectorAll('#savedCitiesList li').forEach(li => {
                li.addEventListener('click', function () {
                    try {
                        const raw = this.getAttribute('data-bbox');
                        if (!raw) return;
                        const obj = JSON.parse(raw);
                        if (obj && obj.sw && obj.ne) {
                            const bounds = {
                                sw: obj.sw,
                                ne: obj.ne
                            };
                            // fit via Google if available
                            if (typeof google !== 'undefined' && window.savedCityMap && window.savedCityMap.map) {
                                const gBounds = new google.maps.LatLngBounds(
                                    new google.maps.LatLng(bounds.sw.lat, bounds.sw.lng),
                                    new google.maps.LatLng(bounds.ne.lat, bounds.ne.lng)
                                );
                                window.savedCityMap.map.fitBounds(gBounds);
                            } else if (window.leafletMap) {
                                window.leafletMap.fitBounds([[bounds.sw.lat, bounds.sw.lng], [bounds.ne.lat, bounds.ne.lng]]);
                            }
                        }
                    } catch (e) { }
                });
            });
        }
        window.initSavedCityPage = initSavedCityPage;
    </script>
    <!-- bulk backfill button removed per admin preference -->

    <!-- OSM Relations Modal -->
    <div class="modal fade" id="osmRelationsModal" tabindex="-1" aria-labelledby="osmRelationsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="osmRelationsModalLabel">Select OSM Relation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div id="osmRelationsList" class="list-group"></div>
                            <div id="osmRelationsLoading" style="display:none;">Loading...</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function openRelationsModal(cityId, cityName) {
            currentModalCityId = cityId;
            const modalTitle = document.getElementById('osmRelationsModalLabel');
            modalTitle.textContent = 'Select OSM Relation for ' + cityName;
            const list = document.getElementById('osmRelationsList');
            list.innerHTML = '';
            const loadingEl = document.getElementById('osmRelationsLoading');
            loadingEl.innerHTML = '<div class="text-center py-4"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';
            loadingEl.style.display = 'block';
            // show modal immediately with loader for better UX
            getRelationsModalInstance().show();
            // fetch candidates
            try {
                const resp = await fetch(`/admin/settings/saved-cities/${cityId}/relations`, { credentials: 'same-origin' });
                const json = await resp.json();
                loadingEl.style.display = 'none';
                loadingEl.innerHTML = '';
                if (!resp.ok) {
                    list.innerHTML = `<div class="alert alert-danger">Failed to fetch candidates: ${json.error || resp.statusText}</div>`;
                    return;
                }
                const cands = json.candidates || [];
                if (cands.length === 0) {
                    list.innerHTML = '<div class="alert alert-warning">No candidates found.</div>';
                    getRelationsModalInstance().show();
                    return;
                }
                for (const c of cands) {
                    const item = document.createElement('div');
                    item.className = 'list-group-item d-flex justify-content-between align-items-start';
                    const left = document.createElement('div');
                    left.innerHTML = `<div>
                                                <div><strong>${escapeHtml(c.display_name)}</strong></div>
                                                <div class="small text-muted">${escapeHtml((c.class || '') + ' / ' + (c.type || ''))}</div>
                                          </div>`;
                    const right = document.createElement('div');
                    const importBtn = document.createElement('button');
                    importBtn.className = 'btn btn-sm btn-primary';
                    importBtn.textContent = 'Import';
                    importBtn.onclick = () => importRelation(c.osm_id, cityId, importBtn);
                    right.appendChild(importBtn);
                    item.appendChild(left);
                    item.appendChild(right);
                    list.appendChild(item);
                }
                getRelationsModalInstance().show();
            } catch (e) {
                const loadingEl = document.getElementById('osmRelationsLoading');
                loadingEl.style.display = 'none';
                loadingEl.innerHTML = '';
                list.innerHTML = `<div class="alert alert-danger">Exception: ${e.message}</div>`;
                return;
            }
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>"']/g, function (m) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m]; });
        }

        async function importRelation(osmId, cityId, btn) {
            if (!confirm('Import geometry for relation ' + osmId + ' ?')) return;
            btn.disabled = true;
            const url = `/admin/settings/saved-cities/${cityId}/import-relation`;
            try {
                const resp = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': SAVED_CITIES_CSRF,
                    },
                    body: JSON.stringify({ osm_id: osmId }),
                    credentials: 'same-origin'
                });
                const json = await resp.json();
                if (!resp.ok) {
                    alert('Failed: ' + (json.error || resp.statusText));
                    btn.disabled = false;
                    return;
                }
                // success: update UI badge for city in list
                const li = document.querySelector(`#savedCitiesList li[data-bbox]`); // fallback
                // find by id using data attribute (avoid onclick string selectors)
                const targetLi = document.querySelector(`#savedCitiesList li[data-city-id=\"${cityId}\"]`);
                if (targetLi) {
                    const badge = targetLi.querySelector('.badge');
                    if (badge) {
                        badge.classList.remove('badge-secondary');
                        badge.classList.add('badge-success');
                        badge.textContent = 'Has geom';
                    }
                    // update data-bbox if returned
                    if (json.bbox) {
                        targetLi.setAttribute('data-bbox', JSON.stringify(json.bbox));
                    }
                }
                // close modal (support Bootstrap 5, Bootstrap 4 via jQuery, or fallback)
                (function closeRelationsModal() {
                    const modalEl = document.getElementById('osmRelationsModal');
                    try {
                        if (window.bootstrap && bootstrap.Modal && typeof bootstrap.Modal.getInstance === 'function') {
                            const inst = bootstrap.Modal.getInstance(modalEl);
                            if (inst) inst.hide();
                            return;
                        }
                    } catch (e) { }
                    try {
                        if (window.jQuery) {
                            $(modalEl).modal('hide');
                            return;
                        }
                    } catch (e) { }
                    // Fallback: hide modal element and remove any backdrop
                    try {
                        modalEl.classList.remove('show');
                        modalEl.style.display = 'none';
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        backdrops.forEach(b => b.parentNode && b.parentNode.removeChild(b));
                    } catch (e) { }
                })();
                alert(json.msg || 'Imported successfully');
            } catch (e) {
                alert('Exception: ' + e.message);
                btn.disabled = false;
            }
        }

        // Modal instance getter for consistent show/hide (Bootstrap 5, Bootstrap 4 jQuery fallback, or DOM fallback)
        function getRelationsModalInstance() {
            const modalEl = document.getElementById('osmRelationsModal');
            if (!modalEl) return { show() { }, hide() { } };
            if (window._relationsModalInstance) return window._relationsModalInstance;
            if (window.bootstrap && bootstrap.Modal) {
                window._relationsModalInstance = new bootstrap.Modal(modalEl, {});
            } else if (window.jQuery) {
                window._relationsModalInstance = {
                    show() { $(modalEl).modal('show'); },
                    hide() { $(modalEl).modal('hide'); }
                };
            } else {
                window._relationsModalInstance = {
                    show() { modalEl.classList.add('show'); modalEl.style.display = 'block'; document.body.classList.add('modal-open'); },
                    hide() { modalEl.classList.remove('show'); modalEl.style.display = 'none'; document.body.classList.remove('modal-open'); const backdrops = document.querySelectorAll('.modal-backdrop'); backdrops.forEach(b => b.remove()); }
                };
            }
            return window._relationsModalInstance;
        }
        // Expose functions to global scope for inline onclick handlers
        try {
            window.openRelationsModal = openRelationsModal;
            window.importRelation = importRelation;
        } catch (e) { }
        // Provide a global modal closer/fallback and handlers to ensure map renders after modal shown
        window.closeOsmRelationsModal = function () {
            const modalEl = document.getElementById('osmRelationsModal');
            try {
                if (window.bootstrap && bootstrap.Modal && typeof bootstrap.Modal.getInstance === 'function') {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                    return;
                }
            } catch (e) { }
            try {
                if (window.jQuery) {
                    $(modalEl).modal('hide');
                    return;
                }
            } catch (e) { }
            try {
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(b => b.parentNode && b.parentNode.removeChild(b));
            } catch (e) { }
        };

        (function attachModalHandlers() {
            const modalEl = document.getElementById('osmRelationsModal');
            if (!modalEl) return;
            // Ensure map invalidates sizes when modal is shown
            modalEl.addEventListener('shown.bs.modal', function () {
                ensurePreviewMap().then(() => {
                    try {
                        if (_previewMap) {
                            _previewMap.invalidateSize();
                            if (_previewLayer && typeof _previewLayer.getBounds === 'function') {
                                _previewMap.fitBounds(_previewLayer.getBounds());
                            }
                        }
                    } catch (e) { }
                }).catch(() => { });
            });
            // Remove preview map instance when modal is hidden to avoid duplicates/overlay issues
            modalEl.addEventListener('hidden.bs.modal', function () {
                try {
                    if (_previewMap) {
                        try { _previewMap.remove(); } catch (_) { }
                        _previewMap = null;
                        _previewLayer = null;
                    }
                } catch (e) { }
            });
            // Fallback: if bootstrap not available, listen for clicks on close buttons to call fallback
            // Always attach close handlers to close buttons to ensure modal hides
            const closeBtns = modalEl.querySelectorAll('[data-bs-dismiss="modal"], .btn-close, button[data-dismiss="modal"]');
            closeBtns.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    try {
                        const inst = getRelationsModalInstance();
                        if (inst && typeof inst.hide === 'function') inst.hide();
                    } catch (err) { }
                });
            });
            // Clicking on backdrop (modal element itself) should close modal
            modalEl.addEventListener('click', function (e) {
                if (e.target === modalEl) {
                    try {
                        const inst = getRelationsModalInstance();
                        if (inst && typeof inst.hide === 'function') inst.hide();
                    } catch (err) { }
                }
            });
            // ESC key should close modal
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' || e.key === 'Esc') {
                    // only if modal is shown
                    if (modalEl.classList && modalEl.classList.contains('show')) {
                        try {
                            const inst = getRelationsModalInstance();
                            if (inst && typeof inst.hide === 'function') inst.hide();
                        } catch (err) { }
                    }
                }
            });
        })();
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initSavedCityPage&loading=async"></script>
@endpush