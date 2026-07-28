@extends('customer.layouts.main')

@section('title', 'Select Location')

{{-- Hide the header and bottom tabs for a fullscreen map experience --}}
@section('hideHeader')@endsection
@section('hideBottomTabs')@endsection

@push('head')
    <style>
        /* Ensure this page renders a true fullscreen map and overrides layout spacing */
        html,
        body,
        main,
        .container {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        main.container {
            padding-bottom: 0 !important;
        }

        body {
            overflow: hidden;
        }

        .select-map-fullscreen {
            position: fixed;
            inset: 0;
            display: flex;
            flex-direction: column;
            padding: 0;
            background: #fff;
            z-index: 1200;
        }

        .select-map-fullscreen #map {
            width: 100%;
            height: 100%;
        }

        .select-map-controls {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: 18px;
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            z-index: 1400;
        }

        .select-map-vertical-controls {
            position: fixed;
            right: 12px;
            top: 40%;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 1400;
        }

        .select-map-vertical-controls .mc-btn {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(11, 22, 40, 0.06);
            cursor: pointer;
        }

        .select-map-vertical-controls .mc-btn svg {
            width: 20px;
            height: 20px;
        }
    </style>
@endpush

@section('content')
    <div class="select-map-fullscreen">
        <div id="map"></div>
        <div class="select-map-controls">
            <button id="cancelBtn" class="btn"
                style="background:#fff;border:1px solid #e6e6e6;padding:10px 14px;border-radius:8px;">Cancel</button>
            <button id="setLocationBtn" class="btn btn-primary" style="padding:10px 14px;border-radius:8px;">Set
                location</button>
        </div>
        <div class="select-map-vertical-controls" aria-hidden="false">
            <div id="btnRecenter" class="mc-btn" title="Recenter to current location"
                aria-label="Recenter to current location">
                <!-- target icon -->
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M12 2v2"></path>
                    <path d="M12 20v2"></path>
                    <path d="M20 12h2"></path>
                    <path d="M2 12H4"></path>
                </svg>
            </div>
            <div id="btnZoomIn" class="mc-btn" title="Zoom in" aria-label="Zoom in">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
            <div id="btnZoomOut" class="mc-btn" title="Zoom out" aria-label="Zoom out">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <style>
        /* ensure body and main use full height so the map can be fullscreen */
        html,
        body,
        main,
        .container {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: #fff;
        }
    </style>
    <script>
        let map, marker, geocoder;
        const defaultCenter = { lat: 23.8103, lng: 90.4125 }; // Dhaka fallback

        function initMapPicker() {
            geocoder = new google.maps.Geocoder();
            map = new google.maps.Map(document.getElementById('map'), {
                center: defaultCenter,
                zoom: 14,
            });

            marker = new google.maps.Marker({
                position: defaultCenter,
                map: map,
                draggable: true,
            });

            // If we have a saved location in localStorage, hydrate marker/map initial position from it.
            try {
                let initialized = false;
                // 1) selected_location (used by other pages when storing an object with lat/lng)
                const sel = localStorage.getItem('selected_location');
                if (sel) {
                    const obj = JSON.parse(sel);
                    if (obj && (obj.lat || obj.lng || obj.latitude || obj.longitude)) {
                        const lat = parseFloat(obj.lat || obj.latitude);
                        const lng = parseFloat(obj.lng || obj.longitude);
                        if (!isNaN(lat) && !isNaN(lng)) {
                            const pos = { lat: lat, lng: lng };
                            map.setCenter(pos);
                            marker.setPosition(pos);
                            initialized = true;
                        }
                    } else if (obj && obj.address) {
                        // try geocode the address
                        geocoder.geocode({ address: obj.address }, function (results, status) {
                            if (status === 'OK' && results[0]) {
                                const loc = results[0].geometry.location;
                                map.setCenter(loc);
                                marker.setPosition(loc);
                            }
                        });
                        initialized = true;
                    }
                }

                // 2) location_form_cache (saved by initiate flow)
                if (!initialized) {
                    const cache = localStorage.getItem('location_form_cache');
                    if (cache) {
                        const parsed = JSON.parse(cache);
                        const p = parsed.pickup || parsed.pickup_location || parsed.pickup;
                        if (p && (p.lat || p.lng)) {
                            const lat = parseFloat(p.lat);
                            const lng = parseFloat(p.lng);
                            if (!isNaN(lat) && !isNaN(lng)) {
                                const pos = { lat: lat, lng: lng };
                                map.setCenter(pos);
                                marker.setPosition(pos);
                                initialized = true;
                            }
                        } else if (p && p.address) {
                            geocoder.geocode({ address: p.address }, function (results, status) {
                                if (status === 'OK' && results[0]) {
                                    const loc = results[0].geometry.location;
                                    map.setCenter(loc);
                                    marker.setPosition(loc);
                                }
                            });
                            initialized = true;
                        }
                    }
                }

                // 3) explicit pickup lat/lng or pickup_address keys
                if (!initialized) {
                    const plat = localStorage.getItem('pickup_lat');
                    const plng = localStorage.getItem('pickup_lng');
                    if (plat && plng) {
                        const lat = parseFloat(plat), lng = parseFloat(plng);
                        if (!isNaN(lat) && !isNaN(lng)) {
                            const pos = { lat: lat, lng: lng };
                            map.setCenter(pos);
                            marker.setPosition(pos);
                            initialized = true;
                        }
                    } else {
                        const paddr = localStorage.getItem('pickup_address');
                        if (paddr) {
                            geocoder.geocode({ address: paddr }, function (results, status) {
                                if (status === 'OK' && results[0]) {
                                    const loc = results[0].geometry.location;
                                    map.setCenter(loc);
                                    marker.setPosition(loc);
                                }
                            });
                            initialized = true;
                        }
                    }
                }
            } catch (e) {
                console.warn('Failed to hydrate map from localStorage', e);
            }

            // Try geolocation
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const pos = { lat: position.coords.latitude, lng: position.coords.longitude };
                    map.setCenter(pos);
                    marker.setPosition(pos);
                    document.getElementById('geoStatus').textContent = 'Using device location.';
                }, function () {
                    document.getElementById('geoStatus').textContent = 'Unable to retrieve device location. Drag the marker to choose.';
                });
            } else {
                document.getElementById('geoStatus').textContent = 'Geolocation not supported. Drag the marker to choose.';
            }

            // allow clicking map to move marker
            map.addListener('click', function (e) {
                marker.setPosition(e.latLng);
            });

            // Map control buttons: recenter and zoom
            function recenterToDevice() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function (position) {
                        const pos = { lat: position.coords.latitude, lng: position.coords.longitude };
                        map.panTo(pos);
                        marker.setPosition(pos);
                        map.setZoom(Math.max(map.getZoom(), 14));
                    }, function () {
                        showToast && showToast('error', 'Unable to access device location');
                    });
                } else {
                    showToast && showToast('error', 'Geolocation not supported');
                }
            }

            document.getElementById('btnRecenter').addEventListener('click', function () {
                recenterToDevice();
            });
            document.getElementById('btnZoomIn').addEventListener('click', function () {
                const z = map.getZoom() || 14;
                map.setZoom(Math.min(z + 1, 21));
            });
            document.getElementById('btnZoomOut').addEventListener('click', function () {
                const z = map.getZoom() || 14;
                map.setZoom(Math.max(z - 1, 2));
            });

            document.getElementById('cancelBtn').addEventListener('click', function () {
                // Return to booking services page or previous page
                const returnUrl = localStorage.getItem('return_url') || '{{ route('customer.booking.services') }}';
                window.location.href = returnUrl;
            });

            document.getElementById('setLocationBtn').addEventListener('click', function () {
                const pos = marker.getPosition();
                geocoder.geocode({ location: pos }, function (results, status) {
                    let address = '';
                    if (status === 'OK' && results && results[0]) {
                        address = results[0].formatted_address;
                    }
                    // store selection in localStorage
                    const target = localStorage.getItem('location_target') || 'pickup_location';
                    const payload = { target: target, address: address, lat: pos.lat(), lng: pos.lng() };
                    localStorage.setItem('selected_location_picker', JSON.stringify(payload));

                    // Return to previous page
                    const returnUrl = localStorage.getItem('return_url') || '{{ route('customer.booking.services') }}';
                    window.location.href = returnUrl;
                });
            });
        }

        window.initMapPicker = initMapPicker;
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initMapPicker"></script>
@endpush