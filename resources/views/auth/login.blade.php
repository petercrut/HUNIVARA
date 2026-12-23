@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="auth-card">
        <a href="{{ route('home') }}" class="auth-back" aria-label="Kembali ke beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
        </a>
        <div class="auth-brand">
            <span class="brand-logo brand-logo-image">
                @include('partials.icon', ['name' => 'brand'])
            </span>
            <span>HUNIVARA</span>
        </div>

        <h1>Masuk ke Akun Anda</h1>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <label class="form-field">
                <span class="form-label">Email</span>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@domain.com" autocomplete="email" required autofocus>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </label>

            <label class="form-field">
                <span class="form-label">Password</span>
                <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </label>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
    </div>
@endsection
