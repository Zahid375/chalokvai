@extends('admin.layouts.main')

@section('title','Saved City Import Logs')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-3">Saved City Import Logs</h1>
        <div class="card">
            <div class="card-body">
                <form class="mb-3 d-flex gap-2">
                    <select id="filterStatus" class="form-control" style="width:200px;">
                        <option value="">All statuses</option>
                        <option value="failed">failed</option>
                        <option value="success">success</option>
                    </select>
                    <button type="button" id="applyFilter" class="btn btn-primary">Filter</button>
                </form>

                <div id="logsTableWrapper">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Saved City</th>
                                <th>OSM ID</th>
                                <th>Status</th>
                                <th>Attempts</th>
                                <th>Error</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $row)
                                <tr data-log-id="{{ $row->id }}">
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $cities[$row->saved_city_id] ?? ('#'.$row->saved_city_id) }}</td>
                                    <td>{{ $row->osm_id }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td>{{ $row->attempts }}</td>
                                    <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $row->error }}</td>
                                    <td>{{ $row->created_at }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary retry-btn">Retry</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $logs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('applyFilter').addEventListener('click', function(){
    const s = document.getElementById('filterStatus').value;
    const url = new URL(window.location.href);
    if (s) url.searchParams.set('status', s); else url.searchParams.delete('status');
    window.location.href = url.toString();
});

document.querySelectorAll('.retry-btn').forEach(btn => {
    btn.addEventListener('click', async function(){
        const tr = this.closest('tr');
        const id = tr.getAttribute('data-log-id');
        if (!confirm('Retry import for log #' + id + '?')) return;
        this.disabled = true;
        try {
            const resp = await fetch(`/admin/settings/saved-cities/import-logs/${id}/retry`, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'},
                credentials: 'same-origin'
            });
            const json = await resp.json();
            if (!resp.ok) {
                alert('Retry failed: ' + (json.error || resp.statusText));
                this.disabled = false;
                return;
            }
            alert(json.msg || json.success ? 'Retry succeeded' : 'Retry finished');
            window.location.reload();
        } catch (e) {
            alert('Exception: ' + e.message);
            this.disabled = false;
        }
    });
});
</script>
@endpush


