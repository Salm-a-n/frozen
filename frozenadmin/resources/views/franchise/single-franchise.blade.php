@extends('layouts.app')
@section('content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Franchise Application Details</h4>
        </div>
        <div class="card-body">
            
            <h5>Personal Information</h5>
            <p><strong>Full Name:</strong> {{ $franchise->full_name }}</p>
            <p><strong>Email:</strong> {{ $franchise->email }}</p>
            <p><strong>Phone:</strong> {{ $franchise->phone }}</p>
            <p><strong>City:</strong> {{ $franchise->city }}</p>
            <p><strong>Country:</strong> {{ $franchise->country }}</p>
            
            <hr>
            
            <h5>Investment Information</h5>
            <p><strong>Has Capital:</strong> {{ $franchise->has_capital ?: 'N/A' }}</p>
            <p><strong>Budget:</strong> {{ $franchise->budget ?: 'N/A' }}</p>
            <p><strong>Ownership Type:</strong> {{ $franchise->ownership_type ?: 'N/A' }}</p>
            
            <hr>
            
            <h5>Location Information</h5>
            <p><strong>Preferred Location:</strong> {{ $franchise->preferred_location ?: 'N/A' }}</p>
            <p><strong>Has Location Ready:</strong> {{ $franchise->has_location ?: 'N/A' }}</p>
            @if($franchise->location_description)
            <p><strong>Location Details:</strong> {{ $franchise->location_description }}</p>
            @endif
            <p><strong>Store Size:</strong> {{ $franchise->store_size ?: 'N/A' }}</p>
            
            <hr>
            
            <h5>Background</h5>
            <p><strong>Has Experience:</strong> {{ $franchise->has_experience ?: 'N/A' }}</p>
            @if($franchise->experience_description)
            <p><strong>Experience Details:</strong> {{ $franchise->experience_description }}</p>
            @endif
            <p><strong>Owned Business:</strong> {{ $franchise->owned_business ?: 'N/A' }}</p>
            
            <hr>
            
            <h5>Goals</h5>
            <p><strong>Reason:</strong> {{ $franchise->reason ?: 'N/A' }}</p>
            <p><strong>Timeline:</strong> {{ $franchise->timeline ?: 'N/A' }}</p>
            
            @if($franchise->comments)
            <hr>
            <h5>Additional Comments</h5>
            <p>{{ $franchise->comments }}</p>
            @endif
            
            <hr>
            
            <p><small>Submitted: {{ date('M d, Y h:i A', strtotime($franchise->created_at)) }}</small></p>
            
            <a href="{{ url('view-franchise') }}" class="btn btn-secondary">Back</a>

            
        </div>
    </div>
</div>

@endsection