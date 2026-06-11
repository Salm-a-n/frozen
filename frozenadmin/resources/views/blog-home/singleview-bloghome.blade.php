@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0 p-4" style="max-width: 750px; margin:auto;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold text-primary">Home Page Blog Details</h4>
            <a href="{{ url('view-homeblog') }}" class="btn btn-secondary btn-sm">Back to List</a>
        </div>

        {{-- Blog Image --}}
        @if($blog->image)
            <div class="text-center mb-3">
                <img src="{{ asset($blog->image) }}" alt="Blog Image"
                     class="rounded shadow-sm" style="max-height: 300px; width:100%; object-fit:contain;">
            </div>
        @endif

        {{-- Blog Details --}}
        <div class="mb-3">
            <h5 class="fw-bold text-dark">{{ $blog->title }}</h5>
            <h6 class="text-muted">{{ $blog->subtitle }}</h6>
        </div>

        <p class="text-secondary" style="white-space: pre-line;">{{ $blog->description }}</p>

    </div>
</div>
@endsection
