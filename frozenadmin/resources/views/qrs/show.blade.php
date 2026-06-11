@extends('layouts.app')

@section('content')
<div class="container">
    <h3>QR Code Details</h3>
    <hr>

    <p><strong>URL:</strong> {{ $qrcode->url }}</p>

    @if($qrcode->qr_image)
        <p><strong>QR Code:</strong></p>
        <img src="{{ asset('storage/'.$qrcode->qr_image)}}" alt="QR Code" width="250">
        <br><br>
        <a href="{{asset('storage/'.$qrcode->qr_image)}}" download class="btn btn-success">
            Download QR Code
        </a>
    @else
        <p class="text-muted">No QR Image Found.</p>
    @endif

    <br><br>
    {{-- <a href="{{ route('qrcode.create') }}" class="btn btn-secondary">Back</a> --}}
</div>
@endsection
