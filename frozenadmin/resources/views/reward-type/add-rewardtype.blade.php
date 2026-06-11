
@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-sm p-4 w-100" style="max-width: 500px;">
        <h4 class="text-center mb-4">Add Reward Type</h4>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ url('postreward-type') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Reward Type <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="reward_type"
                       value="{{ old('reward_type') }}"
                       class="form-control @error('reward_type') is-invalid @enderror"
                       placeholder="Enter reward type">

                {{-- SINGLE validation message --}}
                @error('reward_type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-between mt-3">
                    <a href="{{ url('viewreward-type') }}" class="btn btn-secondary fw-semibold">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary fw-semibold">
                        Submit
                    </button>
                </div>
        </form>
    </div>
</div>
@endsection
