@extends('admin.layouts.main')

@section('title', 'Driver Referrals')
@section('content')
    @can('driver_referral.view')
        <div class="container-fluid">
            <h1 class="h3 mb-4">Driver Referrals</h1>

            @push('styles')
                <style>
                    .stat-card {
                        border: none;
                        border-radius: 15px;
                        color: white;
                        position: relative;
                        overflow: hidden;
                        height: 100%;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                        transition: transform 0.2s;
                    }

                    .stat-card:hover {
                        transform: translateY(-5px);
                    }

                    .stat-card-body {
                        padding: 15px;
                        /* Reduced from 25px */
                        position: relative;
                        z-index: 2;
                    }

                    .stat-card .bg-shape {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.15);
                        z-index: 1;
                    }

                    /* Blue Card */
                    .card-blue {
                        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                        /* Tailwind blue-500 to blue-600 */
                    }

                    /* Green Card */
                    .card-green {
                        background: linear-gradient(135deg, #4ade80 0%, #16a34a 100%);
                        /* Tailwind green-400 to green-600 */
                    }

                    /* Orange Card */
                    .card-orange {
                        background: linear-gradient(135deg, #facc15 0%, #ca8a04 100%);
                        /* Tailwind yellow-400 to yellow-600 */
                    }

                    .stat-card .icon-right {
                        position: absolute;
                        right: 15px;
                        top: 50%;
                        transform: translateY(-50%);
                        opacity: 0.8;
                        font-size: 1.5rem;
                        /* Reduced from 2.5rem */
                    }

                    /* Decorative Circles */
                    .stat-card-circle-1 {
                        width: 100px;
                        height: 100px;
                        bottom: -30px;
                        right: -30px;
                    }

                    .stat-card-circle-2 {
                        width: 60px;
                        height: 60px;
                        bottom: 40px;
                        right: 40px;
                    }

                    .stat-label {
                        font-size: 0.8rem;
                        font-weight: 600;
                        opacity: 0.9;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                        margin-bottom: 2px;
                    }

                    .stat-value {
                        font-size: 1.4rem;
                        /* Reduced from 2.2rem */

                        font-weight: 700;
                    }
                </style>
            @endpush

            <!-- Stats Cards -->
            <div class="row mb-4">
                <!-- Total Invites - Green (as per screenshot 1st card) -->
                <div class="col-md-4 mb-3">
                    <div class="stat-card card-green">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div class="stat-label">Total Invited</div>
                            <div class="stat-value">{{ $totalInvites }}</div>
                            <i class="fas fa-paper-plane icon-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Registered - Blue (as per screenshot 2nd card) -->
                <div class="col-md-4 mb-3">
                    <div class="stat-card card-blue">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div class="stat-label">Total Registered</div>
                            <div class="stat-value">{{ $totalRegistered }}</div>
                            <i class="fas fa-check-circle icon-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Pendings - Orange (as per screenshot 3rd card) -->
                <div class="col-md-4 mb-3">
                    <div class="stat-card card-orange">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div class="stat-label">Total Pendings</div>
                            <div class="stat-value">{{ $totalPending }}</div>
                            <i class="fas fa-clock icon-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Referrals List -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Referral List</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse ($referrals as $referral)
                            <div class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                                <!-- Left: Driver Info -->
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        @php
                                            $avatar = $referral->referrer?->avatar;
                                            $name = $referral->referrer?->name ?? 'Unknown Driver';
                                        @endphp
                                        @if ($avatar)
                                            <img src="{{ asset('storage/' . $avatar) }}" alt="{{ $name }}" class="rounded-circle"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-gray-200 d-flex align-items-center justify-content-center text-gray-600 font-weight-bold"
                                                style="width: 50px; height: 50px; font-size: 1.2rem;">
                                                {{ strtoupper(substr($name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-weight-bold text-gray-800">{{ $name }}</div>
                                        <div class="small text-gray-500">
                                            {{ $referral->referrer?->phone ?? 'No Phone' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Middle: Invited Phone -->
                                <div class="text-center">
                                    <div class="text-xs font-weight-bold text-uppercase text-gray-500 mb-1">Invited Phone</div>
                                    <div class="font-weight-bold">{{ $referral->referral_phone }}</div>
                                </div>

                                <!-- Right: Status -->
                                <div class="text-right" style="min-width: 100px;">
                                    @if ($referral->referred_user_id)
                                        <span class="badge badge-success px-3 py-2" style="font-size: 0.85rem;">Registered</span>
                                    @else
                                        <span class="badge badge-warning px-3 py-2" style="font-size: 0.85rem;">Pending</span>
                                    @endif
                                    <div class="small text-gray-400 mt-1">{{ $referral->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 text-gray-500">
                                <i class="fas fa-users fa-3x mb-3 text-gray-300"></i>
                                <p class="mb-0">No driver referrals found.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($referrals->hasPages())
                        <div class="card-footer py-3">
                            {{ $referrals->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection