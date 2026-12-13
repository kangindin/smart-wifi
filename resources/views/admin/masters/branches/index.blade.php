@extends('admin.layout')

@section('title', 'Cabang')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted">Master Data</p>
            <h1>Cabang</h1>
        </div>
        <button class="button" type="button" data-bs-toggle="modal" data-bs-target="#branchesModal">Tambah cabang</button>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama cabang</th>
                    <th>Alamat</th>
                    <th>Site UniFi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($branches as $branch)
                    <tr>
                        <td>{{ $branch->code }}</td>
                        <td>{{ $branch->name }}</td>
                        <td>{{ $branch->address ?: '—' }}</td>
                        <td>{{ $branch->unifi_sites_count }}</td>
                        <td><span class="badge {{ $branch->is_active ? 'active' : '' }}">{{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <button
                                    class="edit-trigger"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#branchesModal"
                                    data-mode="edit"
                                    data-action="{{ route('admin.branches.update', $branch) }}"
                                    data-record-id="{{ $branch->id }}"
                                    data-code="{{ $branch->code }}"
                                    data-name="{{ $branch->name }}"
                                    data-address="{{ $branch->address }}"
                                    data-active="{{ $branch->is_active ? '1' : '0' }}"
                                >Ubah</button>
                                <form method="POST" action="{{ route('admin.branches.destroy', $branch) }}" onsubmit="return confirm('Hapus cabang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada data cabang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $branches->links() }}</div>

    @php($oldRecordId = old('record_id'))
    <div class="modal fade" id="branchesModal" tabindex="-1" aria-labelledby="branchesModalTitle" aria-hidden="true" data-open="{{ session('open_modal') === 'branches' ? 'true' : 'false' }}">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="branchesModalTitle">Tambah cabang</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="branchesForm" method="POST" action="{{ $oldRecordId ? route('admin.branches.update', $oldRecordId) : route('admin.branches.store') }}">
                    @csrf
                    <input id="branchesMethod" type="hidden" name="_method" value="{{ old('_method') }}">
                    <input id="branchesRecordId" type="hidden" name="record_id" value="{{ old('record_id') }}">
                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="field">
                                <label for="branchCode">Kode cabang</label>
                                <input id="branchCode" name="code" value="{{ old('code') }}" maxlength="32" required>
                                @error('code') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="branchName">Nama cabang</label>
                                <input id="branchName" name="name" value="{{ old('name') }}" maxlength="255" required>
                                @error('name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field full">
                                <label for="branchAddress">Alamat</label>
                                <textarea id="branchAddress" name="address" maxlength="255">{{ old('address') }}</textarea>
                                @error('address') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <label class="checkbox-field field full">
                                <input type="hidden" name="is_active" value="0">
                                <input id="branchActive" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                Cabang aktif
                            </label>
                        </div>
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
        const branchesModal = document.getElementById('branchesModal');
        const branchesForm = document.getElementById('branchesForm');

        branchesModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const editing = trigger.dataset.mode === 'edit';
            branchesForm.action = trigger.dataset.action || @json(route('admin.branches.store'));
            document.getElementById('branchesMethod').value = editing ? 'PUT' : '';
            document.getElementById('branchesRecordId').value = editing ? trigger.dataset.recordId : '';
            document.getElementById('branchCode').value = editing ? trigger.dataset.code : '';
            document.getElementById('branchName').value = editing ? trigger.dataset.name : '';
            document.getElementById('branchAddress').value = editing ? trigger.dataset.address : '';
            document.getElementById('branchActive').checked = editing ? trigger.dataset.active === '1' : true;
            document.getElementById('branchesModalTitle').textContent = editing ? 'Ubah cabang' : 'Tambah cabang';
        });

        if (branchesModal.dataset.open === 'true') {
            bootstrap.Modal.getOrCreateInstance(branchesModal).show();
        }
    </script>
@endpush
