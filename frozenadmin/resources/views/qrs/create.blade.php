@extends('layouts.app')
@section('content')

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h4 class="mb-4 text-primary">Add URL</h4>
                        <form method="POST" id="addManagerForm" action="{{ url('storeurl') }}">
                            @csrf

                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">Name of the URL <span class="text-danger">*</span></label>
                                    <input type="url" name="url" class="form-control" placeholder="Your URL"
                                        required>
                                </div>
                                
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-50">Submit</button>
                                <a href="" class="btn btn-danger w-50">Cancel</a>
                            </div>
                        </form>

                       

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
