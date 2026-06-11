@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 480px; background: linear-gradient(135deg, #f1bfd2, #93a8aa);">
        <div class="card-body text-center p-5">
            <div class="mb-3">
                <img src="{{ asset('images/icecream.png') }}" alt="Reward Icon" style="width: 100px;">
            </div>
            <h3 class="fw-bold text-brown mb-3" style="color:#9b5de5;">{{ strtoupper($reward->reward_type_name) }}</h3>

            <p class="fs-5 fw-semibold text-dark mb-4">
                {{ $reward->message }}
            </p>

            <hr>

            <p class="text-muted small mb-0">
                <i class="bi bi-calendar3"></i>
                Added on {{ \Carbon\Carbon::parse($reward->created_at)->format('d M Y') }}
            </p>

            <div class="mt-4">
                <a href="{{ url('viewreward-message') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
