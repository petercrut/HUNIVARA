@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <div class="auth-card">
        <a href="{{ route('home') }}" class="auth-back" aria-label="Kembali ke beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
        </a>
        <div class="auth-brand">
            <span class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 11.5 12 6.5l5.5 5"/><path d="M8.5 10.5V18h7v-7.5"/></svg>
            </span>
            <span>HUNIVARA</span>
        </div>

        <h1>Buat Akun Gratis</h1>
        <p class="auth-sub" id="auth-sub">Mulai kelola properti Anda dalam hitungan menit.</p>

        <form method="POST" action="{{ route('register.attempt') }}">
            @csrf

            <label class="form-field">
                <span class="form-label">Daftar Sebagai</span>
                <select name="role" id="role" required>
                    <option value="admin" @selected(old('role', 'admin') === 'admin')>Admin / Pemilik Properti</option>
                    <option value="tenant" @selected(old('role') === 'tenant')>Penyewa</option>
                </select>
                @error('role')<span class="field-error">{{ $message }}</span>@enderror
                <small class="form-hint" id="role-hint">
                    @if (old('role') === 'tenant')
                        Gunakan email yang sudah didaftarkan pengelola sebagai data penyewa.
                    @else
                        Kelola properti, kamar, penyewa, dan pembayaran.
                    @endif
                </small>
            </label>

            <label class="form-field">
                <span class="form-label">Nama Lengkap</span>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="cth: Budi Santoso" autocomplete="name">
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </label>

            <label class="form-field">
                <span class="form-label">Email</span>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="190" placeholder="nama@email.com" autocomplete="email">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </label>

            <div class="form-row">
                <label class="form-field">
                    <span class="form-label">Password</span>
                    <input type="password" id="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" autocomplete="new-password">
                    @error('password')<span class="field-error">{{ $message }}</span>@enderror
                </label>
                <label class="form-field">
                    <span class="form-label">Ulangi Password</span>
                    <input type="password" id="password-confirmation" name="password_confirmation" required minlength="6" placeholder="Ulangi password" autocomplete="new-password">
                    @error('password_confirmation')<span class="field-error">{{ $message }}</span>@enderror
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>

        <div class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var roleSelect = document.getElementById('role');
            var roleHint = document.getElementById('role-hint');
            var authSub = document.getElementById('auth-sub');

            function updateRoleCopy() {
                var isTenant = roleSelect.value === 'tenant';
                authSub.textContent = isTenant
                    ? 'Masuk ke portal penyewa untuk pembayaran, kamar, dan laporan.'
                    : 'Mulai kelola properti Anda dalam hitungan menit.';
                roleHint.textContent = isTenant
                    ? 'Gunakan email yang sudah didaftarkan pengelola sebagai data penyewa.'
                    : 'Kelola properti, kamar, penyewa, dan pembayaran.';
            }

            roleSelect.addEventListener('change', updateRoleCopy);
            updateRoleCopy();
        })();
    </script>
@endpush
