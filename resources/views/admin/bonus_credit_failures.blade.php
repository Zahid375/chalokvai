@extends('admin.layouts.main')

@section('title', 'Bonus Credit Failures')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-3">Bonus Credit Failures</h1>
        <p class="text-muted">Recent failed attempts to credit bonuses. Each failure is recorded once per exception and retried by the reconciliation job.</p>

        <div class="card">
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Driver</th>
                            <th>Bonus Rule</th>
                            <th>Attempts</th>
                            <th>Last error</th>
                            <th>Error</th>
                            <th>When</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td>{{ $r->id }}</td>
                                <td>{{ $r->driver_id }}</td>
                                <td>{{ $r->bonus_rule_id }}</td>
                                <td>{{ $r->attempts ?? 0 }}</td>
                                <td style="max-width:320px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $r->last_error }}</td>
                                <td style="max-width:480px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $r->error_message }}</td>
                                <td>{{ $r->created_at }}</td>
                                <td style="white-space:nowrap;">
                                    <form method="POST" action="{{ route('admin.bonus-credit-failures.retry', $r->id) }}" style="display:inline-block;">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-primary">Retry</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.bonus-credit-failures.resolve', $r->id) }}" style="display:inline-block;margin-left:6px;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-success">Mark Resolved</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No recent failures</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection


