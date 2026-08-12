@extends('layouts.app')

@section('title', 'Login Admin | CMS Personal Website')

@section('content')
<div class="admin-layout" style="justify-content: center; align-items: center; padding: 2rem;">
    <div class="login-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Admin Login</h2>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Masuk ke CMS website personal Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            
            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
            
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="{{ route('home') }}" style="font-size: 0.9rem; color: var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a>
            </div>
        </form>
    </div>
</div>
@endsection
