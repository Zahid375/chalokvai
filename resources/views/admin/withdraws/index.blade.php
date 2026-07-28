@extends('admin.layouts.main')

@section('title', 'Withdraw Requests')

@section('content')
    @can('withdraw.view')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Withdraw Requests</h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Requests</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Driver</th>
                                    <th class="text-right">Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $r)
                                    <tr>
                                        <td>{{ $r->id }}</td>
                                        <td>{{ optional(\App\Models\User::find($r->driver_id))->name ?? $r->driver_id }}</td>
                                        <td class="text-right">৳{{ number_format($r->amount, 2) }}</td>
                                        <td>{{ ucfirst($r->status) }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.withdraws.update', $r->id) }}"
                                                class="withdraw-action-form d-inline">
                                                @csrf
                                                <div class="input-group">
                                                    <select name="action"
                                                        class="form-control form-control-sm withdraw-action-select">
                                                        @can('withdraw.approve')
                                                        <option value="approve">Approve</option> @endcan
                                                        @can('withdraw.reject')
                                                        <option value="reject">Reject</option> @endcan
                                                        @can('withdraw.paid')
                                                        <option value="paid">Mark Paid</option> @endcan
                                                    </select>
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $requests->links() }}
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