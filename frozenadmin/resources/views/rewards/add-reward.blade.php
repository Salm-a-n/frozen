@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-sm p-4 w-100" style="max-width: 550px;">
        <h4 class="text-center mb-4 text-primary fw-semibold">Add Reward Message</h4>

        <form action="{{ url('postreward-message') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="reward_type" class="form-label fw-semibold">
                    Reward Type <span class="text-danger">*</span>
                </label>
                <select name="reward_type" id="reward_type"
                        class="form-select @error('reward_type') is-invalid @enderror" required>
                    <option value="" disabled selected>Select Reward Type</option>
                    @foreach($reward_type as $type)
                        <option value="{{ $type->id }}">{{ $type->type }}</option>
                    @endforeach
                </select>
                @error('reward_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="reward_message" class="form-label fw-semibold">
                    Reward Message <span class="text-danger">*</span>
                </label>
                <textarea name="reward_message" id="reward_message" rows="3"
                          class="form-control @error('reward_message') is-invalid @enderror"
                          placeholder="Enter reward message..." required></textarea>
                @error('reward_message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- <div class="d-grid">
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-save me-2"></i>Submit
                </button>
            </div> --}}

            <div class="d-flex justify-content-between mt-3">
                    <a href="{{ url('viewreward-message') }}" class="btn btn-secondary fw-semibold">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary fw-semibold">
                        Submit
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
