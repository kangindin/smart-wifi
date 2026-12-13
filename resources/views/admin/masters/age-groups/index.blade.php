@extends('admin.layout')

@section('title', 'Kelompok Usia')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted">Master Data</p>
            <h1>Kelompok Usia</h1>
        </div>
        <button class="button" type="button" data-bs-toggle="modal" data-bs-target="#ageGroupsModal">Tambah kelompok</button>
    </div>
    <p class="muted">Gunakan kategori sukarela; jangan meminta tanggal lahir lengkap.</p>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama kelompok</th>
                    <th>Rentang usia</th>
                    <th>Video terkait</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ageGroups as $ageGroup)
                    <tr>
                        <td>{{ $ageGroup->name }}</td>
                        <td>
                            @if ($ageGroup->min_age === null && $ageGroup->max_age === null)
                                Tidak dibatasi
                            @else
                                {{ $ageGroup->min_age ?? '—' }}–{{ $ageGroup->max_age ?? '—' }} tahun
                            @endif
                        </td>
                        <td>{{ $ageGroup->advertisements_count }}</td>
                        <td><span class="badge {{ $ageGroup->is_active ? 'active' : '' }}">{{ $ageGroup->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <button
                                    class="edit-trigger"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#ageGroupsModal"
                                    data-mode="edit"
                                    data-action="{{ route('admin.age-groups.update', $ageGroup) }}"
                                    data-record-id="{{ $ageGroup->id }}"
                                    data-name="{{ $ageGroup->name }}"
                                    data-min-age="{{ $ageGroup->min_age }}"
                                    data-max-age="{{ $ageGroup->max_age }}"
                                    data-active="{{ $ageGroup->is_active ? '1' : '0' }}"
                                >Ubah</button>
                                <form method="POST" action="{{ route('admin.age-groups.destroy', $ageGroup) }}" onsubmit="return confirm('Hapus kelompok ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada kelompok usia.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $ageGroups->links() }}</div>

    @php($oldRecordId = old('record_id'))
    <div class="modal fade" id="ageGroupsModal" tabindex="-1" aria-labelledby="ageGroupsModalTitle" aria-hidden="true" data-open="{{ session('open_modal') === 'age-groups' ? 'true' : 'false' }}">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="ageGroupsModalTitle">Tambah kelompok usia</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="ageGroupsForm" method="POST" action="{{ $oldRecordId ? route('admin.age-groups.update', $oldRecordId) : route('admin.age-groups.store') }}">
                    @csrf
                    <input id="ageGroupsMethod" type="hidden" name="_method" value="{{ old('_method') }}">
                    <input id="ageGroupsRecordId" type="hidden" name="record_id" value="{{ old('record_id') }}">
                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="field full">
                                <label for="ageGroupName">Nama kelompok</label>
                                <input id="ageGroupName" name="name" value="{{ old('name') }}" maxlength="255" required>
                                @error('name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="ageGroupMinAge">Usia minimum (opsional)</label>
                                <input id="ageGroupMinAge" name="min_age" type="number" min="0" max="120" value="{{ old('min_age') }}">
                                @error('min_age') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="ageGroupMaxAge">Usia maksimum (opsional)</label>
                                <input id="ageGroupMaxAge" name="max_age" type="number" min="0" max="120" value="{{ old('max_age') }}">
                                @error('max_age') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <label class="checkbox-field field full">
                                <input type="hidden" name="is_active" value="0">
                                <input id="ageGroupActive" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                Kelompok aktif dan dapat dipilih pengunjung
                            </label>
                        </div>
                        <p class="muted mt-3 mb-0">Kategori tetap dipilih sukarela oleh pengunjung; rentang usia tidak digunakan untuk meminta tanggal lahir.</p>
                    </div>
                    <div class="modal-footer">
                        <button class="button secondary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="button" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const ageGroupsModal = document.getElementById('ageGroupsModal');
        const ageGroupsForm = document.getElementById('ageGroupsForm');

        ageGroupsModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const editing = trigger.dataset.mode === 'edit';
            ageGroupsForm.action = trigger.dataset.action || @json(route('admin.age-groups.store'));
            document.getElementById('ageGroupsMethod').value = editing ? 'PUT' : '';
            document.getElementById('ageGroupsRecordId').value = editing ? trigger.dataset.recordId : '';
            document.getElementById('ageGroupName').value = editing ? trigger.dataset.name : '';
            document.getElementById('ageGroupMinAge').value = editing ? trigger.dataset.minAge : '';
            document.getElementById('ageGroupMaxAge').value = editing ? trigger.dataset.maxAge : '';
            document.getElementById('ageGroupActive').checked = editing ? trigger.dataset.active === '1' : true;
            document.getElementById('ageGroupsModalTitle').textContent = editing ? 'Ubah kelompok usia' : 'Tambah kelompok usia';
        });

        if (ageGroupsModal.dataset.open === 'true') {
            bootstrap.Modal.getOrCreateInstance(ageGroupsModal).show();
        }
    </script>
@endpush
