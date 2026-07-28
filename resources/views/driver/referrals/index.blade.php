<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Your Referrals - Chalok Vai</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    @include('partials.pwa_tags')
    <style>
        .referrals-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .invite-card {
            background: #fff;
            padding: 12px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
        }

        .invite-card input[type="tel"] {
            flex: 1;
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }

        .btn-invite {
            background: #2563eb;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }

        .referrals-table-wrap {
            background: #fff;
            padding: 12px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body>
    <div class="container" style="max-width:980px;margin:22px auto;">
        <div class="referrals-header">
            <div>
                <h2>Your Referrals</h2>
                <p class="text-muted">Invite friends and see the status of your referrals.</p>
            </div>
            <div>
                <a href="{{ route('driver.home') }}" class="btn-secondary" style="margin-right:8px;"><i
                        class="fas fa-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="invite-card" id="inviteCard">
            <input type="tel" id="referralPhone" placeholder="Enter friend's phone number" maxlength="32">
            <button class="btn-invite" id="sendInviteBtn">
                <i class="fas fa-paper-plane"></i>
                <span>Send Invite</span>
            </button>
        </div>

        <div class="referrals-table-wrap">
            <table id="referralsTable" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Complete Trips</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($referrals as $ref)
                        <tr id="ref-{{ $ref->id }}">
                            <td>{{ $loop->iteration + ($referrals->currentPage() - 1) * $referrals->perPage() }}</td>
                            <td>{{ $ref->referral_phone }}</td>
                            <td>{{ ucfirst($ref->status) }}</td>
                            <td>{{ $ref->complete_trip }}</td>
                            <td>{{ $ref->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:10px;">
                {{ $referrals->links() }}
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $(document).ready(function() {
            $('#referralsTable').DataTable({
                paging: false,
                searching: true,
                info: false,
                ordering: true,
                columnDefs: [{
                    orderable: false,
                    targets: 0
                }]
            });

            $('#sendInviteBtn').on('click', function(e) {
                e.preventDefault();
                sendInvite();
            });
        });

        function showToast(message) {
            alert(message);
        }

        function sendInvite() {
            const phone = document.getElementById('referralPhone').value.trim();
            if (!phone) {
                showToast('Please enter a phone number');
                return;
            }

            const btn = document.getElementById('sendInviteBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending';

            fetch('{{ route('driver.invite') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify({
                        phone: phone
                    })
                }).then(r => r.json())
                .then(data => {
                    if (data.success) {
                        // Prepend to table (simple approach)
                        const tbody = document.querySelector('#referralsTable tbody');
                        const rowCount = tbody.rows.length + 1;
                        const now = 'just now';
                        const tr = document.createElement('tr');
                        tr.innerHTML = `<td>${rowCount}</td><td>${phone}</td><td>Pending</td><td>0</td><td>${now}</td>`;
                        tbody.insertBefore(tr, tbody.firstChild);

                        // Clear input
                        document.getElementById('referralPhone').value = '';
                        showToast('Invite recorded');
                    } else {
                        showToast(data.message || 'Failed to send invite');
                    }
                }).catch(err => {
                    console.error(err);
                    showToast('Something went wrong');
                }).finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i> <span>Send Invite</span>';
                });
        }
    </script>
</body>

</html>
