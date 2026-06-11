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

        @if (session('Success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('Success') }}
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

            <div class="table-responsive">

                {{-- HEADER + FILTER SECTION --}}
                <div class="row mb-3 align-items-center">

                    <div class="col-md-4 col-12 mb-2">
                        <h4 class="fw-semibold text-primary">Members List</h4>
                    </div>

                    <div class="col-md-8 col-12">

                        <div class="d-flex flex-wrap gap-2 justify-content-md-end justify-content-start">

                            {{-- SEARCH FORM --}}
                            <form method="GET" action="{{ url('view-members') }}"
                                class="d-flex flex-wrap align-items-center gap-2">

                                <!-- SEARCH INPUT -->
                                <input type="text" name="search" class="form-control"
                                    placeholder="Search by name, email, phone, type" value="{{ $search ?? '' }}"
                                    style="width: 250px;">

                                <!-- MONTH SELECT -->
                                <select name="month" id="monthSelect"
                                    style="
                width:150px;
                padding:6px 28px 6px 10px;
                font-size:14px;
                border:1px solid #ccc;
                border-radius:5px;
                background:#f8f9fa;
                cursor:pointer;

                appearance:none;
                -webkit-appearance:none;
                -moz-appearance:none;

                background-image:url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2214%22 height=%2214%22 fill=%22%23666%22 viewBox=%220 0 16 16%22><path d=%22M1.5 5l6 6 6-6%22/></svg>');
                background-repeat:no-repeat;
                background-position:right 8px center;
                background-size:14px;
            ">
                                    <option value="">Select Month</option>
                                    @foreach (range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- SEARCH BUTTON -->
                                <button type="submit" class="btn btn-primary" style="height:38px;">
                                    Search
                                </button>

                                <!-- CLEAR BUTTON -->
                                @if (!empty($search) || !empty(request('month')))
                                    <a href="{{ url('view-members') }}" class="btn btn-secondary" style="height:38px;">
                                        Clear
                                    </a>
                                @endif

                            </form>


                            {{-- DOWNLOAD BUTTON --}}
                            {{-- <a href="{{ url('download-report?month=' . (request('month') ?? '')) }}" class="btn btn-success"
                                style="height:38px; margin-top:4px;">
                                📥 Download
                            </a> --}}

                            <a href="javascript:void(0)"
   class="btn btn-success"
   style="height:38px; margin-top:4px;"
   onclick="downloadMonthlyReport()">
    📥 Download
</a>


                        </div>

                    </div>

                </div>

                {{-- TABLE --}}
                <table class="table table-hover table-striped align-middle text-center shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Member Name</th>
                            <th>Email / Phone</th>
                            <th>Reward Claimed On</th>
                            <th>Reward Type</th>
                            {{-- <th>Message</th> --}}
                            <th>Reward Updated On</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @if ($members->count() == 0)
                            <tr>
                                <td colspan="8" class="text-center text-danger fw-semibold py-3">
                                    ❌ No members found
                                </td>
                            </tr>
                        @else
                            @foreach ($members as $index => $m)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $m->username }}</td>
                                    <td>
                                        {{ $m->email ?? ($m->phone ?? '---') }}
                                    </td>
                                    <td>{{ $m->claimed_at }}</td>
                                    <td>{{ $m->type }}</td>
                                    {{-- <td style="max-width: 200px; white-space: normal;">{{ Str::limit($m->message, 70) }}</td> --}}
                                    <td>
                                        @if ($m->claimed_update_at)
                                            {{ \Carbon\Carbon::parse($m->claimed_update_at)->format('Y-m-d H:i:s') }}
                                        @else
                                            NILL
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-3">

                                            <a href="{{ url('view-single-members', $m->id) }}" class="text-primary"
                                                title="View">
                                                <i class="bi bi-eye fs-5"></i>
                                            </a>

                                            <form action="{{ url('delete-claimedreward', $m->id) }}" method="POST"
                                                class="d-inline delete-form m-0 p-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-link text-danger p-0 border-0 shadow-none"
                                                    onclick="return confirm('Are you sure you want to delete this Claimed Reward?')"
                                                    title="Delete">
                                                    <i class="bi bi-trash fs-5"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        @endif

                    </tbody>

                </table>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $members->links() }}
                </div>

            </div>

        </div>
        <script>
document.getElementById("monthSelect").addEventListener("change", function () {
    this.form.submit();   // Auto submit the form
});
</script>
<script>
function downloadMonthlyReport() {
    let selectedMonth = document.getElementById("monthSelect").value;

    if (!selectedMonth) {
        alert("Please select a month first!");
        return;
    }

    // Redirect to download route with selected month
    window.location.href = "/download-report?month=" + selectedMonth;
}
</script>
<script>
document.getElementById("monthSelect").addEventListener("change", function () {
    this.form.submit();
});

function downloadMonthlyReport() {
    let selectedMonth = document.getElementById("monthSelect").value;

    if (!selectedMonth) {
        alert("Please select a month first!");
        return;
    }

    window.location.href = "/download-report?month=" + selectedMonth;
}
</script>


    </div>

@endsection
