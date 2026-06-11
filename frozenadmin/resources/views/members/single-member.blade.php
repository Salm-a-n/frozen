@extends('layouts.app')
@section('content')

<div class="container mt-4">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(() => {
            let alert = document.querySelector('.alert-success');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>
    @endif

    <!-- Alert for AJAX updates -->
    <div id="ajaxAlert" style="display: none; position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;"></div>

    <div class="card p-4 shadow">
        <h4 class="text-primary mb-3">Member Details</h4>

        <p><strong>Name:</strong> {{ $singleMember->username }}</p>
        <p><strong>Email:</strong> {{ $singleMember->email }}</p>
        <p><strong>Phone:</strong> {{ $singleMember->phone }}</p>
        <p><strong>Reward Type:</strong> {{ $singleMember->type }}</p>
        <p><strong>Reward Message:</strong> {{ $singleMember->message }}</p>

        @php
            use Carbon\Carbon;
            $format = 'Y-m-d H:i:s';
            
            $claimedDate = $singleMember->claimed_at ? Carbon::parse($singleMember->claimed_at) : null;
            $expiresAt = $singleMember->expires_at ? Carbon::parse($singleMember->expires_at) : ($claimedDate ? $claimedDate->copy()->addHours(14) : null);
            $isExpired = $expiresAt ? $expiresAt->isPast() : false;
            $isActive = !$isExpired && $singleMember->admin_status !== 'claimed';
        @endphp

        <!-- Current Status Display -->
        <div class="alert {{ $singleMember->admin_status === 'claimed' ? 'alert-success' : ($isExpired ? 'alert-danger' : 'alert-info') }} mb-3">
            <strong>Current Status:</strong>
            @if($singleMember->admin_status === 'claimed')
                <span class="fw-bold">✅ CLAIMED - Redeemed at Store</span>
            @elseif($isExpired)
                <span class="fw-bold">⛔ EXPIRED - Reward is no longer valid</span>
            @else
                <span class="fw-bold">🟢 ACTIVE - Ready to be redeemed</span>
            @endif
        </div>

        <p>
            <strong>Reward Claimed On:</strong>
            @if ($claimedDate)
                {{ $claimedDate->format($format) }}
                <br>
                <small>
                    <strong>Expires On:</strong>
                    {{ $expiresAt ? $expiresAt->format($format) : 'Not set' }}
                    @if($isExpired)
                        <span class="text-danger fw-bold"> — EXPIRED</span>
                    @else
                        <span class="text-success fw-semibold"> — Active</span>
                    @endif
                </small>
            @else
                NILL
            @endif
        </p>

        <p>
            <strong>Admin Status:</strong>
            <span id="adminStatusDisplay" class="badge {{ $singleMember->admin_status === 'claimed' ? 'bg-success' : 'bg-warning' }}">
                {{ $singleMember->admin_status === 'claimed' ? 'CLAIMED' : 'PENDING' }}
            </span>
        </p>

        <p>
            <strong>Extended Hours:</strong>
            <span id="extendedHoursDisplay">{{ $singleMember->extended_hours ?? 0 }}</span> hours
            @if ($singleMember->last_extended_at)
                <br><small>Last Extended: {{ Carbon::parse($singleMember->last_extended_at)->format($format) }}</small>
            @endif
        </p>

        <!-- Admin Control Panel -->
        <div class="card mt-4 p-3 bg-light">
            <h5 class="text-info mb-3">Admin Control Panel</h5>

            <!-- Status Dropdown -->
            <div class="mb-3">
                <label for="adminStatus" class="form-label"><strong>Update Reward Status:</strong></label>
                <select id="adminStatus" class="form-control" style="max-width: 250px;">
                    <option value="pending" {{ $singleMember->admin_status === 'pending' ? 'selected' : '' }}>⏳ Pending (Not Redeemed)</option>
                    <option value="claimed" {{ $singleMember->admin_status === 'claimed' ? 'selected' : '' }}>✅ Claimed (Redeemed at Store)</option>
                </select>
            </div>

            <!-- Time Extension Section -->
            <div class="mb-3">
                <label for="extendHours" class="form-label"><strong>Extend Reward Time (hours):</strong></label>
                <div class="input-group" style="max-width: 350px;">
                    <input type="number" id="extendHours" class="form-control" placeholder="e.g., 2, 4, 8" min="1" max="168" step="1">
                    <button class="btn btn-info" onclick="updateRewardWithExtension()" type="button">➕ Extend Time</button>
                </div>
                <small class="text-muted">Max 168 hours (7 days). Extension adds time to current expiry.</small>
            </div>

            <!-- Current Expiry Info -->
            <div class="alert {{ $isExpired ? 'alert-danger' : 'alert-info' }} mb-2">
                <strong>📅 Current Expiry Time:</strong>
                @if($expiresAt)
                    {{ $expiresAt->format($format) }}
                    @if($isExpired)
                        <span class="badge bg-danger ms-2">EXPIRED</span>
                    @else
                        <span class="badge bg-success ms-2">ACTIVE</span>
                    @endif
                @else
                    Not set
                @endif
            </div>

            <!-- Update Buttons -->
            <div class="d-flex gap-2">
                <button class="btn btn-success" onclick="updateRewardStatus()">💾 Update Status Only</button>
                <button class="btn btn-warning" onclick="resetExtension()">🔄 Reset Extension</button>
            </div>
        </div>

        <a href="{{ url('view-members') }}" class="btn btn-secondary mt-3 d-inline-block" style="width: 100px;">Back</a>
    </div>
</div>

<script>
const rewardId = {{ $singleMember->id }};
const userId = {{ $singleMember->user_id }};

function updateRewardStatus() {
    const status = document.getElementById('adminStatus').value;
    
    if (!status) {
        showAlert('Please select a status', 'warning');
        return;
    }

    updateReward(status, null);
}

function updateRewardWithExtension() {
    const status = document.getElementById('adminStatus').value;
    const extendHours = document.getElementById('extendHours').value;

    if (!status) {
        showAlert('Please select a status', 'warning');
        return;
    }

    if (!extendHours || extendHours < 1) {
        showAlert('Please enter valid hours to extend (minimum 1 hour)', 'warning');
        return;
    }

    if (confirm(`Are you sure you want to extend this reward by ${extendHours} hour(s)?`)) {
        updateReward(status, parseInt(extendHours));
    }
}

function resetExtension() {
    if (confirm('Are you sure you want to reset extension? This will set extended hours to 0.')) {
        updateReward(document.getElementById('adminStatus').value, 0, true);
    }
}

function updateReward(status, extendHours, isReset = false) {
    // Show loading state
    const btns = document.querySelectorAll('button');
    btns.forEach(btn => btn.disabled = true);

    const payload = {
        admin_status: status,
        extend_hours: extendHours,
        reset_extension: isReset
    };

    fetch(`/update-reward-status/${rewardId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let message = '✅ Reward updated successfully!';
            if (extendHours && extendHours > 0 && !isReset) {
                message = `✅ Reward extended by ${extendHours} hour(s)!`;
            } else if (isReset) {
                message = '✅ Extension reset successfully!';
            }
            showAlert(message, 'success');
            // Update display without reload
            updateDisplay(data.data);
        } else {
            showAlert('❌ Error: ' + (data.message || data.error || 'Unknown error'), 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('❌ Network error. Please try again.', 'danger');
    })
    .finally(() => {
        btns.forEach(btn => btn.disabled = false);
    });
}

function updateDisplay(data) {
    // Update status display
    const statusBadge = document.getElementById('adminStatusDisplay');
    if (data.admin_status === 'claimed') {
        statusBadge.textContent = 'CLAIMED';
        statusBadge.className = 'badge bg-success';
    } else {
        statusBadge.textContent = 'PENDING';
        statusBadge.className = 'badge bg-warning';
    }
    
    // Update extended hours
    document.getElementById('extendedHoursDisplay').textContent = data.extended_hours || 0;
    
    // Update expiry time display
    if (data.expires_at) {
        const expiryDate = new Date(data.expires_at);
        const expiryElement = document.querySelector('.alert-info, .alert-danger');
        if (expiryElement) {
            const isExpired = new Date() > expiryDate;
            expiryElement.innerHTML = `
                <strong>📅 Current Expiry Time:</strong> ${expiryDate.toLocaleString()}
                ${isExpired ? '<span class="badge bg-danger ms-2">EXPIRED</span>' : '<span class="badge bg-success ms-2">ACTIVE</span>'}
            `;
            expiryElement.className = isExpired ? 'alert alert-danger mb-2' : 'alert alert-info mb-2';
        }
    }
}

function showAlert(message, type) {
    const alertDiv = document.getElementById('ajaxAlert');
    alertDiv.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    alertDiv.style.display = 'block';

    setTimeout(() => {
        alertDiv.style.display = 'none';
    }, 5000);
}

function showEdit() {
    document.getElementById('update-form').style.display = "block";
}

function hideEdit() {
    document.getElementById('update-form').style.display = "none";
}
</script>

@endsection