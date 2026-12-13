@extends('admin.layout')

@php($isEditing = isset($advertisement) && $advertisement !== null)
@php($selectedAgeGroups = old('age_groups', $isEditing ? $advertisement->ageGroups->modelKeys() : []))

@section('title', $isEditing ? 'Ubah Video Promosi' : 'Tambah Video Promosi')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted"><a href="{{ route('admin.advertisements.index') }}">Video Promosi</a> / Form</p>
            <h1>{{ $isEditing ? 'Ubah video promosi' : 'Tambah video promosi' }}</h1>
        </div>
    </div>
    @if ($ageGroups->isEmpty())
        <div class="notice">Buat dan aktifkan kelompok usia terlebih dahulu. Setiap video harus memiliki minimal satu target kelompok usia.</div>
    @endif
    <section class="card form-card">
        <form method="POST" enctype="multipart/form-data" action="{{ $isEditing ? route('admin.advertisements.update', $advertisement) : route('admin.advertisements.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="form-grid">
                <div class="field full">
                    <label for="title">Judul video</label>
                    <input id="title" name="title" value="{{ old('title', $advertisement->title ?? '') }}" maxlength="255" required>
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field full">
                    <label for="description">Deskripsi (opsional)</label>
                    <textarea id="description" name="description" maxlength="2000">{{ old('description', $advertisement->description ?? '') }}</textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field full">
                    <label for="video">Video MP4 (maksimum 100 MB){{ $isEditing ? ' — kosongkan jika tidak diganti' : '' }}</label>
                    <input id="video" name="video" type="file" accept="video/mp4,.mp4" @required(! $isEditing)>
                    @if ($isEditing)
                        <p class="muted">File saat ini: {{ basename($advertisement->video_path) }}</p>
                    @endif
                    @error('video') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="starts_at">Mulai tayang (opsional)</label>
                    <input id="starts_at" name="starts_at" type="date" value="{{ old('starts_at', $advertisement?->starts_at?->format('Y-m-d')) }}">
                    @error('starts_at') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="ends_at">Akhir tayang (opsional)</label>
                    <input id="ends_at" name="ends_at" type="date" value="{{ old('ends_at', $advertisement?->ends_at?->format('Y-m-d')) }}">
                    @error('ends_at') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field full">
                    <span class="field-label">Target kelompok usia</span>
                    @foreach ($ageGroups as $ageGroup)
                        <label class="checkbox-field">
                            <input type="checkbox" name="age_groups[]" value="{{ $ageGroup->id }}" @checked(in_array($ageGroup->id, $selectedAgeGroups))>
                            {{ $ageGroup->name }}{{ $ageGroup->is_active ? '' : ' (nonaktif)' }}
                        </label>
                    @endforeach
                    @error('age_groups') <p class="field-error">{{ $message }}</p> @enderror
                    @error('age_groups.*') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <label class="checkbox-field field full">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $advertisement->is_active ?? true))>
                    Kampanye aktif
                </label>
            </div>
            <div class="form-actions">
                <button class="button" type="submit" @disabled($ageGroups->isEmpty())>Simpan</button>
                <a class="button secondary" href="{{ route('admin.advertisements.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
