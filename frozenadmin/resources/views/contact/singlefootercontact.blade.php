
@extends('layouts.app')
@section('content')

<style>
    .info{
        background-color:rgba(197, 211, 237, 0.729);
        height:55px;
        padding:10px;
        border-radius:6px;


    }
</style>

<div class="container mt-5">
    <div class="card border-0 shadow-lg rounded-4">

        <!-- Header -->
        <div class="card-header bg-white border-0 py-4 px-4 d-flex align-items-center"
             style="border-bottom: 2px solid #f1f1f1;">
            <h4 class="mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                Footer contact form information
            </h4>
        </div>

        <!-- Body -->
        <div class="card-body px-4 py-4">

            <div class="row mb-4">
                <div class="col-md-4">
                    <h6 class="text-muted mb-1">Full Name</h6>
<div class="info">
    <p class="fw-semibold text-dark m-0">{{ $contact->full_name }}</p>
</div>
                </div>

                {{-- <div class="col-md-4">
                    <h6 class="text-muted mb-1">Email</h6>
                    <div class="info"><p class="fw-semibold text-dark">{{ $contact->email }}</p></div>
                </div> --}}

                <div class="col-md-4">
                    <h6 class="text-muted mb-1">Phone</h6>
                    <div class="info"><p class="fw-semibold text-dark">{{ $contact->phone }}</p></div>
                </div>
            </div>

            <div class="row mb-4">
                {{-- <div class="col-md-6">
                    <h6 class="text-muted mb-1">Subject</h6>
                    <div class="info"><p class="fw-semibold text-dark">{{ $contact->subject }}</p></div>
                </div> --}}

                <div class="col-md-6">
                    <h6 class="text-muted mb-1">Date</h6>
                   <div class="info"> <p class="fw-semibold text-dark">{{ date('M d, Y', strtotime($contact->created_at)) }}</p></div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="text-muted mb-1">Message</h6>
                <div class="border rounded p-3 bg-light" style="white-space: pre-line;">
                    {{ $contact->message }}
                </div>
            </div>

            {{-- <a href="{{ url('view-contact') }}" class="btn btn-dark px-4">
                <i class="bi bi-arrow-left"></i> Back
            </a> --}}

            <div class="d-flex gap-3"> <a href="{{ url('view-footercontact') }}" class="btn btn-dark px-4"> <i class="bi bi-arrow-left"></i> Back </a></div>

        </div>

    </div>
</div>

@endsection
