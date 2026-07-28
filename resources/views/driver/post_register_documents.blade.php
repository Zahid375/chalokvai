<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Complete Registration - Upload Documents</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Reuse register page layout styles for consistency */
        body {
            font-family: Arial, sans-serif;
            background: #ffffff;
            margin: 0;
            padding: 75px 0 0 0;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 16px;
            min-height: calc(100vh - 75px)
        }

        /* Language Dropdown */
        .language-dropdown {
            position: absolute;
            right: 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .language-dropdown .globe-icon {
            color: #ffffff;
            font-size: 24px;
            transition: color 0.3s;
        }

        .language-dropdown:hover .globe-icon {
            color: #cccccc;
        }

        .language-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 10px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .language-menu.show {
            display: block;
        }

        .language-menu-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            color: #333;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .language-menu-item:last-child {
            border-bottom: none;
        }

        .language-menu-item:hover {
            background: #f5f5f5;
        }

        .language-menu-item.active {
            background: #f0f0f0;
            font-weight: 600;
            color: #000;
        }

        .login-card {
            background: transparent;
            border-radius: 12px;
            box-shadow: none;
            width: 920px;
            max-width: 100%;
            padding: 28px;
            position: relative
        }

        .login-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px
        }

        .login-title {
            margin: 0;
            font-size: 20px
        }

        .login-sub {
            margin: 0;
            color: #6b7280;
            font-size: 13px
        }

        .doc-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 12px
        }

        .doc-item {
            border: 1px solid #e6e9ee;
            padding: 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 16px;
            background: #fff
        }

        .doc-icon {
            width: 56px;
            height: 56px;
            border-radius: 8px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #374151
        }

        .doc-content {
            flex: 1;
            display: flex;
            flex-direction: column
        }

        .doc-content h4 {
            margin: 0 0 6px;
            font-size: 16px
        }

        .doc-content .status {
            font-size: 13px;
            color: #6b7280
        }

        .doc-preview {
            margin-top: 8px
        }

        .doc-preview img {
            max-width: 160px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06)
        }

        .doc-actions {
            min-width: 160px;
            display: flex;
            justify-content: flex-end
        }

        .doc-actions .btn {
            padding: 10px 14px;
            border-radius: 8px
        }

        /* Primary / ghost buttons matching register style */
        .btn-primary {
            background: #1a73e8;
            color: #fff;
            border: none;
            box-shadow: 0 4px 10px rgba(26, 115, 232, 0.12);
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer
        }

        .btn-primary:hover {
            background: #1669c1
        }

        .btn-ghost {
            background: #fff;
            color: #111;
            border: 1px solid #e6e9ef;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer
        }

        .btn-secondary {
            background: #fff;
            border: 1px solid #e6e9ef;
            color: #000;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer
        }

        .btn-secondary:hover {
            background: #000;
            color: #fff
        }

        .controls {
            margin-top: 20px;
            display: flex;
            gap: 12px;
            justify-content: flex-end
        }

        .controls .btn-primary {
            min-width: 180px
        }

        @media (max-width:720px) {
            .login-card {
                padding: 18px
            }

            .doc-item {
                flex-direction: column;
                align-items: stretch
            }

            .doc-actions {
                justify-content: stretch;
                margin-top: 8px
            }

            .doc-actions .btn {
                width: 100%
            }
        }

        /* camera modal (kept from previous implementation) */
        .camera-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999
        }

        .camera-modal .camera-card {
            background: #fff;
            padding: 12px;
            border-radius: 10px;
            width: 760px;
            max-width: 96%;
            max-height: 90%;
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative
        }

        .camera-modal video {
            width: 100%;
            border-radius: 8px;
            background: #000
        }

        .cam-frame {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 78%;
            height: 56%;
            border: 3px dashed rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            box-sizing: border-box;
            pointer-events: none;
            z-index: 11;
        }

        .cam-frame.horizontal {
            width: 84%;
            aspect-ratio: 27/17;
            border-radius: 8px
        }

        .cam-frame.vertical {
            height: 82%;
            aspect-ratio: 17/27;
            width: auto;
            border-radius: 8px
        }

        .cam-frame.profile {
            width: 46%;
            aspect-ratio: 7/9;
            border-radius: 12px
        }

        .preview-blurred img {
            filter: blur(8px);
            transform: scale(1.02);
            transition: filter .3s ease, transform .3s ease;
        }

        .preview-loading-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 40;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 4px solid rgba(0, 0, 0, 0.08);
            border-top-color: #1a73e8;
            animation: spin .9s linear infinite
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .cam-overlay {
            position: absolute;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            pointer-events: none;
            z-index: 8
        }

        .camera-modal .cam-controls {
            position: absolute;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            justify-content: center;
            align-items: center;
            z-index: 60
        }

        .capture-btn {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border: none;
            background: linear-gradient(180deg, #fff 0%, #e9ecef 100%);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
            color: #111;
            position: relative;
            z-index: 61
        }

        .capture-btn.primary {
            background: linear-gradient(180deg, #ff4757 0%, #e63b50 100%);
            color: #fff
        }

        /* Language Switcher - positioned same as other pages */
        .language-switch {
            position: absolute;
            top: 20px;
            left: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 500;
            z-index: 100;
        }

        .language-switch span {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .language-switch span.active {
            color: #f97316;
            font-weight: 700;
        }

        .language-switch .divider {
            height: 12px;
            width: 1px;
            background: #d9d9d9;
            display: block;
            margin: 0 !important;
        }

        @media (max-width: 768px) {
            .header-title {
                display: none !important;
            }

            .page-indicator {
                position: relative !important;
                top: 4px !important;
                right: 0 !important;
                text-align: right;
                margin-bottom: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <!-- Header -->
        <div class="header"
            style="background: #000000; color:#fff; padding:0 20px; display:flex; align-items:center; justify-content:center; position:fixed; top:0; left:0; width:100%; z-index:1000; min-height:75px;">
            <img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                style="height:44px; width:auto; position:absolute; left:20px;">
            <h1 class="header-title" style="margin:0; font-size:20px; font-weight:700; color:#fff;">
                <span data-i18n="header_title">Registration</span>
            </h1>

            <!-- Language Dropdown -->
            <div class="language-dropdown" id="languageDropdown">
                <i class="fas fa-globe globe-icon"></i>
                <div class="language-menu" id="languageMenu">
                    <div class="language-menu-item active" data-lang="en">English</div>
                    <div class="language-menu-item" data-lang="bn">বাংলা</div>
                </div>
            </div>
        </div>

        <div class="login-container">
            <div class="login-card">
                <div class="page-indicator"
                    style="position:absolute;top:12px;right:14px;font-size:13px;color:#6b7280;font-weight:600"
                    data-i18n="text_page_indicator">Page 3 of 3
                </div>
                <!-- Logo & Header -->
                <div class="login-header">
                    <div class="logo"><i class="fas fa-file-upload"></i></div>
                    <div>
                        <h2 class="login-title" data-i18n="title_complete_registration">Upload Your Documents</h2>
                    </div>
                </div>

                <div style="margin-top:12px">
                    <div style="display:flex;flex-direction:column;align-items:center;gap:8px;margin-bottom:12px">
                        <div id="profilePreview"
                            style="width:240px;height:240px;border-radius:12px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;overflow:hidden;cursor:pointer;border:1px dashed #e6e9ef;position:relative">
                            <div id="profilePreviewInner"
                                style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;position:relative;"
                                onclick="onProfileClick()">
                                @if(!empty($profilePictureUrl))
                                    <img id="profilePreviewImg" src="{{ $profilePictureUrl }}" alt="profile"
                                        style="width:100%;height:100%;object-fit:cover" />
                                @else
                                    <div id="profilePlaceholder" style="text-align:center;color:#9ca3af">
                                        <i class="fas fa-cloud-upload-alt" style="font-size:44px"></i>
                                        <div style="margin-top:8px;font-size:14px;color:#6b7280" data-i18n="text_upload">
                                            Upload
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- edit icon (top-right) -->
                            <button id="profileEditBtn" title="Edit"
                                onclick="(function(e){ e.stopPropagation(); openProfileFile(); })(event)"
                                style="position:absolute;top:8px;right:8px;background:rgba(0,0,0,0.5);border:none;color:#fff;border-radius:20px;width:36px;height:36px;display:none;align-items:center;justify-content:center;cursor:pointer;z-index:30">
                                <i class="fas fa-edit" style="font-size:14px"></i>
                            </button>

                            <!-- loading overlay -->
                            <div id="profileLoading" class="preview-loading-overlay" style="display:none">
                                <div class="spinner"></div>
                            </div>

                            <!-- footer button inside the box (camera retake) -->
                            <div id="profileFooter"
                                style="position:absolute;left:0;right:0;bottom:0;background:rgba(255,255,255,0.95);display:flex;align-items:center;justify-content:center;padding:10px;border-bottom-left-radius:12px;border-bottom-right-radius:12px;cursor:pointer;border-top:1px solid rgba(0,0,0,0.04)"
                                onclick="openProfileCamera(event)">
                                <span style="display:inline-flex;align-items:center;color:#111;font-weight:600"><i
                                        class="fas fa-camera" style="margin-right:10px"></i><span
                                        data-i18n="text_take_photo">Take a photo</span></span>
                            </div>
                        </div>
                    </div>

                    <h4 style="text-align:center;margin-top:8px;color:#111;font-size:16px;margin-bottom:6px"><span
                            data-i18n="label_profile_picture">Profile picture</span>
                        <span style="color:#000;margin-left:6px">*</span>
                    </h4>

                    <div class="doc-grid">
                        <div class="doc-item">
                            <div class="doc-icon"><i class="fas fa-id-card"></i></div>
                            <div class="doc-content">
                                <h4><span data-i18n="label_drivers_license">Driver's License</span> <span
                                        style="color:#000;margin-left:6px">*</span></h4>
                                <p class="status" id="status_license"
                                    data-original-status="{{ $statuses['drivers_license'] ?? 'Not uploaded' }}">
                                    {{ $statuses['drivers_license'] ?? 'Not uploaded' }}
                                </p>
                                <div class="doc-preview" id="preview_license"></div>
                            </div>
                            <div class="doc-actions">
                                @php $raw = $documentStatusRaw['drivers_license'] ?? null; @endphp
                                @if(empty($raw) || $raw === 'rejected')
                                    <button class="btn-primary" onclick="openFile('drivers_license')"
                                        data-i18n="btn_upload_replace">Upload / Replace</button>
                                    <button class="btn-ghost" title="Take photo" onclick="openCameraFile('drivers_license')"
                                        style="margin-left:8px"><i class="fas fa-camera"></i></button>
                                @endif
                            </div>
                        </div>

                        <div class="doc-item">
                            <div class="doc-icon"><i class="fas fa-id-badge"></i></div>
                            <div class="doc-content">
                                <h4><span data-i18n="label_nid">National ID</span> <span
                                        style="color:#000;margin-left:6px">*</span></h4>
                                <p class="status" id="status_nid"
                                    data-original-status="{{ $statuses['drivers_nid'] ?? 'Not uploaded' }}">
                                    {{ $statuses['drivers_nid'] ?? 'Not uploaded' }}
                                </p>
                                <div class="doc-preview" id="preview_nid"></div>
                            </div>
                            <div class="doc-actions">
                                @php $raw = $documentStatusRaw['drivers_nid'] ?? null; @endphp
                                @if(empty($raw) || $raw === 'rejected')
                                    <button class="btn-primary" onclick="openFile('drivers_nid')"
                                        data-i18n="btn_upload_replace">Upload / Replace</button>
                                    <button class="btn-ghost" title="Take photo" onclick="openCameraFile('drivers_nid')"
                                        style="margin-left:8px"><i class="fas fa-camera"></i></button>
                                @endif
                            </div>
                        </div>

                        <div class="doc-item">
                            <div class="doc-icon"><i class="fas fa-home"></i></div>
                            <div class="doc-content">
                                <h4><span data-i18n="label_address_proof">Proof of Address</span> <span
                                        style="color:#000;margin-left:6px">*</span></h4>
                                <p class="status" id="status_address"
                                    data-original-status="{{ $statuses['drivers_proof_of_address'] ?? 'Not uploaded' }}">
                                    {{ $statuses['drivers_proof_of_address'] ?? 'Not uploaded' }}
                                </p>
                                <div class="doc-preview" id="preview_address"></div>
                            </div>
                            <div class="doc-actions">
                                @php $raw = $documentStatusRaw['drivers_proof_of_address'] ?? null; @endphp
                                @if(empty($raw) || $raw === 'rejected')
                                    <button class="btn-primary" onclick="openFile('drivers_proof_of_address')"
                                        data-i18n="btn_upload_replace">Upload /
                                        Replace</button>
                                    <button class="btn-ghost" title="Take photo"
                                        onclick="openCameraFile('drivers_proof_of_address')" style="margin-left:8px"><i
                                            class="fas fa-camera"></i></button>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                <div class="controls">
                    <button class="btn-secondary" onclick="goBackToDriving()" data-i18n="btn_back">Back</button>
                    <button class="btn-primary" onclick="goToDashboard()" data-i18n="btn_submit">Submit</button>
                </div>
            </div>
        </div>

        <input type="file" id="prDocUpload" style="display:none" accept="image/jpeg,image/png,application/pdf" />
        <input type="file" id="prDocCameraUpload" style="display:none" accept="image/*" capture="environment" />
        <input type="file" id="prProfileUpload" style="display:none" accept="image/*" />
        <input type="file" id="prProfileCameraUpload" style="display:none" accept="image/*" capture="environment" />

        <div id="cameraModal" class="camera-modal" style="display:none">
            <div class="camera-card">
                <div id="camOverlayTop" class="cam-overlay" style="display:none"></div>
                <div id="camOverlayLeft" class="cam-overlay" style="display:none"></div>
                <div id="camOverlayRight" class="cam-overlay" style="display:none"></div>
                <div id="camOverlayBottom" class="cam-overlay" style="display:none"></div>

                <video id="cameraVideo" autoplay playsinline></video>
                <div id="camFrame" class="cam-frame" aria-hidden="true"></div>
            </div>
            <div class="cam-controls">
                <button class="capture-btn" id="switchCamBtn" title="Switch Camera" aria-label="Switch Camera"
                    style="width:48px;height:48px;font-size:18px;background:rgba(255,255,255,0.2);color:#fff;backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,0.3)">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <button class="capture-btn primary" id="captureBtn" title="Capture" aria-label="Capture">
                    <i class="fas fa-camera"></i>
                </button>
                <div style="width:48px"></div>
                <!-- Spacer to center the capture button if needed, or just let flex handle it -->
            </div>
        </div>

        <script>
            window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            let currentDocType = null;
            let currentFacingMode = 'environment';
            let currentStream = null;

            function openFile(docType) {
                currentDocType = docType;
                const el = document.getElementById('prDocUpload');
                el.click();
            }

            async function startCameraStream(facingMode) {
                // Stop existing stream if any
                if (currentStream) {
                    stopStream(currentStream);
                }

                try {
                    const constraints = { video: { facingMode: facingMode } };
                    const stream = await navigator.mediaDevices.getUserMedia(constraints);
                    currentStream = stream;

                    const modal = document.getElementById('cameraModal');
                    const video = document.getElementById('cameraVideo');
                    const frame = document.getElementById('camFrame');

                    frame.classList.remove('horizontal', 'vertical', 'profile');
                    if (currentDocType === 'drivers_proof_of_address') {
                        frame.classList.add('vertical');
                    } else if (currentDocType === 'profile_picture') {
                        frame.classList.add('profile');
                    } else {
                        frame.classList.add('horizontal');
                    }

                    video.srcObject = stream;
                    modal.style.display = 'flex';

                    const card = modal.querySelector('.camera-card');
                    const overlayTop = document.getElementById('camOverlayTop');
                    const overlayLeft = document.getElementById('camOverlayLeft');
                    const overlayRight = document.getElementById('camOverlayRight');
                    const overlayBottom = document.getElementById('camOverlayBottom');

                    function showOverlays() {
                        overlayTop.style.display = overlayLeft.style.display = overlayRight.style.display = overlayBottom.style.display = 'block';
                        const cardRect = card.getBoundingClientRect();
                        const frameRect = frame.getBoundingClientRect();
                        overlayTop.style.left = '0px';
                        overlayTop.style.top = '0px';
                        overlayTop.style.width = cardRect.width + 'px';
                        overlayTop.style.height = (frameRect.top - cardRect.top) + 'px';
                        overlayBottom.style.left = '0px';
                        overlayBottom.style.top = (frameRect.bottom - cardRect.top) + 'px';
                        overlayBottom.style.width = cardRect.width + 'px';
                        overlayBottom.style.height = Math.max(0, cardRect.bottom - frameRect.bottom) + 'px';
                        overlayLeft.style.left = '0px';
                        overlayLeft.style.top = (frameRect.top - cardRect.top) + 'px';
                        overlayLeft.style.width = (frameRect.left - cardRect.left) + 'px';
                        overlayLeft.style.height = (frameRect.height) + 'px';
                        overlayRight.style.left = (frameRect.right - cardRect.left) + 'px';
                        overlayRight.style.top = (frameRect.top - cardRect.top) + 'px';
                        overlayRight.style.width = Math.max(0, cardRect.right - frameRect.right) + 'px';
                        overlayRight.style.height = (frameRect.height) + 'px';
                    }
                    setTimeout(showOverlays, 80);
                    modal._showOverlays = showOverlays;
                    window.addEventListener('resize', modal._showOverlays);
                    try { video.addEventListener('loadedmetadata', modal._showOverlays); } catch (__) { }
                    try { video.addEventListener('playing', modal._showOverlays); } catch (__) { }

                    // Remove existing listeners to prevent duplicates
                    const btn = document.getElementById('captureBtn');
                    const newBtn = btn.cloneNode(true);
                    btn.parentNode.replaceChild(newBtn, btn);

                    const captureHandler = () => {
                        const frame = document.getElementById('camFrame');
                        const videoRect = video.getBoundingClientRect();
                        const frameRect = frame.getBoundingClientRect();
                        const sx = Math.max(0, (frameRect.left - videoRect.left) * (video.videoWidth / videoRect.width));
                        const sy = Math.max(0, (frameRect.top - videoRect.top) * (video.videoHeight / videoRect.height));
                        const sw = Math.max(1, frameRect.width * (video.videoWidth / videoRect.width));
                        const sh = Math.max(1, frameRect.height * (video.videoHeight / videoRect.height));
                        const canvas = document.createElement('canvas');
                        canvas.width = sw; canvas.height = sh;
                        const ctx = canvas.getContext('2d');

                        // flip if user facing mode (optional, but requested usually)
                        // but for documents we usually want valid text reading, so no mirroring on final capture.
                        // The standard behavior for facingMode user is mirrored preview, but capture is raw.

                        try { ctx.drawImage(video, sx, sy, sw, sh, 0, 0, sw, sh); } catch (e) { ctx.drawImage(video, 0, 0, canvas.width, canvas.height); }
                        canvas.toBlob(function (blob) {
                            if (!blob) { alert('Capture failed'); return; }
                            const file = new File([blob], 'photo.png', { type: blob.type || 'image/png' });
                            handleUploadFile(file);
                        }, 'image/png');
                        stopStream(currentStream);
                        closeCameraModal();
                    };
                    newBtn.addEventListener('click', captureHandler, { once: true });

                } catch (err) {
                    console.warn('getUserMedia failed', err);
                    alert('Could not start camera: ' + err.message);
                    // fallback logic if needed
                }
            }

            async function openCameraFile(docType) {
                currentDocType = docType;
                if (navigator.mediaDevices && typeof navigator.mediaDevices.getUserMedia === 'function') {
                    await startCameraStream(currentFacingMode);
                } else {
                    const el = (currentDocType === 'profile_picture') ? document.getElementById('prProfileCameraUpload') : document.getElementById('prDocCameraUpload'); el.click();
                }
            }

            document.getElementById('switchCamBtn').addEventListener('click', function () {
                currentFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
                startCameraStream(currentFacingMode);
            });

            function closeCameraModal() {
                const modal = document.getElementById('cameraModal'); modal.style.display = 'none';
                const video = document.getElementById('cameraVideo'); try { video.srcObject = null; } catch (__) { }
                try { document.getElementById('camOverlayTop').style.display = 'none'; document.getElementById('camOverlayLeft').style.display = 'none'; document.getElementById('camOverlayRight').style.display = 'none'; document.getElementById('camOverlayBottom').style.display = 'none'; } catch (__) { }
                try { if (modal && modal._showOverlays) { window.removeEventListener('resize', modal._showOverlays); try { video.removeEventListener('loadedmetadata', modal._showOverlays); } catch (__) { } try { video.removeEventListener('playing', modal._showOverlays); } catch (__) { } delete modal._showOverlays; } } catch (__) { }
            }

            function stopStream(stream) { try { stream.getTracks().forEach(t => t.stop()); } catch (__) { } }

            function handleUploadFile(file) {
                if (!file) return;
                const allowed = ['image/jpeg', 'image/png', 'application/pdf'];
                if (!allowed.includes(file.type) && !file.type.startsWith('image/')) { alert('Please upload JPG/PNG/PDF'); return; }
                if (file.size > 4 * 1024 * 1024) { alert('File must be <4MB'); return; }

                // Immediate UI feedback: show preview and action buttons for profile picture
                if (currentDocType === 'profile_picture' && file.type.startsWith('image/')) {
                    try {
                        const url = URL.createObjectURL(file);
                        const inner = document.getElementById('profilePreviewInner');
                        if (inner) {
                            inner.classList.add('preview-blurred');
                            // insert or update image element
                            let img = document.getElementById('profilePreviewImg');
                            if (!img) {
                                img = document.createElement('img');
                                img.id = 'profilePreviewImg';
                                img.style.width = '100%'; img.style.height = '100%'; img.style.objectFit = 'cover';
                                inner.innerHTML = '';
                                inner.appendChild(img);
                            }
                            img.src = url;
                            img.onload = function () { try { URL.revokeObjectURL(url); } catch (__) { } };
                        }
                        const footer = document.getElementById('profileFooter'); if (footer) footer.style.display = 'flex';
                        try { document.getElementById('profileEditBtn').style.display = 'flex'; } catch (__) { }
                        // show loading overlay while upload happens
                        try { document.getElementById('profileLoading').style.display = 'flex'; } catch (__) { }
                    } catch (__) { }
                }

                if (currentDocType === 'drivers_license') document.getElementById('status_license').textContent = 'Uploading...';
                if (currentDocType === 'drivers_nid') document.getElementById('status_nid').textContent = 'Uploading...';
                if (currentDocType === 'drivers_proof_of_address') document.getElementById('status_address').textContent = 'Uploading...';

                const fd = new FormData(); fd.append('document', file); fd.append('document_type', currentDocType);
                fetch('{{ route('driver.upload-document') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': window.csrfToken, 'Accept': 'application/json' }, body: fd }).then(r => r.json()).then(data => {
                    if (data.success) {
                        if (currentDocType === 'drivers_license') document.getElementById('status_license').textContent = 'In Review';
                        if (currentDocType === 'drivers_nid') document.getElementById('status_nid').textContent = 'In Review';
                        if (currentDocType === 'drivers_proof_of_address') document.getElementById('status_address').textContent = 'In Review';

                        // Prefer server-provided URL so the preview persists after reload
                        let serverUrl = data.url || null;
                        if (file.type.startsWith('image/')) {
                            const url = serverUrl || URL.createObjectURL(file);
                            if (currentDocType === 'drivers_license') document.getElementById('preview_license').innerHTML = '<img src="' + url + '" alt="license" />';
                            if (currentDocType === 'drivers_nid') document.getElementById('preview_nid').innerHTML = '<img src="' + url + '" alt="nid" />';
                            if (currentDocType === 'drivers_proof_of_address') document.getElementById('preview_address').innerHTML = '<img src="' + url + '" alt="address" />';
                            if (currentDocType === 'profile_picture') {
                                const inner = document.getElementById('profilePreviewInner');
                                if (inner) {
                                    // replace preview with server image and remove blur/overlay
                                    let img = document.getElementById('profilePreviewImg');
                                    if (!img) {
                                        img = document.createElement('img');
                                        img.id = 'profilePreviewImg';
                                        img.style.width = '100%'; img.style.height = '100%'; img.style.objectFit = 'cover';
                                        inner.innerHTML = '';
                                        inner.appendChild(img);
                                    }
                                    img.src = url;
                                    try { inner.classList.remove('preview-blurred'); } catch (__) { }
                                }
                                const footer = document.getElementById('profileFooter'); if (footer) footer.style.display = 'flex';
                                try { document.getElementById('profileEditBtn').style.display = 'flex'; } catch (__) { }
                                try { document.getElementById('profileLoading').style.display = 'none'; } catch (__) { }
                            }
                        }
                        alert(data.message || 'Uploaded');
                    } else {
                        // On server error, restore previous status text
                        try { if (currentDocType === 'drivers_license') document.getElementById('status_license').textContent = '{{ $statuses['drivers_license'] ?? 'Not uploaded' }}'; if (currentDocType === 'drivers_nid') document.getElementById('status_nid').textContent = '{{ $statuses['drivers_nid'] ?? 'Not uploaded' }}'; if (currentDocType === 'drivers_proof_of_address') document.getElementById('status_address').textContent = '{{ $statuses['drivers_proof_of_address'] ?? 'Not uploaded' }}'; } catch (__) { }
                        alert(data.message || 'Upload failed');
                    }
                }).catch(e => { console.error(e); alert('Upload failed'); try { if (currentDocType === 'drivers_license') document.getElementById('status_license').textContent = '{{ $statuses['drivers_license'] ?? 'Not uploaded' }}'; if (currentDocType === 'drivers_nid') document.getElementById('status_nid').textContent = '{{ $statuses['drivers_nid'] ?? 'Not uploaded' }}'; if (currentDocType === 'drivers_proof_of_address') document.getElementById('status_address').textContent = '{{ $statuses['drivers_proof_of_address'] ?? 'Not uploaded' }}'; } catch (__) { } });
            }

            document.getElementById('prDocUpload').addEventListener('change', function () { const file = this.files[0]; handleUploadFile(file); this.value = ''; });
            document.getElementById('prDocCameraUpload').addEventListener('change', function () { const file = this.files[0]; handleUploadFile(file); this.value = ''; });
            document.getElementById('prProfileUpload').addEventListener('change', function () { const file = this.files[0]; currentDocType = 'profile_picture'; handleUploadFile(file); this.value = ''; });
            document.getElementById('prProfileCameraUpload').addEventListener('change', function () { const file = this.files[0]; currentDocType = 'profile_picture'; handleUploadFile(file); this.value = ''; });

            function openProfileFile() { currentDocType = 'profile_picture'; document.getElementById('prProfileUpload').click(); }

            function onProfileClick() {
                const preview = document.getElementById('profilePreview');
                if (!preview) return;
                if (preview.querySelector && preview.querySelector('img')) return; // already has photo
                openProfileFile();
            }

            function openProfileCamera(e) {
                try { if (e && e.stopPropagation) e.stopPropagation(); } catch (__) { }
                openCameraFile('profile_picture');
            }

            function goBackToDriving() { window.location.href = '{{ route('driver.register.driving') }}'; }
            function goToDashboard() { window.location.href = '{{ route('driver.dashboard') }}'; }

            function skipAndContinue() {
                fetch('{{ route('driver.post-register-docs.skip') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': window.csrfToken, 'Accept': 'application/json' } }).then(r => r.json()).then(data => {
                    if (data.success) { window.location.href = data.redirect || '{{ route('driver.dashboard') }}'; } else { alert(data.message || 'Could not skip'); }
                }).catch(e => { console.error(e); alert('Action failed'); });
            }

            document.addEventListener('DOMContentLoaded', function () {
                try {
                    const preview = document.getElementById('profilePreview');
                    if (preview && preview.querySelector && preview.querySelector('img')) {
                        // show edit button and keep footer visible so user can retake or replace
                        const footer = document.getElementById('profileFooter'); if (footer) footer.style.display = 'flex';
                        try { document.getElementById('profileEditBtn').style.display = 'flex'; } catch (__) { }
                        preview.style.cursor = 'default';
                    }
                } catch (__) { }
            });


            const translations = {
                en: {
                    header_title: "Registration",
                    text_page_indicator: "Page 3 of 3",
                    title_complete_registration: "Upload Your Documents",
                    subtitle_documents: "Please upload the following documents so we can verify your account. You can upload them now or skip and do it later from your profile.",
                    text_upload: "Upload",
                    text_take_photo: "Take a photo",
                    label_profile_picture: "Profile picture",
                    label_drivers_license: "Driver's License",
                    label_nid: "National ID",
                    label_address_proof: "Proof of Address",
                    btn_upload_replace: "Upload / Replace",
                    btn_back: "Back",
                    btn_submit: "Submit",
                    status_pending: "Pending",
                    status_approved: "Approved",
                    status_rejected: "Rejected",
                    status_not_uploaded: "Not uploaded",
                    status_uploading: "Uploading...",
                    status_in_review: "In Review"
                },
                bn: {
                    header_title: "নিবন্ধন",
                    text_page_indicator: "পৃষ্ঠা ৩ এর ৩",
                    title_complete_registration: "আপনার নথি আপলোড করুন",
                    subtitle_documents: "আপনার অ্যাকাউন্ট যাচাই করতে অনুগ্রহ করে নিম্নলিখিত নথিগুলি আপলোড করুন। আপনি এখন এগুলি আপলোড করতে পারেন বা এড়িয়ে যেতে পারেন এবং পরে আপনার প্রোফাইল থেকে এটি করতে পারেন।",
                    text_upload: "আপলোড করুন",
                    text_take_photo: "ছবি তুলুন",
                    label_profile_picture: "প্রোফাইল ছবি",
                    label_drivers_license: "ড্রাইভিং লাইসেন্স",
                    label_nid: "জাতীয় পরিচয়পত্র",
                    label_address_proof: "ঠিকানার প্রমাণ",
                    btn_upload_replace: "আপলোড / পরিবর্তন",
                    btn_back: "ফিরে যান",
                    btn_submit: "জমা দিন",
                    status_pending: "অপেক্ষমান",
                    status_approved: "অনুমোদিত",
                    status_rejected: "প্রত্যাখ্যাত",
                    status_not_uploaded: "আপলোড করা হয়নি",
                    status_uploading: "আপলোড হচ্ছে...",
                    status_in_review: "পর্যালোচনাধীন"
                }
            };

            function translatePage(lang) {
                document.querySelectorAll('[data-i18n]').forEach(el => {
                    const key = el.getAttribute('data-i18n');
                    if (translations[lang] && translations[lang][key]) {
                        if ((el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') && el.getAttribute('placeholder')) {
                            el.placeholder = translations[lang][key];
                        } else if (el.tagName === 'OPTION') {
                            el.text = translations[lang][key];
                        } else {
                            el.textContent = translations[lang][key];
                        }
                    }
                });

                // Handle dynamic status text mapping
                document.querySelectorAll('.status').forEach(el => {
                    const originalStatus = el.getAttribute('data-original-status');
                    let statusKey = 'status_not_uploaded';
                    if (originalStatus) {
                        const lower = originalStatus.toLowerCase();
                        if (lower.includes('pending')) statusKey = 'status_pending';
                        else if (lower.includes('approved')) statusKey = 'status_approved';
                        else if (lower.includes('rejected')) statusKey = 'status_rejected';
                        else if (lower.includes('review')) statusKey = 'status_in_review';
                        else if (lower.includes('uploading')) statusKey = 'status_uploading';
                    }

                    if (translations[lang] && translations[lang][statusKey]) {
                        el.textContent = translations[lang][statusKey];
                    }
                });

                document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
            }

            // Language dropdown toggle
            const languageDropdown = document.getElementById('languageDropdown');
            const languageMenu = document.getElementById('languageMenu');

            if (languageDropdown) {
                languageDropdown.addEventListener('click', function (e) {
                    e.stopPropagation();
                    languageMenu.classList.toggle('show');
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function () {
                if (languageMenu) {
                    languageMenu.classList.remove('show');
                }
            });

            // Language menu items
            const menuItems = document.querySelectorAll('.language-menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function () {
                    menuItems.forEach(mi => mi.classList.remove('active'));
                    this.classList.add('active');

                    const lang = this.getAttribute('data-lang');
                    translatePage(lang);
                    localStorage.setItem('selectedLang', lang);
                    languageMenu.classList.remove('show');
                });
            });

            // Initialize language
            const savedLang = localStorage.getItem('selectedLang') || 'en';
            const activeMenuItem = document.querySelector(`.language-menu-item[data-lang="${savedLang}"]`);
            if (activeMenuItem) {
                menuItems.forEach(mi => mi.classList.remove('active'));
                activeMenuItem.classList.add('active');
                translatePage(savedLang);
            } else {
                translatePage('en');
            }
        </script>

</body>

</html>