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
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-semibold">
                <i class="bi bi-journal-text me-2"></i>All Blogs
            </h4>

            <a href="{{ url('add-blog') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle me-2"></i> Add Blog
            </a>
        </div>

        <div class="card-body">

            {{-- SEARCH BAR --}}
            <form method="GET" action="{{ url('view-blog') }}" class="mb-3">
                <div class="d-flex gap-2">
                    <input type="text" name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Search by title or description...">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i> Search
                    </button>

                    @if($search)
                        <a href="{{ url('view-blog') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i> Clear
                        </a>
                    @endif
                </div>
            </form>

            @if ($blogs->isEmpty())
                <p class="text-center text-muted mb-0">No blogs available.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-center">
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Created At</th>
                                <th>Sub Blogs</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($blogs as $index => $blog)
                                <tr class="text-center">
                                    <td>{{ ($blogs->currentPage() - 1) * $blogs->perPage() + $index + 1 }}</td>

                                    <td>
                                        <img src="{{ asset($blog->background_image) }}"
                                             class="rounded-3 shadow-sm"
                                             style="width: 200px; height: 200px; object-fit: contain;">
                                    </td>

                                    <td class="fw-semibold text-start" style="max-width: 500px; white-space: normal;">{{Str::limit($blog->title,100) }}</td>

                                    <td class="text-start" style="max-width: 500px; white-space: normal;">
                                        {{ Str::limit($blog->description, 100) }}
                                    </td>

                                    <td class="text-muted small">
                                        {{ date('M d, Y', strtotime($blog->created_at)) }}
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">{{ $blog->lists->count() }}</span>
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{ url('single-blog/' . $blog->uuid) }}"
                                               class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ url('edit-blog/' . $blog->uuid) }}"
                                               class="btn btn-warning btn-sm text-white">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ url('delete-blog/' . $blog->uuid) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $blogs->links() }}
                </div>

            @endif

        </div>
    </div>
</div>

@endsection
