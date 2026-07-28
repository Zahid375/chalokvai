@extends('admin.layouts.main')

@section('title', 'Customer Profile')

@section('content')
    <div class="container-fluid position-relative">
        <div class="d-flex align-items-center mb-3" style="gap: 1rem;">
            <h4 class="mb-0">{{ $customer->name }}</h4>
            <span class="text-muted small">Added on {{ $customer->created_at->format('d.m.Y') }}</span>
        </div>

        <!-- Top-right Delete button -->
        <button class="btn btn-light border text-danger position-absolute" style="top: 0; right: 0;" data-toggle="modal"
            data-target="#confirmDeleteModal">
            <i class="fas fa-trash"></i> Delete
        </button>

        <div class="row g-4 mt-2">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="rounded overflow-hidden mb-3"
                            style="width: 100%; max-width: 320px; margin: 0 auto; aspect-ratio: 4/5; background: #f8f9fa; display:flex; align-items:center; justify-content:center;">
                            @php $avatar = $customer->avatar ? asset('storage/'.$customer->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($customer->name).'&background=E9ECEF&color=495057&size=256'; @endphp
                            <img src="{{ $avatar }}" alt="Profile Image" class="img-fluid"
                                style="object-fit: cover; width:100%; height:100%;">
                        </div>
                        <form id="avatarForm" action="{{ route('admin.customers.avatar', $customer->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center"
                                onclick="event.preventDefault(); document.getElementById('changePhoto').click();">
                                <i class="far fa-image mr-2 me-2" style="margin-right: .5rem;"></i>
                                <span>Change Profile Image</span>
                            </button>
                            <input type="file" id="changePhoto" name="avatar" class="d-none" accept="image/*">
                        </form>
                    </div>
                </div>

                {{-- Role section (onboarding removed) below the profile image --}}
                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-body">
                        <label class="form-label small text-muted">Role</label>
                        <div class="form-select">Customer</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                {{-- Customer Details to the right, read-only initially with Edit button --}}
                <div class="card shadow-sm border-0 mb-4" id="customerDetailsCard">
                    <div class="card-body position-relative">
                        <h6 class="text-muted mb-3">Customer Details</h6>
                        <hr class="mt-0 mb-3">
                        <button id="editDetailsBtn" class="btn btn-sm btn-primary position-absolute"
                            style="top: 1rem; right: 1rem;">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <!-- Read-only view -->
                        <div id="detailsView">
                            <div class="mb-3">
                                <div class="text-muted small">Full Name</div>
                                <div class="fw-semibold" style="font-size: 1.05rem;">{{ $customer->name }}</div>
                            </div>
                            <div class="mb-3">
                                <div class="text-muted small">Email Address</div>
                                <div class="fw-semibold" style="font-size: 1.05rem;">{{ $customer->email ?? '-' }}</div>
                            </div>
                            <div class="mb-3">
                                <div class="text-muted small">Phone Number</div>
                                <div class="fw-semibold" style="font-size: 1.05rem;">{{ $customer->phone ?? '-' }}</div>
                            </div>
                            <div class="mb-1">
                                <div class="text-muted small">Status</div>
                                <span
                                    class="badge text-white {{ ($customer->status ?? 'inactive') === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($customer->status ?? 'inactive') }}</span>
                            </div>
                        </div>

                        <!-- Editable form (hidden by default) -->
                        <form id="detailsForm" action="{{ route('admin.customers.update', $customer->id) }}" method="POST"
                            class="d-none">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label small text-muted">Full Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $customer->name) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Email Address</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $customer->email) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Phone Number</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $customer->phone) }}">
                            </div>
                            <div class="d-flex" style="gap: .75rem;">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" id="cancelEditBtn" class="btn btn-light border">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Bookings --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="text-muted mb-0">Bookings</h6>
                            <div class="input-group" style="max-width: 280px;">
                                <input type="text" id="bookingIdSearch" class="form-control"
                                    placeholder="Search by Booking ID">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>

                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0" id="bookingListTable">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Service Type</th>
                                        <th>Trip Type</th>
                                        <th>Payment Status</th>
                                        <th class="text-end">Actual Fare</th>
                                        <th>Feedback</th>
                                        <th>Date/Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings ?? [] as $b)
                                        <tr>
                                            <td class="booking-id">#{{ $b->id }}</td>
                                            <td>{{ $b->service_type ?? '-' }}</td>
                                            <td>{{ $b->trip_type ?? '-' }}</td>
                                            <td>
                                                @php $ps = strtolower($b->payment_status ?? ''); @endphp
                                                <span
                                                    class="badge {{ $ps === 'paid' ? 'bg-success' : ($ps === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ ucfirst($b->payment_status ?? 'N/A') }}</span>
                                            </td>
                                            <td class="text-end">
                                                {{ $b->actual_fare !== null ? number_format($b->actual_fare, 2) : '-' }}
                                            </td>
                                            <td class="text-truncate" style="max-width: 220px;"
                                                title="{{ $b->feedback }}">
                                                {{ $b->feedback ? \Illuminate\Support\Str::limit($b->feedback, 40) : '-' }}
                                            </td>
                                            <td>{{ optional($b->created_at)->format('d M Y, h:i A') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No bookings found for this
                                                customer.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete confirmation modal with password -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteLabel">Confirm Deletion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>Please enter your password to confirm deleting this customer.</p>
                        <input type="password" name="password" class="form-control" placeholder="Your password"
                            required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const editBtn = document.getElementById('editDetailsBtn');
            const cancelBtn = document.getElementById('cancelEditBtn');
            const viewEl = document.getElementById('detailsView');
            const formEl = document.getElementById('detailsForm');
            const changePhoto = document.getElementById('changePhoto');
            const avatarForm = document.getElementById('avatarForm');
            const bookingIdSearch = document.getElementById('bookingIdSearch');
            const bookingTable = document.getElementById('bookingListTable');
            if (editBtn) {
                editBtn.addEventListener('click', function() {
                    viewEl.classList.add('d-none');
                    formEl.classList.remove('d-none');
                });
            }
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    formEl.classList.add('d-none');
                    viewEl.classList.remove('d-none');
                });
            }
            if (changePhoto && avatarForm) {
                changePhoto.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        avatarForm.submit();
                    }
                });
            }
            if (bookingIdSearch && bookingTable) {
                bookingIdSearch.addEventListener('input', function() {
                    const filter = this.value.trim().toLowerCase();
                    const rows = bookingTable.querySelectorAll('tbody tr');
                    rows.forEach(row => {
                        const idCell = row.querySelector('.booking-id');
                        if (!idCell) return;
                        const text = idCell.textContent.toLowerCase();
                        row.style.display = text.includes(filter) ? '' : 'none';
                    });
                });
            }
        })();
    </script>
@endpush
