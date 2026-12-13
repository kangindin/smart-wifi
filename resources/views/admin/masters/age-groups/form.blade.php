@extends('admin.layout')

@php($isEditing = isset($ageGroup) && $ageGroup !== null)

@section('title', $isEditing ? 'Ubah Kelompok Usia' : 'Tambah Kelompok Usia')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted"><a href="{{ route('admin.age-groups.index') }}">Kelompok Usia</a> / Form</p>
            <h1>{{ $isEditing ? 'Ubah kelompok usia' : 'Tambah kelompok usia' }}</h1>
        </div>
    </div>
    <section class="card form-card">
        <form method="POST" action="{{ $isEditing ? route('admin.age-groups.update', $ageGroup) : route('admin.age-groups.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="form-grid">
                <div class="field full">
                    <label for="name">Nama kelompok</label>
                    <input id="name" name="name" value="{{ old('name', $ageGroup->name ?? '') }}" maxlength="255" required>
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="min_age">Usia minimum (opsional)</label>
                    <input id="min_age" name="min_age" type="number" min="0" max="120" value="{{ old('min_age', $ageGroup->min_age ?? '') }}">
                    @error('min_age') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="max_age">Usia maksimum (opsional)</label>
                    <input id="max_age" name="max_age" type="number" min="0" max="120" value="{{ old('max_age', $ageGroup->max_age ?? '') }}">
                    @error('max_age') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <label class="checkbox-field field full">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $ageGroup->is_active ?? true))>
                    Kelompok aktif dan dapat dipilih pengunjung
                </label>
            </div>
            <p class="muted">Kategori tetap dipilih sukarela oleh pengunjung; rentang usia tidak digunakan untuk meminta tanggal lahir.</p>
            <div class="form-actions">
                <button class="button" type="submit">Simpan</button>
                <a class="button secondary" href="{{ route('admin.age-groups.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
