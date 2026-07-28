@extends('admin.layouts.main')

@section('title', 'Driver Wallets')

@section('content')
    @can('wallet.view')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Driver Wallets</h1>
            <div class="d-flex">
                <form class="form-inline mr-2" method="GET" action="">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control bg-light border-0 small"
                            value="{{ $q ?? '' }}" placeholder="Search by name or phone">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Reconcile All button moved to table header right side --}}
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Drivers</h6>
                @php $currentUser = auth()->user(); @endphp
                @if ($currentUser && $currentUser->isAdmin())
                    @can('wallet.reconcile_all')
                    <form method="POST" action="{{ route('admin.wallets.reconcile-all') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">Reconcile All</button>
                    </form>
                    @endcan
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th class="text-right">Balance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($drivers as $d)
                                @php($w = $wallets->get($d->id))
                                <tr>
                                    <td>{{ $d->id }}</td>
                                    <td>{{ $d->name }}</td>
                                    <td>{{ $d->phone }}</td>
                                    <td class="text-right">৳{{ number_format(optional($w)->balance ?? 0, 2) }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary"
                                            href="{{ route('admin.wallets.show', $d->id) }}">View</a>
                                        @can('wallet.reconcile')
                                        <form method="POST" action="{{ route('admin.wallets.reconcile', $d->id) }}"
                                            style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Reconcile</button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $drivers->links() }}
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="container-fluid">
        <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
    </div>
    @endcan
@endsection
