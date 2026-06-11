@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-sm p-4 w-100" style="max-width: 550px;">
        <h4 class="text-center mb-4 text-primary fw-semibold">Edit Reward Message</h4>

        <form action="{{ url('updatereward-message', $reward->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Reward Type</label><span class="text-danger">*</span>
                <select name="reward_type_id" class="form-select @error('reward_type_id') is-invalid @enderror">
                    <option value="">-- Select Reward Type --</option>
                    @foreach($rewardTypes as $type)
                        <option value="{{ $type->id }}" {{ $reward->reward_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->type }}
                        </option>
                    @endforeach
                </select>
                @error('reward_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Message</label><span class="text-danger">*</span>
                <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                    rows="3">{{ $reward->message }}</textarea>
                @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between mt-3">
                    <a href="{{ url('viewreward-message') }}" class="btn btn-secondary fw-semibold">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary fw-semibold">
                        Update
                    </button>
                </div>
        </form>
    </div>
</div>

{{-- Optional small hover animation --}}
<style>
    .btn-primary:hover {
        transform: scale(1.05);
        transition: 0.2s;
    }
</style>
@endsection
