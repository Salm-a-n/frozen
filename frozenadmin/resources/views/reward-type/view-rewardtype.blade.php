@extends('layouts.app')
@section('content')

    <div class="container mt-5">
        {{-- Flash Messages --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="error-alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
         <script>
            setTimeout(() => {
                const alert = document.getElementById('error-alert');
                if (alert) {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    setTimeout(() => alert.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <script>
            setTimeout(() => {
                const alert = document.getElementById('success-alert');
                if (alert) {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    setTimeout(() => alert.remove(), 500);
                }
            }, 3000);
        </script>
    @endif
        <div class="card shadow-sm border-0 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0 fw-semibold text-primary">Reward Type List</h4>
                <a href="{{ url('addreward-type') }}" class="btn btn-success px-3">
                    <i class="bi bi-plus-circle me-2"></i> Add Reward Type
                </a>
            </div>

            <form class="row g-2 mb-4" action="{{ url('viewreward-type') }}" method="GET">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control shadow-sm" value="{{ $search ?? '' }}"
                        placeholder="Search reward type...">
                </div>
                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                    <a href="{{ url('viewreward-type') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-x-circle me-1"></i> Clear
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Reward Type</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reward_type as $index => $type)
                            <tr>
                                <td>{{ $reward_type->firstItem() + $index }}</td>
                                <td  style="max-width: 500px; white-space: normal;">{{  Str::limit($type->type,100) }}</td>
                                <td>{{ \Carbon\Carbon::parse($type->created_at)->format('d M Y') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-3">
                                        <a href="{{ url('editreward-type', $type->id) }}" class="text-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </a>

                                        <form action="{{ url('deletereward-type', $type->id) }}" method="POST"
                                            class="d-inline delete-form m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-link text-danger p-0 border-0 shadow-none delete-btn"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this reward type?')">
                                                <i class="bi bi-trash fs-5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted">No reward types found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center mt-3">
                    {{ $reward_type->appends(['search' => request('search')])->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
