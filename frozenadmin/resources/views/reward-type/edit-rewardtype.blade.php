@extends('layouts.app')

@section('content')
    <div class="container mt-5 d-flex justify-content-center">
        <div class="card shadow-sm p-4 w-100" style="max-width: 500px;">
            <h4 class="text-center mb-4">Edit Reward Type</h4>
            
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ url('updatereward-type', $edit_type->id) }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="reward_type" class="form-label fw-semibold">Reward Type</label><span
                        class="text-danger">*</span>
                    <input type="text" name="reward_type" id="reward_type"
                        class="form-control @error('reward_type') is-invalid @enderror" value="{{ old('reward_type', $edit_type->type) }}"
>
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
