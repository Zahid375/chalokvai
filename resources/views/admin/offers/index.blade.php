@extends('admin.layouts.main')

@section('title', 'Manage Offers')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Offers</h1>
        <a href="{{ route('admin.offers.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Create Offer
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Coupon & Offers List</h6>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered hover-table" id="offersTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Validity</th>
                            <th>Usage</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($offers as $offer)
                            <tr>
                                <td class="font-weight-bold text-dark">{{ $offer->code }}</td>
                                <td>{{ ucfirst($offer->type) }}</td>
                                <td>
                                    @if($offer->type == 'flat')
                                        ৳{{ number_format($offer->value, 2) }}
                                    @else
                                        {{ $offer->value }}%
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted">
                                        {{ $offer->starts_at ? $offer->starts_at->format('M d, Y') : 'Anytime' }} - 
                                        {{ $offer->ends_at ? $offer->ends_at->format('M d, Y') : 'Forever' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        Limit: {{ $offer->usage_limit ?? '∞' }}<br>
                                        Used: {{ $offer->usage_count ?? 0 }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input status-toggle" 
                                               id="customSwitch{{ $offer->id }}" 
                                               data-id="{{ $offer->id }}"
                                               {{ $offer->active ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customSwitch{{ $offer->id }}">
                                            <span class="badge {{ $offer->active ? 'badge-success' : 'badge-secondary' }}">
                                                {{ $offer->active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.offers.edit', $offer->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.offers.destroy', $offer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this offer?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $offers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .hover-table tbody tr:hover {
        background-color: rgba(0,0,0,.02);
    }
    .custom-control-label {
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        $('.status-toggle').change(function() {
            const id = $(this).data('id');
            const isActive = $(this).is(':checked');
            const badge = $(this).siblings('label').find('.badge');
            
            $.ajax({
                url: `/admin/offers/${id}/toggle-status`,
                type: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        if (response.active) {
                            badge.removeClass('badge-secondary').addClass('badge-success').text('Active');
                        } else {
                            badge.removeClass('badge-success').addClass('badge-secondary').text('Inactive');
                        }
                    }
                },
                error: function() {
                    alert('Failed to update status');
                    // Revert toggle
                    $(this).prop('checked', !isActive);
                }
            });
        });
    });
</script>
@endpush
