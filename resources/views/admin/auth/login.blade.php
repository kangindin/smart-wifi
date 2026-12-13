@extends('admin.layout')

@section('title', 'Masuk Admin')

@section('content')
    <div class="login-wrap">
        <div class="login-layout">
            <section class="login-visual" aria-label="Informasi Kang Idin Smart WiFi">
                <div class="visual-brand">
                    <span class="visual-mark" aria-hidden="true">K</span>
                    <span>KANG IDIN<br>SMART WIFI</span>
                </div>

                <div>
                    <p class="visual-label">RANCANGAN AKSES PENGUNJUNG</p>
                    <svg class="wifi-illustration" viewBox="0 0 440 250" role="img" aria-labelledby="wifi-illustration-title wifi-illustration-description">
                        <title id="wifi-illustration-title">Ilustrasi animasi WiFi pengunjung</title>
                        <desc id="wifi-illustration-description">Perangkat pengunjung menerima sinyal WiFi untuk membuka portal Kang Idin.</desc>
                        <circle class="wifi-orbit" cx="220" cy="128" r="104" fill="none" stroke="#cbd7f5" stroke-width="2"></circle>
                        <circle cx="220" cy="128" r="76" fill="#dfe7fb"></circle>
                        <path class="wifi-wave" d="M130 67a128 128 0 0 1 180 0"></path>
                        <path class="wifi-wave wave-middle" d="M158 94a88 88 0 0 1 124 0"></path>
                        <path class="wifi-wave wave-inner" d="M187 121a47 47 0 0 1 66 0"></path>
                        <circle cx="220" cy="139" r="7" fill="#5475d2"></circle>
                        <g class="wifi-device">
                            <rect x="162" y="146" width="116" height="82" rx="12" fill="#fff"></rect>
                            <rect x="174" y="158" width="92" height="54" rx="6" fill="#edf2ff"></rect>
                            <rect x="185" y="170" width="42" height="5" rx="2.5" fill="#3455a3"></rect>
                            <rect x="185" y="181" width="68" height="4" rx="2" fill="#b9c7e9"></rect>
                            <rect x="185" y="190" width="54" height="4" rx="2" fill="#b9c7e9"></rect>
                            <rect x="193" y="216" width="54" height="4" rx="2" fill="#a8b8df"></rect>
                        </g>
                        <circle cx="99" cy="146" r="5" fill="#5475d2" opacity="0.8"></circle>
                        <circle cx="342" cy="101" r="4" fill="#5475d2" opacity="0.7"></circle>
                        <circle cx="320" cy="190" r="6" fill="#5475d2" opacity="0.6"></circle>
                    </svg>
                    <div class="visual-copy">
                        <h2>Kelola WiFi pengunjung dengan lebih terarah.</h2>
                        <p>Atur cabang, pemetaan site, kelompok usia, dan materi promosi dari satu dashboard.</p>
                    </div>
                </div>
            </section>

            <section class="login-form-panel" aria-labelledby="login-title">
                <div class="card login-card">
                    <p class="muted">Area pengelolaan internal</p>
                    <h1 id="login-title">Masuk ke Admin</h1>
                    <p class="muted">Kelola cabang, perangkat UniFi, dan promosi pengunjung.</p>

                    @if ($errors->any())
                        <div class="notice error" role="alert">Email atau kata sandi tidak sesuai.</div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}">
                        @csrf
                        <div class="field">
                            <label for="email">Email</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                            @error('email')
                                <p class="field-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="password">Kata sandi</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                            @error('password')
                                <p class="field-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <label class="remember">
                            <input class="form-check-input" type="checkbox" name="remember" value="1">
                            Ingat saya di perangkat ini
                        </label>
                        <button class="button" type="submit">Masuk</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
