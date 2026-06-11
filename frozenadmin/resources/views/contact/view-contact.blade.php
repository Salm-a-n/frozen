@extends('layouts.app')
@section('content')


    <div class="container mt-5">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-semibold">
                    <i class="bi bi-journal-text me-2"></i>View Contact Details
                </h4>
            </div>

            <div class="card-body">

                @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bi bi-check-circle me-2"></i>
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


                {{-- SEARCH --}}
                <form method="GET" action="{{ url('view-contact') }}" class="mb-3">
                    <div class="d-flex gap-2">
                        <input type="text" name="search" value="{{ $search }}" class="form-control"
                            placeholder="Search by name, email, subject...">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-2"></i> Search
                        </button>

                        @if ($search)
                            <a href="{{ url('view-contact') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle table-hover text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($contacts->count() == 0)
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-exclamation-circle fs-4"></i><br>
                                        No contacts found
                                    </td>
                                </tr>
                            @else
                                @foreach ($contacts as $index => $c)
                                    <tr>
                                        <td>{{ ($contacts->currentPage() - 1) * $contacts->perPage() + $index + 1 }}</td>
                                        <td>{{ $c->full_name }}</td>
                                        <td>{{ $c->email }}</td>
                                        <td>{{ $c->phone }}</td>
                                        <td style="max-width: 200px; white-space: normal;">{{ Str::limit($c->subject, 70) }}</td>
                                        <td style="max-width: 200px; white-space: normal;">{{ Str::limit($c->message, 70) }}
                                        </td>
                                        <td>{{ date('M d, Y', strtotime($c->created_at)) }}</td>

                                        <td class="text-center" style="width: 120px; white-space: nowrap;">
                                            
                                            <div class="d-flex justify-content-center align-items-center gap-2">

                                                {{-- View --}}
                                                <a href="{{ url('single-contact/' . $c->id) }}"
                                                    class="btn btn-info btn-sm" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                {{-- Delete --}}
                                                <form action="{{ url('delete-contact/' . $c->id) }}" method="POST"
                                                    onsubmit="return confirm('Delete this contact?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            @endif
                        </tbody>


                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $contacts->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
