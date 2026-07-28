@extends('admin.layouts.main')

@section('title', 'Driver Wallet')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Wallet — {{ $driver->name }}</h1>
            <div>
                <form method="POST" action="{{ route('admin.wallets.reconcile', $driver->id) }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary">Reconcile to ledger</button>
                </form>
                <a href="{{ route('admin.wallets.index') }}" class="btn btn-sm btn-secondary">Back to list</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Balance</h5>
                        <p class="h4">৳{{ number_format($wallet->balance ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Transactions</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Description / Meta</th>
                                        <th>Direction</th>
                                        <th class="text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transactions as $tx)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($tx->created_at)->format('M d, Y H:i') }}</td>
                                            <td>{{ $tx->type }}</td>
                                            <td>
                                                @if (!empty($tx->description))
                                                    {{ $tx->description }}
                                                @else
                                                    @if (is_array($tx->meta))
                                                        <pre class="small mb-0">{{ json_encode($tx->meta) }}</pre>
                                                    @else
                                                        {{ $tx->meta ?? '' }}
                                                    @endif
                                                @endif
                                            </td>
                                            <td>{{ ucfirst($tx->direction) }}</td>
                                            <td class="text-right">{{ number_format($tx->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $transactions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
