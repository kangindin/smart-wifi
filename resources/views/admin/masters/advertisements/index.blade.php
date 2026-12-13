@extends('admin.layout')

@section('title', 'Video Promosi')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted">Master Data</p>
            <h1>Video Promosi</h1>
        </div>
        <button class="button" type="button" data-bs-toggle="modal" data-bs-target="#advertisementsModal" @disabled($ageGroups->isEmpty())>Tambah video</button>
    </div>
    <p class="muted">Video MP4, maksimum 100 MB per file. Pemutaran baru diaktifkan setelah integrasi portal selesai.</p>
    @if ($ageGroups->isEmpty())
        <div class="notice">Buat dan aktifkan kelompok usia terlebih dahulu. Setiap video harus memiliki minimal satu target kelompok usia.</div>
    @endif

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kelompok usia</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($advertisements as $advertisement)
                    <tr>
                        <td>
                            {{ $advertisement->title }}
                            <div class="muted">{{ basename($advertisement->video_path) }}</div>
                        </td>
                        <td>{{ $advertisement->ageGroups->pluck('name')->join(', ') ?: '—' }}</td>
                        <td>
                            {{ $advertisement->starts_at?->format('d-m-Y') ?? 'Tanpa tanggal mulai' }}
                            <br>
                            {{ $advertisement->ends_at?->format('d-m-Y') ?? 'Tanpa tanggal akhir' }}
                        </td>
                        <td><span class="badge {{ $advertisement->is_active ? 'active' : '' }}">{{ $advertisement->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.advertisements.video', $advertisement) }}" target="_blank" rel="noopener">Lihat video</a>
                                <button
                                    class="edit-trigger"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#advertisementsModal"
                                    data-mode="edit"
                                    data-action="{{ route('admin.advertisements.update', $advertisement) }}"
                                    data-record-id="{{ $advertisement->id }}"
                                    data-title="{{ $advertisement->title }}"
                                    data-description="{{ $advertisement->description }}"
                                    data-starts-at="{{ $advertisement->starts_at?->format('Y-m-d') }}"
                                    data-ends-at="{{ $advertisement->ends_at?->format('Y-m-d') }}"
                                    data-age-groups="{{ $advertisement->ageGroups->pluck('id')->implode(',') }}"
                                    data-active="{{ $advertisement->is_active ? '1' : '0' }}"
                                    data-video="{{ basename($advertisement->video_path) }}"
                                >Ubah</button>
                                <form method="POST" action="{{ route('admin.advertisements.destroy', $advertisement) }}" onsubmit="return confirm('Hapus video promosi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada video promosi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $advertisements->links() }}</div>

    @php($oldRecordId = old('record_id'))
    @php($oldAgeGroups = old('age_groups', []))
    <div class="modal fade" id="advertisementsModal" tabindex="-1" aria-labelledby="advertisementsModalTitle" aria-hidden="true" data-open="{{ session('open_modal') === 'advertisements' ? 'true' : 'false' }}">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="advertisementsModalTitle">Tambah video promosi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="advertisementsForm" method="POST" enctype="multipart/form-data" action="{{ $oldRecordId ? route('admin.advertisements.update', $oldRecordId) : route('admin.advertisements.store') }}">
                    @csrf
                    <input id="advertisementsMethod" type="hidden" name="_method" value="{{ old('_method') }}">
                    <input id="advertisementsRecordId" type="hidden" name="record_id" value="{{ old('record_id') }}">
                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="field full">
                                <label for="advertisementTitle">Judul video</label>
                                <input id="advertisementTitle" name="title" value="{{ old('title') }}" maxlength="255" required>
                                @error('title') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field full">
                                <label for="advertisementDescription">Deskripsi (opsional)</label>
                                <textarea id="advertisementDescription" name="description" maxlength="2000">{{ old('description') }}</textarea>
                                @error('description') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field full">
                                <label for="advertisementVideo">Video MP4 (maksimum 100 MB)<span id="videoOptionalLabel" @if (! $oldRecordId) hidden @endif> — kosongkan jika tidak diganti</span></label>
                                <input id="advertisementVideo" name="video" type="file" accept="video/mp4,.mp4" @required(! $oldRecordId)>
                                <p class="muted mb-0" id="currentVideoMessage" @if (! $oldRecordId) hidden @endif>File saat ini tetap digunakan jika tidak diganti.</p>
                                @error('video') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="advertisementStartsAt">Mulai tayang (opsional)</label>
                                <input id="advertisementStartsAt" name="starts_at" type="date" value="{{ old('starts_at') }}">
                                @error('starts_at') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="advertisementEndsAt">Akhir tayang (opsional)</label>
                                <input id="advertisementEndsAt" name="ends_at" type="date" value="{{ old('ends_at') }}">
                                @error('ends_at') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field full">
                                <span class="field-label">Target kelompok usia</span>
                                @foreach ($ageGroups as $ageGroup)
                                    <label class="checkbox-field">
                                        <input
                                            class="advertisement-age-group"
                                            type="checkbox"
                                            name="age_groups[]"
                                            value="{{ $ageGroup->id }}"
                                            data-active="{{ $ageGroup->is_active ? '1' : '0' }}"
                                            @checked(in_array($ageGroup->id, $oldAgeGroups))
                                            @disabled(! $ageGroup->is_active && ! in_array($ageGroup->id, $oldAgeGroups))
                                        >
                                        {{ $ageGroup->name }}{{ $ageGroup->is_active ? '' : ' (nonaktif)' }}
                                    </label>
                                @endforeach
                                @error('age_groups') <p class="field-error">{{ $message }}</p> @enderror
                                @error('age_groups.*') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <label class="checkbox-field field full">
                                <input type="hidden" name="is_active" value="0">
                                <input id="advertisementActive" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                Kampanye aktif
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="button secondary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="button" type="submit" @disabled($ageGroups->isEmpty())>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const advertisementsModal = document.getElementById('advertisementsModal');
        const advertisementsForm = document.getElementById('advertisementsForm');
        const advertisementAgeGroups = [...document.querySelectorAll('.advertisement-age-group')];

        advertisementsModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const editing = trigger.dataset.mode === 'edit';
            const selectedAgeGroups = editing ? trigger.dataset.ageGroups.split(',') : [];
            advertisementsForm.action = trigger.dataset.action || @json(route('admin.advertisements.store'));
            document.getElementById('advertisementsMethod').value = editing ? 'PUT' : '';
            document.getElementById('advertisementsRecordId').value = editing ? trigger.dataset.recordId : '';
            document.getElementById('advertisementTitle').value = editing ? trigger.dataset.title : '';
            document.getElementById('advertisementDescription').value = editing ? trigger.dataset.description : '';
            document.getElementById('advertisementStartsAt').value = editing ? trigger.dataset.startsAt : '';
            document.getElementById('advertisementEndsAt').value = editing ? trigger.dataset.endsAt : '';
            document.getElementById('advertisementActive').checked = editing ? trigger.dataset.active === '1' : true;
            document.getElementById('advertisementVideo').required = !editing;
            document.getElementById('videoOptionalLabel').hidden = !editing;
            document.getElementById('currentVideoMessage').hidden = !editing;
            if (editing) {
                document.getElementById('currentVideoMessage').textContent = `File saat ini: ${trigger.dataset.video}`;
            }
            advertisementAgeGroups.forEach((checkbox) => {
                const selected = selectedAgeGroups.includes(checkbox.value);
                checkbox.checked = selected;
                checkbox.disabled = checkbox.dataset.active !== '1' && !selected;
            });
            document.getElementById('advertisementsModalTitle').textContent = editing ? 'Ubah video promosi' : 'Tambah video promosi';
        });

        if (advertisementsModal.dataset.open === 'true') {
            bootstrap.Modal.getOrCreateInstance(advertisementsModal).show();
        }
    </script>
@endpush
