@extends('admin.layout')

@php($isEditing = isset($branch) && $branch !== null)

@section('title', $isEditing ? 'Ubah Cabang' : 'Tambah Cabang')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted"><a href="{{ route('admin.branches.index') }}">Cabang</a> / Form</p>
            <h1>{{ $isEditing ? 'Ubah cabang' : 'Tambah cabang' }}</h1>
        </div>
    </div>

    <section class="card form-card">
        <form method="POST" action="{{ $isEditing ? route('admin.branches.update', $branch) : route('admin.branches.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="form-grid">
                <div class="field">
                    <label for="code">Kode cabang</label>
                    <input id="code" name="code" value="{{ old('code', $branch->code ?? '') }}" maxlength="32" required>
                    @error('code') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="name">Nama cabang</label>
                    <input id="name" name="name" value="{{ old('name', $branch->name ?? '') }}" maxlength="255" required>
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field full">
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address" maxlength="255">{{ old('address', $branch->address ?? '') }}</textarea>
                    @error('address') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <label class="checkbox-field field full">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $branch->is_active ?? true))>
                    Cabang aktif
                </label>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan</button>
                <a class="button secondary" href="{{ route('admin.branches.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
