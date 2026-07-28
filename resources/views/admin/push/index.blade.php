@extends('admin.layouts.main')
@section('title', 'Push Notifications')
@section('content')
    @can('push.view')
    <div class="container-fluid">
        <div class="py-3">
            <h1 class="h3">Push Notifications</h1>
            <p class="text-muted small">Manage registered push tokens and send notifications (FCM & Web Push)</p>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-2 mb-3">
                    <button id="selectAllBtn" class="btn btn-sm btn-outline-primary">Select All</button>
                    @can('push.send_bulk')
                    <button id="sendSelectedBtn" class="btn btn-sm btn-primary">Send Selected</button>
                    @endcan
                    <div class="ml-auto">
                        <a href="{{ url('admin/push') }}" class="btn btn-sm btn-secondary">Refresh</a>
                    </div>
                </div>

                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectPage"></th>
                            <th>ID</th>
                            <th>Driver Name</th>
                            <th>Platform</th>
                            <th>Token</th>
                            <th>Active</th>
                            <th>Last seen</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tokens as $t)
                            <tr data-id="{{ $t->id }}">
                                <td><input type="checkbox" class="rowCheckbox" value="{{ $t->id }}"></td>
                                <td>{{ $t->id }}</td>
                                <td>{{ optional($t->user)->name ?? $t->user_id }}</td>
                                <td>{{ $t->platform }}</td>
                                <td style="max-width:360px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $t->token }}</td>
                                <td>{{ $t->is_active ? 'Yes' : 'No' }}</td>
                                <td>{{ $t->last_seen_at }}</td>
                                <td>
                                    @can('push.send_individual')
                                    <button class="btn btn-sm btn-outline-success sendRowBtn"
                                        data-id="{{ $t->id }}">Send</button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div>{{ $tokens->links() }}</div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal" tabindex="-1" id="pushModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Send Push</h5>
                        <button type="button" class="close" onclick="hidePushModal()">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input id="modalTitle" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Body</label>
                            <input id="modalBody" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Additional JSON data (optional)</label>
                            <textarea id="modalData" class="form-control" rows="3" placeholder='{"key":"value"}'></textarea>
                        </div>
                        <div id="modalResult" style="white-space:pre-wrap;margin-top:8px;"></div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" onclick="hidePushModal()">Cancel</button>
                        <button class="btn btn-primary" id="modalSendBtn">Send</button>
                    </div>
                </div>
            </div>
        </div>
    @else
    <div class="container-fluid">
        <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
    </div>
    @endcan
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectPage = document.getElementById('selectPage');
            selectPage && selectPage.addEventListener('change', function () {
                document.querySelectorAll('.rowCheckbox').forEach(cb => cb.checked = selectPage.checked);
            });

            document.getElementById('selectAllBtn').addEventListener('click', function () {
                const all = [...document.querySelectorAll('.rowCheckbox')];
                const anyUnchecked = all.some(cb => !cb.checked);
                all.forEach(cb => cb.checked = anyUnchecked);
            });

            document.getElementById('sendSelectedBtn').addEventListener('click', function () {
                const ids = [...document.querySelectorAll('.rowCheckbox:checked')].map(i => i.value);
                if (!ids.length) { alert('No rows selected'); return; }
                showPushModal({ ids });
            });

            document.querySelectorAll('.sendRowBtn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    showPushModal({ id });
                });
            });

            window.showPushModal = function (opts) {
                window._pushTargets = opts;
                document.getElementById('modalTitle').value = 'Test notification';
                document.getElementById('modalBody').value = 'Hello from admin';
                document.getElementById('modalData').value = '';
                document.getElementById('modalResult').textContent = '';
                document.getElementById('pushModal').style.display = 'block';
            };
            window.hidePushModal = function () { document.getElementById('pushModal').style.display = 'none'; };

            document.getElementById('modalSendBtn').addEventListener('click', async function () {
                const title = document.getElementById('modalTitle').value.trim();
                const body = document.getElementById('modalBody').value.trim();
                let data = {};
                try { data = JSON.parse(document.getElementById('modalData').value || '{}'); } catch (e) { alert('Invalid JSON'); return; }

                const targets = window._pushTargets;
                const payload = { title, body, data };

                if (targets.ids) {
                    // bulk
                    const resp = await fetch('{{ url('admin/push/send-bulk') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content') },
                        body: JSON.stringify({ ids: targets.ids, title, body, data })
                    });
                    const j = await resp.json();
                    document.getElementById('modalResult').textContent = JSON.stringify(j, null, 2);
                    return;
                }

                const id = targets.id;
                const resp = await fetch('{{ url('admin/push/send-single') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content') },
                    body: JSON.stringify({ id, title, body, data })
                });
                const j = await resp.json();
                document.getElementById('modalResult').textContent = JSON.stringify(j, null, 2);
            });
        });
    </script>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inject platform filter control into the controls area
            try {
                const controls = document.querySelector('.card-body .d-flex');
                if (controls) {
                    const wrapper = document.createElement('div');
                    wrapper.style.marginLeft = '8px';
                    wrapper.innerHTML = '<label style=\"margin-right:6px;font-weight:600;\">Filter</label><select id=\"platformFilter2\" class=\"form-control form-control-sm\" style=\"display:inline-block;width:auto;\"><option value=\"\">All</option><option value=\"web-push\">Web Push</option><option value=\"web-firebase\">Web (Firebase)</option><option value=\"android\">Android/iOS</option></select>';
                    controls.insertBefore(wrapper, controls.children[controls.children.length - 1]);
                    const pf = document.getElementById('platformFilter2');
                    pf.addEventListener('change', function () {
                        const v = this.value;
                        const url = new URL(window.location.href);
                        if (v) url.searchParams.set('platform', v); else url.searchParams.delete('platform');
                        window.location.href = url.toString();
                    });
                }
            } catch (e) { }

            // Add View button to each row (reads full token from token cell)
            document.querySelectorAll('table.table tbody tr').forEach(tr => {
                try {
                    const cells = tr.querySelectorAll('td');
                    if (cells.length < 1) return;
                    const tokenCell = cells[4]; // token column index
                    const actionCell = cells[cells.length - 1];
                    if (!tokenCell || !actionCell) return;
                    const viewBtn = document.createElement('button');
                    viewBtn.className = 'btn btn-sm btn-outline-primary';
                    viewBtn.style.marginRight = '6px';
                    viewBtn.textContent = 'View';
                    viewBtn.addEventListener('click', function () {
                        const token = tokenCell.textContent.trim();
                        showTokenModal(token);
                    });
                    actionCell.insertBefore(viewBtn, actionCell.firstChild);
                } catch (e) { }
            });

            // Token modal helper
            function ensureTokenModal() {
                let modal = document.getElementById('viewTokenModal');
                if (!modal) {
                    modal = document.createElement('div');
                    modal.id = 'viewTokenModal';
                    modal.className = 'modal';
                    modal.innerHTML = '<div class=\"modal-dialog\"><div class=\"modal-content\"><div class=\"modal-header\"><h5 class=\"modal-title\">Token</h5><button type=\"button\" class=\"close\" onclick=\"document.getElementById(\\'viewTokenModal\\').style.display=\\'none\\'\">&times;</button></div><div class=\"modal-body\"><pre id=\"viewTokenPre\" style=\"white-space:pre-wrap;\"></pre></div><div class=\"modal-footer\"><button class=\"btn btn-sm btn-secondary\" onclick=\"document.getElementById(\\'viewTokenModal\\').style.display=\\'none\\'\">Close</button><button class=\"btn btn-sm btn-primary\" id=\"copyTokenBtn2\">Copy</button></div></div></div>';
                    document.body.appendChild(modal);
                    document.getElementById('copyTokenBtn2').addEventListener('click', function () {
                        const text = document.getElementById('viewTokenPre').textContent;
                        navigator.clipboard.writeText(text).then(() => alert('Copied'));
                    });
                }
                return modal;
            }

            window.showTokenModal = function (token) {
                const modal = ensureTokenModal();
                document.getElementById('viewTokenPre').textContent = token;
                modal.style.display = 'block';
            };
        });
    </script>
@endpush