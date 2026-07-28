<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verification Summary - {{ $driver->name }}</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #2d2d2d;
            font-size: 11px;
            line-height: 1.2;
        }

        .paper-wrapper {
            width: 100%;
            margin: 0 auto;
        }

        .container {
            width: 90%; /* Leave safe margins for the renderer */
            margin: 0 auto;
            padding: 20px 0;
        }

        .orange-banner {
            background-color: #ff6a00;
            height: 6px;
            width: 100%;
            margin: 0;
        }

        /* Generic Table Helpers */
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin: 0;
            padding: 0;
            table-layout: fixed; /* Force layout within bounds */
        }

        .layout-table td {
            border: none;
            vertical-align: top;
            padding: 0;
        }

        /* Header Styles */
        .header-area {
            padding-top: 15px;
            border-bottom: 1px solid #efefef;
            padding-bottom: 15px;
        }
        .header-title {
            font-size: 18px;
            font-weight: 800;
            color: #121212;
            text-transform: uppercase;
            margin: 0;
        }
        .verified-pill {
            background: #ff6a00;
            color: white;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Profile Styles */
        .profile-area {
            padding: 20px 0;
            border-bottom: 1px solid #efefef;
        }
        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 10px;
            border: 1px solid #eee;
        }
        .driver-name {
            font-size: 18px;
            font-weight: 800;
            margin: 0 0 4px 0;
            color: #121212;
        }
        .partner-id {
            font-size: 10px;
            color: #717171;
            margin-bottom: 15px;
            display: block;
        }

        .stat-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #717171;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .stat-value {
            font-size: 11px;
            font-weight: 600;
            color: #121212;
        }

        .address-box {
            background: #fcfcfc;
            border: 1px solid #efefef;
            padding: 8px;
            border-radius: 6px;
        }

        /* Section Headings */
        .section-header {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
            color: #121212;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #efefef;
            padding-bottom: 3px;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .data-table th {
            text-align: left;
            padding: 8px;
            font-size: 9px;
            color: #717171;
            text-transform: uppercase;
            border-bottom: 1px solid #efefef;
        }
        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #efefef;
            font-size: 11px;
        }

        .status-badge {
            font-weight: 700;
            font-size: 9px;
            padding: 2px 6px;
            border-radius: 3px;
            background: #f3f4f6;
        }
        .status-success {
            background: #ecfdf5;
            color: #10b981;
        }

        /* Doc Gallery */
        .doc-item {
            border: 1px solid #efefef;
            background: #f9f9f9;
            border-radius: 8px;
            margin-right: 10px;
        }
        .doc-img {
            width: 100%;
            height: 130px;
            background: #f0f0f0;
        }
        .doc-label {
            padding: 6px;
            font-size: 9px;
            font-weight: 700;
            text-align: center;
            background: white;
            border-top: 1px solid #efefef;
        }

        /* Footer */
        .footer-bar {
            background: #121212;
            color: white;
            border-radius: 6px;
            margin-top: 30px;
        }
        .footer-bar td {
            padding: 10px 20px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="orange-banner"></div>
    
    <div class="container">
        <!-- Header -->
        <div class="header-area">
            <table class="layout-table">
                <tr>
                    <td style="width: 20%; vertical-align: middle;">
                        @php
                            $logoPath = public_path('assets/website/header_logo_v2.png');
                            $logoData = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
                        @endphp
                        @if($logoData)
                            <img src="{{ $logoData }}" style="height: 32px;" alt="Logo">
                        @endif
                    </td>
                    <td style="width: 60%; vertical-align: middle; text-align: center;">
                        <h1 class="header-title" style="white-space: nowrap;">Verification Summary</h1>
                    </td>
                    <td style="width: 20%; text-align: right; vertical-align: middle;">
                        <span class="verified-pill">
                            {{ $profile->isVerified() ? 'Verified Member' : 'Under Review' }}
                        </span>
                    </td>

                </tr>

            </table>
        </div>

        <!-- Profile Area -->
        <div class="profile-area">
            <table class="layout-table">
                <tr>
                    <!-- Avatar -->
                    <td style="width: 22%;">
                        @php 
                            $profilePic = $driver->avatar ?: ($profile->profile_picture ?? null);
                            $avatarPath = ($profilePic) ? storage_path('app/public/'.$profilePic) : null;
                            $avatarData = ($avatarPath && file_exists($avatarPath)) 
                                ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($avatarPath)) 
                                : null;
                        @endphp
                        @if($avatarData)
                            <img src="{{ $avatarData }}" class="avatar">
                        @else
                            <div class="avatar" style="background: #ff6a00; color: white; text-align: center; line-height: 120px; font-size: 50px; font-weight: 800;">
                                {{ substr($driver->name, 0, 1) }}
                            </div>
                        @endif
                    </td>

                    <!-- Basic Info -->
                    <td style="width: 78%; padding-left: 15px;">

                        <h2 class="driver-name">{{ $driver->name }}</h2>
                        <span class="partner-id">Partner ID: #{{ str_pad($driver->id, 5, '0', STR_PAD_LEFT) }}</span>
                        
                        <!-- Stats Mini-Table -->
                        <table class="layout-table" style="margin-bottom: 15px;">
                            <tr>
                                <td style="width: 33%">
                                    <div class="stat-label">Phone No</div>
                                    <div class="stat-value">{{ $driver->phone }}</div>
                                </td>
                                <td style="width: 33%">
                                    <div class="stat-label">Birth Date</div>
                                    <div class="stat-value">{{ $profile->date_of_birth ? $profile->date_of_birth->format('d M Y') : '-' }}</div>
                                </td>
                                <td style="width: 33%">
                                    <div class="stat-label">Emergency</div>
                                    <div class="stat-value">{{ $profile->emergency_contact ?: '-' }}</div>
                                </td>
                            </tr>
                        </table>

                        <!-- Address Mini-Table -->
                        <table class="layout-table">
                            <tr>
                                <td style="width: 48%; padding-right: 2%;">
                                    <div class="address-box">
                                        <div class="stat-label">Present Address</div>
                                        <div style="font-size: 10px; margin-top: 2px;">{{ $profile->present_address }}</div>
                                    </div>
                                </td>
                                <td style="width: 48%; padding-left: 2%;">
                                    <div class="address-box">
                                        <div class="stat-label">Permanent Address</div>
                                        <div style="font-size: 10px; margin-top: 2px;">{{ $profile->permanent_address }}</div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Verification Checks Section -->
        <div class="section-header">Verification Checks</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 40%">VERIFICATION TYPE</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $license = $docMap['license'] ?? null;
                    $nid = $docMap['nid'] ?? null;
                @endphp
                <tr>
                    <td><strong>Identity (NID)</strong></td>
                    <td>{{ $nid ? $nid->created_at->format('d M Y') : '-' }}</td>
                    <td>{{ $nid ? $nid->updated_at->format('d M Y') : '-' }}</td>
                    <td>
                        <span class="status-badge {{ $nid && $nid->status === 'approved' ? 'status-success' : '' }}">
                            {{ strtoupper($nid->status ?? 'PENDING') }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Driving License</strong></td>
                    <td>{{ $license ? $license->created_at->format('d M Y') : '-' }}</td>
                    <td>{{ $license ? $license->updated_at->format('d M Y') : '-' }}</td>
                    <td>
                        <span class="status-badge {{ $license && $license->status === 'approved' ? 'status-success' : '' }}">
                            {{ strtoupper($license->status ?? 'PENDING') }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Reference Check</strong></td>
                    <td>-</td>
                    <td>-</td>
                    <td>
                        @php
                            $allRefsVerified = $references->count() > 0 && $references->every(fn($r) => $r->status === 'verified');
                        @endphp
                        <span class="status-badge {{ $allRefsVerified ? 'status-success' : '' }}">
                            {{ $allRefsVerified ? 'APPROVED' : 'PENDING' }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Document Gallery Section -->
        <div class="section-header">Documents Attachment</div>
        <table class="layout-table">
            <tr>
                @php
                    $pixelImg = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8/5+hHgAHggJ/PchI7wAAAABJRU5ErkJggg==';
                    
                    $licensePath = ($license && $license->file_path) ? storage_path('app/public/'.$license->file_path) : null;
                    $licenseData = ($licensePath && file_exists($licensePath)) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($licensePath)) : $pixelImg;

                    $nidPath = ($nid && $nid->file_path) ? storage_path('app/public/'.$nid->file_path) : null;
                    $nidData = ($nidPath && file_exists($nidPath)) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($nidPath)) : $pixelImg;
                @endphp
                
                <td style="width: 32%;">
                    <div class="doc-item">
                        <img src="{{ $licenseData }}" class="doc-img" style="object-fit: contain;">
                        <div class="doc-label">DRIVING LICENSE</div>
                    </div>
                </td>
                <td style="width: 32%; padding: 0 1%;">
                    <div class="doc-item">
                        <img src="{{ $nidData }}" class="doc-img" style="object-fit: contain;">
                        <div class="doc-label">NID FRONT</div>
                    </div>
                </td>
                <td style="width: 32%;">
                    <div class="doc-item">
                        <img src="{{ $pixelImg }}" class="doc-img" style="object-fit: contain;">
                        <div class="doc-label">NID BACK</div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- References Section -->
        <div class="section-header">Verification References</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">SN</th>
                    <th>Relation</th>
                    <th>REFERENCE NAME</th>
                    <th>Contact Number</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($references as $index => $ref)
                <tr>
                    <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td style="font-weight: 600;">{{ strtoupper($ref->relation) }}</td>
                    <td>{{ $ref->name }}</td>
                    <td>{{ $ref->contact_number }}</td>
                    <td>
                        <span class="status-badge {{ $ref->status === 'verified' ? 'status-success' : '' }}">
                            {{ strtoupper($ref->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #999; padding: 20px;">No references data available</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer -->
        <table class="layout-table footer-bar">
            <tr>
                <td style="font-size: 10px; font-weight: 700;">THREE REFERENCES VERIFICATION</td>
                <td style="text-align: right; font-size: 8px; color: #aaa;">Generated: {{ now()->format('d M Y, h:i A') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
