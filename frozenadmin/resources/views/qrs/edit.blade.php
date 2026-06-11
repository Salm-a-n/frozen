@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Edit QR</h3>
  <hr>

  <form method="POST" action="{{ route('qrcode.update', $qrcode->id) }}" class="mt-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">URL</label>
      <input type="url" name="url" class="form-control" value="{{ old('url', $qrcode->url) }}" required>
    </div>

    @if($qrcode->qr_image)
      <div class="mb-3">
        <label class="form-label">Current QR</label><br>
        <img src="{{ asset('storage/'.$qrcode->qr_image) }}" alt="QR" width="180" style="border:1px solid #eee;border-radius:6px;">
        <div class="mt-2">
          <a href="{{ asset('storage/'.$qrcode->qr_image) }}" download class="btn btn-sm btn-outline-secondary">Download</a>
        </div>
      </div>
    @endif

    <div class="d-flex gap-2">
      <button class="btn btn-primary">Save Changes</button>
      <a href="{{ route('qrcode.create') }}" class="btn btn-light">Cancel</a>
    </div>
  </form>
</div>
@endsection
