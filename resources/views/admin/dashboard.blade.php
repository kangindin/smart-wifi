@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <section aria-labelledby="dashboard-title">
        <p class="muted">Ringkasan pengelolaan</p>
        <h1 id="dashboard-title">Dashboard Smart WiFi</h1>
        <p class="muted">Selamat datang, {{ auth()->user()->name }}. Sistem masih dalam tahap persiapan.</p>

        <div class="status-grid">
            <article class="card tile warning">
                <h2>Portal pengunjung</h2>
                <span class="status-value">Preview</span>
                <p class="muted">Belum menerima atau mengotorisasi sesi WiFi.</p>
            </article>
            <article class="card tile info">
                <h2>Integrasi UniFi</h2>
                <span class="status-value">Belum dikonfigurasi</span>
                <p class="muted">Controller dan versi Network belum diverifikasi.</p>
            </article>
            <article class="card tile">
                <h2>Konten promosi</h2>
                <span class="status-value">Master tersedia</span>
                <p class="muted">Pengaturan tersedia; penayangan portal belum diaktifkan.</p>
            </article>
        </div>

        <section class="card next-steps" aria-labelledby="next-steps-title">
            <h2 id="next-steps-title">Langkah berikutnya</h2>
            <ul>
                <li>Isi master cabang, site UniFi, kelompok usia, dan video promosi.</li>
                <li>Tetapkan kebijakan privasi dan persetujuan konten.</li>
                <li>Verifikasi redirect portal dan API otorisasi guest pada cabang pilot.</li>
            </ul>
        </section>
    </section>
@endsection
