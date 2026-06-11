
@extends('layouts.app')
@section('content')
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

    <div class="container mt-5">
        <div class="card shadow-sm border-0 p-4">

            {{-- 🔹 Header Buttons --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0 fw-semibold text-primary">
                    {{ $showDeleted ? 'Deleted Rewards (Trash)' : 'Reward List' }}
                </h4>
                <div class="d-flex gap-2">
                    @if ($showDeleted)
                        <a href="{{ url('viewreward-message') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Back
                        </a>
                    @else
                        <a href="{{ url('viewreward-message?show_deleted=1') }}" class="btn btn-warning">
                            <i class="bi bi-trash3 me-2"></i> View Deleted
                        </a>
                    @endif

                    <a href="{{ url('addreward-message') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-2"></i> Add Reward
                    </a>
                </div>
            </div>

            {{-- 🔹 Search Form --}}
            {{-- <form class="row g-2 mb-4" action="{{ url('viewreward-message') }}" method="GET">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control shadow-sm" value="{{ $search ?? '' }}"
                        placeholder="Search reward type or message...">
                </div>
                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search me-2"></i> Search
                    </button>
                    <a href="{{ url('viewreward-message') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-x-circle me-2"></i> Clear
                    </a>
                </div>
            </form> --}}

            <form class="row g-2 mb-4" action="{{ url('viewreward-message') }}" method="GET">

    {{-- ✅ Preserve deleted/active state --}}
    @if ($showDeleted)
        <input type="hidden" name="show_deleted" value="1">
    @endif

    <div class="col-md-6">
        <input type="text"
               name="search"
               class="form-control shadow-sm"
               value="{{ $search ?? '' }}"
               placeholder="Search reward type or message...">
    </div>

    <div class="col-md-6 d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-search me-2"></i> Search
        </button>

        <a href="{{ url('viewreward-message') }}{{ $showDeleted ? '?show_deleted=1' : '' }}"
           class="btn btn-secondary px-4">
            <i class="bi bi-x-circle me-2"></i> Clear
        </a>
    </div>
</form>


            {{-- 🔹 Table --}}
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Reward Type</th>
                            <th scope="col">Reward Message</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rewards as $index => $reward)
                            <tr>
                                <td>{{  $rewards->firstItem() + $index }}</td>
                                <td>{{ $reward->reward_type }}</td>
                                <td style="max-width: 250px; white-space: normal; overflow-wrap: break-word;">
                                    {{ Str::limit($reward->message, 100) }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($reward->created_at)->format('d M Y') }}</td>
                                <td>
                                    @if ($showDeleted)
                                        <a href="{{ url('restorereward-message', $reward->id) }}"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Are you sure you want to restore this reward?')">
                                            <i class="bi bi-arrow-clockwise me-2"></i> Restore
                                        </a>
                                    @else
                                        <div class="d-flex justify-content-center align-items-center gap-3">
                                            <a href="{{ url('editreward-message', $reward->id) }}" class="text-warning"
                                                title="Edit">
                                                <i class="bi bi-pencil-square fs-5"></i>
                                            </a>
                                            <a href="{{ url('viewreward-message', $reward->id) }}" class="text-primary"
                                                title="View">
                                                <i class="bi bi-eye fs-5"></i>
                                            </a>
                                            <form action="{{ url('deletereward-message', $reward->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-link text-danger p-0 border-0 shadow-none" title="Delete"
                                                    onclick="return confirm('Move this reward to trash?')">
                                                    <i class="bi bi-trash fs-5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">Item not found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- 🔹 Pagination --}}
                <div class="d-flex justify-content-center mt-3">
                    {{ $rewards->appends(['search' => request('search')])->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
