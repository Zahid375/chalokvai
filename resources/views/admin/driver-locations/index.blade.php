@extends('admin.layouts.main')

@section('title', 'Driver Locations')

@section('content')
    @can('driver_location.view')
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Driver Locations</h1>
                    <div class="text-muted small">Manage preferred work locations for drivers</div>
                </div>
                @can('driver_location.create')
                    <button type="button" class="btn btn-primary d-inline-flex align-items-center px-4 py-2" id="addLocationBtn"
                        style="border-radius:12px;font-weight:600;">
                        <i class="fas fa-plus mr-2"></i> Add Location
                    </button>
                @endcan
                <!-- Add Location Modal -->
                <div class="modal fade" id="addLocationModal" tabindex="-1" aria-labelledby="addLocationModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius:16px;">
                            <div class="modal-header" style="border:none;">
                                <h5 class="modal-title fw-bold" id="addLocationModalLabel">Add Location Preference</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="addLocationForm" autocomplete="off">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="driverSelect" class="fw-semibold">Select Driver</label>
                                        <select id="driverSelect" name="driver_id" class="form-control" required
                                            style="width:100%">
                                            <option value="">Choose a driver</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="fromLocationInput" class="fw-semibold">From Location</label>
                                        <input type="text" id="fromLocationInput" name="from_location" class="form-control"
                                            placeholder="Enter from location" required>
                                        <input type="hidden" id="fromLocationInput_lat" name="from_lat">
                                        <input type="hidden" id="fromLocationInput_lng" name="from_lng">
                                        <input type="hidden" id="fromLocationInput_place_id" name="from_place_id">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="toLocationInput" class="fw-semibold">To Location</label>
                                        <input type="text" id="toLocationInput" name="to_location" class="form-control"
                                            placeholder="Enter to location" required>
                                        <input type="hidden" id="toLocationInput_lat" name="to_lat">
                                        <input type="hidden" id="toLocationInput_lng" name="to_lng">
                                        <input type="hidden" id="toLocationInput_place_id" name="to_place_id">
                                    </div>
                                    <div class="form-group mb-4">
                                        <label for="prioritySelect" class="fw-semibold">Priority</label>
                                        <select id="prioritySelect" name="priority" class="form-control" required>
                                            <option value="High">High Priority</option>
                                            <option value="Medium" selected>Medium Priority</option>
                                            <option value="Low">Low Priority</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100"
                                        style="border-radius:12px;font-weight:700;">Save Location</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @push('scripts')
                    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                    <script>
                        $(function () {
                            // Show Add modal
                            $('#addLocationBtn').on('click', function () {
                                $('#addLocationModal').modal('show');
                                // Fetch active drivers for dropdown
                                $.getJSON("{{ route('admin.driver-locations.active-drivers') }}", function (data) {
                                    var $select = $('#driverSelect');
                                    $select.empty().append('<option value="">Choose a driver</option>');
                                    data.forEach(function (d) {
                                        $select.append('<option value="' + d.id + '">' + d.name +
                                            '</option>');
                                    });
                                    $select.select2({
                                        theme: 'bootstrap4',
                                        dropdownParent: $('#addLocationModal'),
                                        width: '100%',
                                        placeholder: 'Choose a driver'
                                    });
                                });
                            });

                            // Handle add form submit
                            $('#addLocationForm').on('submit', function (e) {
                                e.preventDefault();
                                var $form = $(this);
                                var data = $form.serialize();
                                $.ajax({
                                    url: "{{ route('admin.driver-locations.store') }}",
                                    method: 'POST',
                                    data: data,
                                    headers: {
                                        'X-CSRF-TOKEN': $('input[name="_token"]').val() || $(
                                            'meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (res) {
                                        if (res.success) {
                                            $('#addLocationModal').modal('hide');
                                            window.location.reload();
                                        }
                                    },
                                    error: function (xhr) {
                                        alert('Failed to save. Please check your input.');
                                    }
                                });
                            });

                            // Show Edit modal
                            $('.edit-location-btn').on('click', function (e) {
                                e.preventDefault();
                                var id = $(this).data('id');
                                var driver_id = $(this).data('driver_id');
                                var from_location = $(this).data('from_location');
                                var to_location = $(this).data('to_location');
                                var priority = $(this).data('priority');
                                $('#editLocationId').val(id);
                                $('#editFromLocationInput').val(from_location);
                                $('#editToLocationInput').val(to_location);
                                $('#editPrioritySelect').val(priority);
                                // Fetch drivers for dropdown
                                $.getJSON("{{ route('admin.driver-locations.active-drivers') }}", function (data) {
                                    var $select = $('#editDriverSelect');
                                    $select.empty().append('<option value="">Choose a driver</option>');
                                    data.forEach(function (d) {
                                        $select.append('<option value="' + d.id + '"' + (d.id == driver_id ?
                                            ' selected' : '') + '>' + d.name + '</option>');
                                    });
                                    $select.val(driver_id).trigger('change');
                                    $select.select2({
                                        theme: 'bootstrap4',
                                        dropdownParent: $('#editLocationModal'),
                                        width: '100%',
                                        placeholder: 'Choose a driver'
                                    });
                                });
                                $('#editLocationModal').modal('show');
                            });

                            // Handle edit form submit
                            $('#editLocationForm').on('submit', function (e) {
                                e.preventDefault();
                                var id = $('#editLocationId').val();
                                var data = $(this).serialize();
                                $.ajax({
                                    url: '/admin/driver-locations/' + id,
                                    method: 'POST',
                                    data: data,
                                    headers: {
                                        'X-CSRF-TOKEN': $('input[name="_token"]').val() || $(
                                            'meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (res) {
                                        if (res.success) {
                                            $('#editLocationModal').modal('hide');
                                            window.location.reload();
                                        }
                                    },
                                    error: function (xhr) {
                                        alert('Failed to update. Please check your input.');
                                    }
                                });
                            });

                            // Handle delete
                            $('.delete-location-btn').on('click', function (e) {
                                e.preventDefault();
                                if (!confirm('Are you sure you want to delete this location?')) return;
                                var id = $(this).data('id');
                                $.ajax({
                                    url: '/admin/driver-locations/' + id,
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (res) {
                                        if (res.success) {
                                            window.location.reload();
                                        }
                                    },
                                    error: function (xhr) {
                                        alert('Failed to delete.');
                                    }
                                });
                            });
                        });
                    </script>
                @endpush
            </div>
            <div class="card shadow-sm" style="border-radius:18px;">
                <div class="card-body p-4">
                    <h2 class="mb-4 h4 font-weight-bold" style="color:#181a20;">Location Preferences</h2>
                    <div>
                        @foreach ($locations as $loc)
                            <div class="location-pref-row d-flex align-items-center justify-content-between mb-3"
                                style="background:#fff;border-radius:14px;border:1.5px solid #e5e7eb;padding:16px 20px;min-height:56px;box-shadow:none;">
                                <div class="d-flex align-items-center">
                                    <span class="mr-4 text-primary" style="font-size:1.5rem;">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                    <div>
                                        <div class="mb-1 font-weight-bold" style="font-size:1.05rem;color:#181a20;">
                                            {{ $loc->from_location }} - {{ $loc->to_location }}
                                        </div>
                                        <div class="text-muted small">{{ $loc->driver->name ?? '' }}</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center" style="gap:2.2rem;">
                                    <span class="badge px-3 py-2"
                                        style="border-radius:22px;background:{{ $loc->priority === 'High' ? '#e0f7fa' : ($loc->priority === 'Medium' ? '#ede7f6' : '#fffbe7') }};color:{{ $loc->priority === 'High' ? '#00bcd4' : ($loc->priority === 'Medium' ? '#5e35b1' : '#bfa100') }};font-weight:600;">
                                        {{ $loc->priority }} Priority
                                    </span>
                                    @can('driver_location.edit')
                                        <a href="#" class="text-dark mr-2 edit-location-btn" data-id="{{ $loc->id }}"
                                            data-driver_id="{{ $loc->driver_id }}" data-from_location="{{ $loc->from_location }}"
                                            data-to_location="{{ $loc->to_location }}" data-priority="{{ $loc->priority }}"><i
                                                class="fas fa-edit"></i></a>
                                    @endcan
                                    @can('driver_location.delete')
                                        <a href="#" class="text-danger delete-location-btn" data-id="{{ $loc->id }}"><i
                                                class="fas fa-trash-alt"></i></a>
                                    @endcan
                                    <!-- Edit Location Modal -->
                                    <div class="modal fade" id="editLocationModal" tabindex="-1"
                                        aria-labelledby="editLocationModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius:16px;">
                                                <div class="modal-header" style="border:none;">
                                                    <h5 class="modal-title fw-bold" id="editLocationModalLabel">Edit Location
                                                        Preference</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="editLocationForm" autocomplete="off">
                                                        @csrf
                                                        <input type="hidden" id="editLocationId" name="id">
                                                        <div class="form-group mb-3">
                                                            <label for="editDriverSelect" class="fw-semibold">Select
                                                                Driver</label>
                                                            <select id="editDriverSelect" name="driver_id" class="form-control"
                                                                required style="width:100%">
                                                                <option value="">Choose a driver</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group mb-3">
                                                            <label for="editFromLocationInput" class="fw-semibold">From
                                                                Location</label>
                                                            <input type="text" id="editFromLocationInput" name="from_location"
                                                                class="form-control" placeholder="Enter from location" required>
                                                            <input type="hidden" id="editFromLocationInput_lat" name="from_lat">
                                                            <input type="hidden" id="editFromLocationInput_lng" name="from_lng">
                                                            <input type="hidden" id="editFromLocationInput_place_id"
                                                                name="from_place_id">
                                                        </div>
                                                        <div class="form-group mb-3">
                                                            <label for="editToLocationInput" class="fw-semibold">To
                                                                Location</label>
                                                            <input type="text" id="editToLocationInput" name="to_location"
                                                                class="form-control" placeholder="Enter to location" required>
                                                            <input type="hidden" id="editToLocationInput_lat" name="to_lat">
                                                            <input type="hidden" id="editToLocationInput_lng" name="to_lng">
                                                            <input type="hidden" id="editToLocationInput_place_id"
                                                                name="to_place_id">
                                                        </div>
                                                        <div class="form-group mb-4">
                                                            <label for="editPrioritySelect" class="fw-semibold">Priority</label>
                                                            <select id="editPrioritySelect" name="priority" class="form-control"
                                                                required>
                                                                <option value="High">High Priority</option>
                                                                <option value="Medium">Medium Priority</option>
                                                                <option value="Low">Low Priority</option>
                                                            </select>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary w-100"
                                                            style="border-radius:12px;font-weight:700;">Update
                                                            Location</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @push('styles')
                <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.3/dist/select2-bootstrap4.min.css"
                    rel="stylesheet" />
                <style>
                    .location-pref-row:not(:last-child) {
                        margin-bottom: 1.5rem !important;
                    }

                    .location-pref-row {
                        transition: box-shadow 0.15s;
                    }

                    .location-pref-row:hover {
                        box-shadow: 0 4px 24px 0 rgba(37, 117, 252, 0.07);
                    }
                </style>
            @endpush
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.3/dist/select2-bootstrap4.min.css"
        rel="stylesheet" />
    <style>
        .select2-container--bootstrap4 .select2-selection {
            border-radius: 12px !important;
            min-height: 38px !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Custom Places suggestions rendered inside modals below each input using AutocompleteService
        function initDriverLocationAutocompletes() {
            try {
                if (!window.google || !google.maps || !google.maps.places) {
                    console.warn('Google Places API not loaded for driver locations autocomplete');
                    return;
                }

                const svc = new google.maps.places.AutocompleteService();
                const places = new google.maps.places.PlacesService(document.createElement('div'));

                function attachAutocomplete(inputId) {
                    const input = document.getElementById(inputId);
                    if (!input) return;
                    // create suggestions container immediately after input
                    let container = input.nextElementSibling;
                    if (!container || !container.classList || !container.classList.contains('dl-suggestions')) {
                        container = document.createElement('div');
                        container.className = 'dl-suggestions';
                        container.style.position = 'absolute';
                        container.style.left = '0';
                        container.style.right = '0';
                        container.style.zIndex = '2000';
                        container.style.background = '#fff';
                        container.style.border = '1px solid rgba(0,0,0,0.08)';
                        container.style.borderRadius = '8px';
                        container.style.boxShadow = '0 8px 24px rgba(11,22,40,0.08)';
                        container.style.maxHeight = '260px';
                        container.style.overflow = 'auto';
                        container.style.display = 'none';
                        container.style.padding = '6px 0';
                        input.parentNode.style.position = 'relative';
                        input.parentNode.appendChild(container);
                    }

                    let lastRequestToken = null;
                    input.addEventListener('input', function () {
                        const q = this.value;
                        if (!q || q.trim().length < 2) {
                            container.style.display = 'none';
                            container.innerHTML = '';
                            return;
                        }

                        const req = { input: q, types: ['geocode'] };
                        svc.getPlacePredictions(req, function (predictions, status) {
                            container.innerHTML = '';
                            if (status !== google.maps.places.PlacesServiceStatus.OK || !predictions || predictions.length === 0) {
                                container.style.display = 'none';
                                return;
                            }
                            predictions.forEach(function (pred) {
                                const row = document.createElement('div');
                                row.className = 'dl-suggestion-item';
                                row.style.padding = '8px 12px';
                                row.style.cursor = 'pointer';
                                row.style.fontSize = '0.95rem';
                                row.style.color = '#0b1228';
                                row.innerHTML = `<div style="font-weight:600;">${pred.structured_formatting.main_text}</div><div style="font-size:0.85rem;color:#64748b">${pred.structured_formatting.secondary_text || ''}</div>`;
                                row.addEventListener('mousedown', function (e) {
                                    e.preventDefault();
                                    // resolve place details then fill input
                                    places.getDetails({ placeId: pred.place_id, fields: ['formatted_address', 'geometry', 'place_id'] }, function (place, st) {
                                        if (st === google.maps.places.PlacesServiceStatus.OK && place && place.formatted_address) {
                                            input.value = place.formatted_address;
                                            // hide container
                                            container.style.display = 'none';
                                            container.innerHTML = '';
                                            // store hidden lat/lng if desired
                                            const latEl = document.getElementById(inputId + '_lat');
                                            const lngEl = document.getElementById(inputId + '_lng');
                                            const pidEl = document.getElementById(inputId + '_place_id');
                                            if (place.geometry && place.geometry.location) {
                                                if (latEl) latEl.value = place.geometry.location.lat();
                                                if (lngEl) lngEl.value = place.geometry.location.lng();
                                            }
                                            if (pidEl) pidEl.value = place.place_id || pred.place_id;
                                        } else {
                                            input.value = pred.description || pred.structured_formatting.main_text;
                                            container.style.display = 'none';
                                            container.innerHTML = '';
                                        }
                                    });
                                });
                                container.appendChild(row);
                            });
                            container.style.display = 'block';
                        });
                    });

                    // Hide suggestions when clicking outside
                    document.addEventListener('click', function (ev) {
                        if (!input.contains(ev.target) && !container.contains(ev.target)) {
                            container.style.display = 'none';
                        }
                    });
                }

                ['fromLocationInput', 'toLocationInput', 'editFromLocationInput', 'editToLocationInput'].forEach(attachAutocomplete);
            } catch (e) {
                console.warn('Failed to init driver location autocompletes', e);
            }
        }

        // If Google API already loaded, init immediately, else it will call the callback
        window.initDriverLocationAutocompletes = initDriverLocationAutocompletes;
        document.addEventListener('DOMContentLoaded', function () {
            try {
                if (window.google && google.maps && google.maps.places) {
                    initDriverLocationAutocompletes();
                }
            } catch (e) { }
        });
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initDriverLocationAutocompletes&loading=async"></script>
@endpush