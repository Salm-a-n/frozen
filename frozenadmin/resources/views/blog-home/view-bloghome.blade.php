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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-semibold text-primary mb-0">Home Page Blog List</h4>
                <div class="d-flex align-items-center gap-3">
                    <form action="{{ url('view-homeblog') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search..."
                            value="{{ request('search') }}" style="width: 220px;">

                        <button type="submit" class="btn btn-outline-primary me-2">Search</button>

                        @if (request('search'))
                            <a href="{{ url('view-homeblog') }}" class="btn btn-outline-secondary">Clear</a>
                        @endif
                    </form>

                    <a href="{{ url('add-homeblog') }}" class="btn btn-success d-flex align-items-center">
                        <i class="bi bi-plus-circle me-2"></i> Add Home Page Blog
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($blogs as $index => $blog)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="max-width: 500px; white-space: normal;">{{ Str::limit($blog->title, 100) }}</td>
                                <td style="max-width: 500px; white-space: normal;">{{ Str::limit($blog->subtitle, 100) }}
                                </td>
                                <td style="max-width: 500px; white-space: normal;">{{ Str::limit($blog->description, 100) }}
                                </td>
                                <td>
                                    @if ($blog->image)
                                        <img src="{{ asset($blog->image) }}" alt="Blog Image" width="80" height="60"
                                            style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-3">
                                        <a href="{{ url('view-bloghome/' . $blog->uuid) }}" class="text-primary"
                                            title="View">
                                            <i class="bi bi-eye fs-5"></i>
                                        </a>

                                        <a href="{{ url('edit-bloghome/' . $blog->uuid) }}" class="text-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </a>

                                        <form action="{{ url('delete-bloghome/' . $blog->uuid) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0 border-0 shadow-none"
                                                onclick="return confirm('Are you sure you want to delete this blog?')">
                                                <i class="bi bi-trash fs-5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted">No home page blogs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center mt-4">
                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
