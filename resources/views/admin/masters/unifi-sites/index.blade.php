@extends('admin.layout')

@section('title', 'Site UniFi')

@section('content')
    @include('admin.masters._feedback')
    <div class="page-heading">
        <div>
            <p class="muted">Master Data</p>
            <h1>Site UniFi</h1>
        </div>
        <button class="button" type="button" data-bs-toggle="modal" data-bs-target="#unifiSitesModal" @disabled($branches->isEmpty())>Tambah site</button>
    </div>
    <p class="muted">Simpan pemetaan site saja. Jangan masukkan API key atau kata sandi controller di sini.</p>
    @if ($branches->isEmpty())
        <div class="notice">Buat master cabang terlebih dahulu sebelum menambahkan site.</div>
    @endif

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Cabang</th>
                    <th>Nama site</th>
                    <th>Site ID</th>
                    <th>Controller</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sites as $site)
                    <tr>
                        <td>{{ $site->branch->name }}</td>
                        <td>{{ $site->name }}</td>
                        <td>{{ $site->site_id }}</td>
                        <td>{{ $site->controller_name ?: '—' }}</td>
                        <td><span class="badge {{ $site->is_active ? 'active' : '' }}">{{ $site->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <button
                                    class="edit-trigger"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#unifiSitesModal"
                                    data-mode="edit"
                                    data-action="{{ route('admin.unifi-sites.update', $site) }}"
                                    data-record-id="{{ $site->id }}"
                                    data-branch-id="{{ $site->branch_id }}"
                                    data-name="{{ $site->name }}"
                                    data-site-id="{{ $site->site_id }}"
                                    data-controller-name="{{ $site->controller_name }}"
                                    data-active="{{ $site->is_active ? '1' : '0' }}"
                                >Ubah</button>
                                <form method="POST" action="{{ route('admin.unifi-sites.destroy', $site) }}" onsubmit="return confirm('Hapus site ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada site UniFi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $sites->links() }}</div>

    @php($oldRecordId = old('record_id'))
    <div class="modal fade" id="unifiSitesModal" tabindex="-1" aria-labelledby="unifiSitesModalTitle" aria-hidden="true" data-open="{{ session('open_modal') === 'unifi-sites' ? 'true' : 'false' }}">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="unifiSitesModalTitle">Tambah site UniFi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="unifiSitesForm" method="POST" action="{{ $oldRecordId ? route('admin.unifi-sites.update', $oldRecordId) : route('admin.unifi-sites.store') }}">
                    @csrf
                    <input id="unifiSitesMethod" type="hidden" name="_method" value="{{ old('_method') }}">
                    <input id="unifiSitesRecordId" type="hidden" name="record_id" value="{{ old('record_id') }}">
                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="field">
                                <label for="siteBranchId">Cabang</label>
                                <select id="siteBranchId" name="branch_id" required>
                                    <option value="">Pilih cabang</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }} ({{ $branch->code }})</option>
                                    @endforeach
                                </select>
                                @error('branch_id') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="siteName">Nama site</label>
                                <input id="siteName" name="name" value="{{ old('name') }}" maxlength="255" required>
                                @error('name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="siteId">Site ID UniFi</label>
                                <input id="siteId" name="site_id" value="{{ old('site_id') }}" maxlength="120" required>
                                @error('site_id') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="controllerName">Label controller (opsional)</label>
                                <input id="controllerName" name="controller_name" value="{{ old('controller_name') }}" maxlength="255">
                                @error('controller_name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <label class="checkbox-field field full">
                                <input type="hidden" name="is_active" value="0">
                                <input id="siteActive" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                Site aktif
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="button secondary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="button" type="submit" @disabled($branches->isEmpty())>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const unifiSitesModal = document.getElementById('unifiSitesModal');
        const unifiSitesForm = document.getElementById('unifiSitesForm');

        unifiSitesModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const editing = trigger.dataset.mode === 'edit';
            unifiSitesForm.action = trigger.dataset.action || @json(route('admin.unifi-sites.store'));
            document.getElementById('unifiSitesMethod').value = editing ? 'PUT' : '';
            document.getElementById('unifiSitesRecordId').value = editing ? trigger.dataset.recordId : '';
            document.getElementById('siteBranchId').value = editing ? trigger.dataset.branchId : '';
            document.getElementById('siteName').value = editing ? trigger.dataset.name : '';
            document.getElementById('siteId').value = editing ? trigger.dataset.siteId : '';
            document.getElementById('controllerName').value = editing ? trigger.dataset.controllerName : '';
            document.getElementById('siteActive').checked = editing ? trigger.dataset.active === '1' : true;
            document.getElementById('unifiSitesModalTitle').textContent = editing ? 'Ubah site UniFi' : 'Tambah site UniFi';
        });

        if (unifiSitesModal.dataset.open === 'true') {
            bootstrap.Modal.getOrCreateInstance(unifiSitesModal).show();
        }
    </script>
@endpush
