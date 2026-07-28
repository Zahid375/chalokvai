@extends('layouts.app')

@section('content')
    <div class="container" style="max-width:720px;margin:28px auto;">
        <div class="card" style="padding:18px;background:#fff;border-radius:8px;">
            <h2>Request Withdrawal</h2>
            <p>Available balance: <strong>৳{{ number_format($available ?? 0, 2) }}</strong></p>

            @php
                $minWithdraw = $minWithdraw ?? 0;
            @endphp

            <form id="withdrawForm" method="POST" action="{{ route('driver.withdraws.store') }}">
                @csrf
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" required
                        class="form-control" value="{{ old('amount', number_format($available ?? 0, 2, '.', '')) }}" />
                    <small class="form-text text-muted">Minimum withdraw: ৳{{ number_format($minWithdraw, 2) }}</small>
                    @error('amount')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div style="margin-top:12px;display:flex;gap:8px;">
                    <button id="submitBtn" type="submit" class="btn btn-primary">Submit request</button>
                    <a href="{{ route('driver.earnings') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function() {
            const available = parseFloat("{{ number_format($available ?? 0, 2, '.', '') }}");
            const minWithdraw = parseFloat("{{ number_format($minWithdraw ?? 0, 2, '.', '') }}");
            const amountInput = document.getElementById('amount');
            const submitBtn = document.getElementById('submitBtn');

            function validate() {
                const val = parseFloat(amountInput.value) || 0;
                if (val <= 0 || val < minWithdraw || val > available) {
                    submitBtn.disabled = true;
                } else {
                    submitBtn.disabled = false;
                }
            }

            amountInput.addEventListener('input', validate);
            document.addEventListener('DOMContentLoaded', validate);
        })();
    </script>
@endsection
