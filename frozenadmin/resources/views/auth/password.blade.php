@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        @if(Route::currentRouteName() == 'admin.password.request')
                            <i class="bi bi-envelope"></i> Forgot Password
                        @elseif(Route::currentRouteName() == 'admin.password.reset' || isset($token))
                            <i class="bi bi-key"></i> Reset Password
                        @else
                            <i class="bi bi-shield-lock"></i> Change Password
                        @endif
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(Route::currentRouteName() == 'admin.password.request')
                        {{-- FORGOT PASSWORD FORM --}}
                        <form method="POST" action="{{ route('admin.password.email') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" required autofocus>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ url('/') }}" class="btn btn-secondary">Back to Login</a>
                                <button type="submit" class="btn btn-primary">Send Reset Link</button>
                            </div>
                        </form>

                    @elseif(Route::currentRouteName() == 'admin.password.reset' || isset($token))
                        {{-- RESET PASSWORD FORM --}}
                        <form method="POST" action="{{ route('admin.password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token ?? '' }}">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="{{ $email ?? request()->email }}" required readonly>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <small class="text-muted">Minimum 8 characters</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ url('/') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </form>

                    @else
                        {{-- CHANGE PASSWORD FORM (Logged in admin) --}}
                        <form method="POST" action="{{ route('admin.password.change') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                    <input type="password" name="current_password" class="form-control" required autofocus>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <small class="text-muted">Minimum 8 characters</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ url('/admin-dashboard') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Change Password</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection