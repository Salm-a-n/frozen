@extends('layouts.app')
@section('content')

<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-semibold">
                <i class="bi bi-journal-text me-2"></i>Franchise Information
            </h4>
        </div>

        <div class="card-body">

            {{-- SEARCH --}}
            <form method="GET" action="{{ url('view-franchise') }}" class="mb-3">
                <div class="d-flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" class="form-control"
                        placeholder="Search by name, email, phone, city, country...">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i> Search
                    </button>

                    @if ($search)
                        <a href="{{ url('view-franchise') }}" class="btn btn-secondary">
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
                            <th>City</th>
                            <th>Country</th>
                            <th>Budget</th>
                            <th>Timeline</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($franchise->count() == 0)
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="bi bi-exclamation-circle fs-4"></i><br>
                                    No Franchise applications found
                                </td>
                            </tr>
                        @else
                            @foreach ($franchise as $index => $c)
                                <tr>
                                    <td>{{ ($franchise->currentPage() - 1) * $franchise->perPage() + $index + 1 }}</td>
                                    <td class="text-start">{{ $c->full_name }}</td>
                                    <td>{{ $c->email }}</td>
                                    <td>{{ $c->phone }}</td>
                                    <td>{{ $c->city }}</td>
                                    <td>{{ $c->country }}</td>
                                    <td>{{ Str::limit($c->budget, 30) ?: 'N/A' }}</td>
                                    <td>{{ $c->timeline ?: 'N/A' }}</td>
                                    <td>{{ date('M d, Y', strtotime($c->created_at)) }}</td>
                                    <td class="text-center" style="width: 120px; white-space: nowrap;">
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            {{-- View --}}
                                            <a href="{{ url('single-franchise/' . $c->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="View Franchise">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ url('delete-franchise/' . $c->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this franchise application?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm"
                                                        type="submit"
                                                        title="Delete Franchise">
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
                {{ $franchise->links() }}
            </div>

        </div>
    </div>
</div>

@endsection