@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="hero min-vh-100 d-flex align-items-center">
    <div class="container py-5">
        <div class="row justify-content-center align-items-center g-5">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="eyebrow mb-3">Portal Pengelola</div>
                <h1 class="display-title display-4 fw-bold mt-2 mb-3">Kelola aset dengan<br>satu dashboard.</h1>
                <p class="lead hero-lead">Masuk untuk mengelola data, memperbarui kondisi fasilitas, dan mengekspor laporan resmi.</p>
            </div>
            <div class="col-md-7 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px"><i class="bi bi-person-lock fs-3"></i></div>
                        <h4 class="fw-bold mb-1">Login Pengelola</h4>
                        <p class="text-secondary small">Masukkan akun administrator</p>
                    </div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required autofocus>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Masuk</button>
                    </form>
                    <div class="alert alert-light border mt-4 mb-0 small">
                        <strong>Akun demo UAS:</strong><br>
                        Username: <code>admin</code><br>
                        Password: <code>admin123</code>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
</div>
@endsection
