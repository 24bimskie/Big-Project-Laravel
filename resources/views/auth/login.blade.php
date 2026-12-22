@extends('layouts.app')

@section('title', 'Login Pengelola')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<section class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-card-header">
                <div class="auth-icon">
                    <i data-lucide="shield-check"></i>
                </div>
                <span class="auth-eyebrow">Area Pengelola</span>
                <h1>Masuk ke Dashboard</h1>
                <p>Kelola profil desa, tanaman herbal, resep, galeri, dan dana desa.</p>
            </div>

            @if ($errors->any())
                <div class="auth-alert" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                @csrf
                <div class="auth-field">
                    <label for="email">Email Pengelola</label>
                    <div class="auth-input-wrap">
                        <i data-lucide="mail"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com" required autofocus>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="auth-input-wrap">
                        <i data-lucide="lock-keyhole"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <label class="auth-checkbox">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button type="submit" class="auth-submit">
                    <span>Masuk ke Dashboard</span>
                    <i data-lucide="arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
