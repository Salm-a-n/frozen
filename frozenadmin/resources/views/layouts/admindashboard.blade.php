@extends('layouts.app')
@section('content')
<div class="main-content p-4">
    <div class="row">
        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <p class="text-muted mb-0 fw-semibold">Total Reward Types</p>
                        <div class="metric-icon-box bg-theme-soft">
                            <i class="feather-grid"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">
                        {{ $totalRewardTypes > 0 ? $totalRewardTypes : '0' }}
                    </h3>
                    <div class="d-flex align-items-center text-success small">
                        <i class="feather-trending-up me-1"></i> Active
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <p class="text-muted mb-0 fw-semibold">Total Reward</p>
                        <div class="metric-icon-box bg-theme-soft">
                            <i class="feather-award"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">
                        {{ $totalReward > 0 ? $totalReward : '0' }}
                    </h3>
                    <div class="d-flex align-items-center text-success small">
                        <i class="feather-trending-up me-1"></i> Lifetime
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <p class="text-muted mb-0 fw-semibold">Members</p>
                        <div class="metric-icon-box bg-theme-soft">
                            <i class="feather-users"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">
                        {{ $members > 0 ? $members : '0' }}
                    </h3>
                    <div class="d-flex align-items-center text-success small">
                        <i class="feather-trending-up me-1"></i> Registered
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <p class="text-muted mb-0 fw-semibold">Franchise</p>
                        <div class="metric-icon-box bg-theme-soft">
                            <i class="bi bi-shop-window"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">
                        {{ $franchise > 0 ? $franchise : '0' }}
                    </h3>
                    <div class="d-flex align-items-center text-success small">
                        <i class="feather-trending-up me-1"></i> Active Locations
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-8 col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0 fw-bold">Reward Claim Records</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div id="payment-records-charts" style="min-height:350px; width:100%;">
                        @if(($claimedRewards ?? 0) == 0 && ($updatedRewards ?? 0) == 0)
                            <div class="d-flex justify-content-center align-items-center w-100 h-100">
                                <span class="text-muted fw-semibold">No Reward Claim Records Found</span>
                            </div>
                        @endif
                    </div>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            var seriesData = [
                                {{ $claimedRewards ?? 0 }},
                                {{ $updatedRewards ?? 0 }}
                            ];
                            if (seriesData[0] > 0 || seriesData[1] > 0) {
                                var options = {
                                    chart: { type: 'donut', height: 350, background: 'transparent' },
                                    labels: ['Claimed Rewards', 'Updated Rewards'],
                                    series: seriesData,
                                    colors: ['#bd5235', '#e89c8b'], // Matched to theme
                                    stroke: { width: 0 },
                                    dataLabels: { enabled: false },
                                    legend: { position: 'bottom' }
                                };
                                var chart = new ApexCharts(document.querySelector("#payment-records-charts"), options);
                                chart.render();
                            }
                        });
                    </script>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-5 mb-4 d-flex flex-column gap-4">
            <div class="card flex-fill">
                <div class="card-body">
                    <h6 class="text-muted fw-semibold mb-3">Total Reward Codes</h6>
                    <h2 class="fw-bold mb-4">{{ $totalRewardCodes > 0 ? $totalRewardCodes : '0' }}</h2>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Claimed Codes</span>
                        <span class="badge bg-theme-soft fw-bold px-3 py-2">{{ $claimedCodes }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Unclaimed Codes</span>
                        <span class="fw-bold">{{ ($totalRewardCodes - $claimedCodes) > 0 ? ($totalRewardCodes - $claimedCodes) : '0' }}</span>
                    </div>
                </div>
            </div>

            <div class="card flex-fill bg-theme text-white border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Enquiry</h6>
                            <h2 class="fw-bold text-white mb-0">{{ $contactInfo > 0 ? $contactInfo : '0' }}</h2>
                        </div>
                        <div class="bg-white text-theme rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px;">
                            <i class="bi bi-chat-dots-fill fs-4"></i>
                        </div>
                    </div>
                    <a href="{{url('view-contact')}}" class="text-white text-decoration-none fw-semibold d-flex align-items-center mt-3">
                        View Details <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection