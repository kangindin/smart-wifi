@extends('admin.layout')

@php($isEditing = isset($site) && $site !== null)

@section('title', $isEditing ? 'Ubah Site UniFi' : 'Tambah Site UniFi')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted"><a href="{{ route('admin.unifi-sites.index') }}">Site UniFi</a> / Form</p>
            <h1>{{ $isEditing ? 'Ubah site UniFi' : 'Tambah site UniFi' }}</h1>
        </div>
    </div>
    @if ($branches->isEmpty())
        <div class="notice">Buat master cabang terlebih dahulu sebelum menambahkan site.</div>
    @endif
    <section class="card form-card">
        <form method="POST" action="{{ $isEditing ? route('admin.unifi-sites.update', $site) : route('admin.unifi-sites.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="form-grid">
                <div class="field">
                    <label for="branch_id">Cabang</label>
                    <select id="branch_id" name="branch_id" required>
                        <option value="">Pilih cabang</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $site->branch_id ?? '') == $branch->id)>{{ $branch->name }} ({{ $branch->code }})</option>
                        @endforeach
                    </select>
                    @error('branch_id') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="name">Nama site</label>
                    <input id="name" name="name" value="{{ old('name', $site->name ?? '') }}" required>
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="site_id">Site ID UniFi</label>
                    <input id="site_id" name="site_id" value="{{ old('site_id', $site->site_id ?? '') }}" maxlength="120" required>
                    @error('site_id') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="controller_name">Label controller (opsional)</label>
                    <input id="controller_name" name="controller_name" value="{{ old('controller_name', $site->controller_name ?? '') }}" maxlength="255">
                    @error('controller_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <label class="checkbox-field field full">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $site->is_active ?? true))>
                    Site aktif
                </label>
            </div>
            <div class="form-actions">
                <button class="button" type="submit" @disabled($branches->isEmpty())>Simpan</button>
                <a class="button secondary" href="{{ route('admin.unifi-sites.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
