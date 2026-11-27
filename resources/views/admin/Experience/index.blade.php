@extends('layouts.admin')

@section('title', 'Experience | Admin Portfolio')
@section('page_title', 'Experience')

@push('styles')
  @vite('resources/css/admin-experience.css')
@endpush

@section('content')
<div class="stack-gap">
  @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-error">
      <strong>Periksa kembali inputan:</strong>
      <ul style="margin-top: 6px; padding-left: 18px;">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-head">
      <div>
        <h2>Daftar Experience</h2>
        <small>Kelola riwayat kerja, proyek riset, dan tanggung jawab utama yang tampil di halaman publik.</small>
      </div>

      <button type="button" class="btn btn-primary" id="btn-open-create">
        + Tambah Experience
      </button>
    </div>

    @if($experiences->isNotEmpty())
      <div class="exp-grid">
        @foreach($experiences as $exp)
          @php
            $lines = preg_split('/\r\n|\r|\n/u', trim((string) $exp->responsibilities), -1, PREG_SPLIT_NO_EMPTY) ?: [];
          @endphp

          <article class="exp-item">
            <div class="exp-item-head">
              <div>
                <div class="exp-role-title">{{ $exp->role }}</div>
                <div class="exp-org-line">{{ $exp->organization }}</div>
              </div>

              <div class="exp-badges">
                <span class="badge-soft">{{ $exp->period }}</span>
                <span class="badge-order">Urutan: {{ $exp->sort_order }}</span>
              </div>
            </div>

            @if(!empty($lines))
              <ul class="exp-bullets">
                @foreach($lines as $line)
                  <li>{{ $line }}</li>
                @endforeach
              </ul>
            @endif

            <div class="exp-actions">
              <button type="button"
                      class="btn btn-outline btn-edit-exp"
                      data-id="{{ $exp->id }}"
                      data-role="{{ $exp->role }}"
                      data-organization="{{ $exp->organization }}"
                      data-period="{{ $exp->period }}"
                      data-sort-order="{{ $exp->sort_order }}"
                      data-responsibilities="{{ $exp->responsibilities }}"
                      data-update-url="{{ route('admin.experiences.update', ['experience' => $exp->id]) }}">
                ✎ Edit
              </button>

              <form class="form-delete"
                    data-confirm-message="Yakin ingin menghapus pengalaman kerja '{{ $exp->role }}'?"
                    action="{{ route('admin.experiences.destroy', ['experience' => $exp->id]) }}"
                    method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
              </form>
            </div>
          </article>
        @endforeach
      </div>
    @else
      <div class="empty-state">
        <p>Belum ada data experience yang tersimpan.</p>
        <button type="button" class="btn btn-primary" id="btn-open-create-empty">+ Tambah Experience Pertama</button>
      </div>
    @endif
  </div>
</div>

<!-- Modal Create / Update Experience -->
<div class="modal-backdrop {{ $errors->any() ? 'open' : '' }}" id="experience-modal" role="dialog" aria-modal="true" aria-labelledby="experience-modal-title">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="experience-modal-title">Tambah Experience</h3>
      <button type="button" class="modal-close" id="btn-close-exp-modal" aria-label="Tutup modal">×</button>
    </div>

    <form id="experience-form" action="{{ route('admin.experiences.store') }}" method="POST">
      @csrf
      <input type="hidden" name="_method" id="exp-form-method" value="POST" />

      <div class="grid-2">
        <div class="field">
          <label for="exp-role">Role / Posisi</label>
          <input type="text" id="exp-role" name="role" value="{{ old('role') }}" placeholder="Contoh: Fullstack Developer, Research Project" required />
        </div>

        <div class="field">
          <label for="exp-organization">Instansi / Perusahaan</label>
          <input type="text" id="exp-organization" name="organization" value="{{ old('organization') }}" placeholder="Contoh: Universitas Harkat Negeri" required />
        </div>

        <div class="field">
          <label for="exp-period">Periode</label>
          <input type="text" id="exp-period" name="period" value="{{ old('period') }}" placeholder="Contoh: Mar 2026 – Oct 2026" required />
        </div>

        <div class="field">
          <label for="exp-sort-order">Urutan Tampil</label>
          <input type="number" id="exp-sort-order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>
      </div>

      <div class="field">
        <label>Poin Tanggung Jawab / Pencapaian</label>
        <div class="resp-fields" id="resp-fields">
          @php
            $oldItems = old('responsibilities_items');
            if (!is_array($oldItems) || count($oldItems) === 0) {
                $oldItems = [''];
            }
          @endphp
          @foreach($oldItems as $item)
            <div class="resp-entry">
              <input type="text" name="responsibilities_items[]" value="{{ $item }}" placeholder="Contoh: Mengembangkan aplikasi WebGIS berbasis web..." required />
              <button type="button" class="btn btn-danger remove-resp" @if(count($oldItems) === 1) disabled @endif>Hapus</button>
            </div>
          @endforeach
        </div>

        <template id="resp-entry-template">
          <div class="resp-entry">
            <input type="text" name="responsibilities_items[]" placeholder="Contoh: Mengelola database MongoDB & validasi data..." required />
            <button type="button" class="btn btn-danger remove-resp">Hapus</button>
          </div>
        </template>

        <div>
          <button type="button" class="btn btn-outline" id="add-resp">+ Tambah Poin</button>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="btn-cancel-exp-modal">Batal</button>
        <button type="submit" class="btn btn-primary" id="exp-submit-btn">Simpan Experience</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const expModal = document.getElementById('experience-modal');
  const expForm = document.getElementById('experience-form');
  const expMethodInput = document.getElementById('exp-form-method');
  const expModalTitle = document.getElementById('experience-modal-title');
  const expSubmitBtn = document.getElementById('exp-submit-btn');

  const roleInput = document.getElementById('exp-role');
  const orgInput = document.getElementById('exp-organization');
  const periodInput = document.getElementById('exp-period');
  const sortInput = document.getElementById('exp-sort-order');

  const respFields = document.getElementById('resp-fields');
  const respTemplate = document.getElementById('resp-entry-template');
  const addRespBtn = document.getElementById('add-resp');

  const storeUrl = expForm.action;

  function updateRespButtons() {
    const rows = respFields.querySelectorAll('.resp-entry');
    rows.forEach((row) => {
      row.querySelector('.remove-resp').disabled = rows.length === 1;
    });
  }

  function setResponsibilityRows(lines) {
    const cleanLines = Array.isArray(lines) && lines.length > 0 ? lines : [''];
    respFields.innerHTML = '';
    cleanLines.forEach((text) => {
      const clone = respTemplate.content.cloneNode(true);
      clone.querySelector('input').value = text;
      respFields.appendChild(clone);
    });
    updateRespButtons();
  }

  function openCreateModal() {
    expForm.action = storeUrl;
    expMethodInput.value = 'POST';
    expModalTitle.textContent = 'Tambah Experience';
    expSubmitBtn.textContent = 'Simpan Experience';

    roleInput.value = '';
    orgInput.value = '';
    periodInput.value = '';
    sortInput.value = '0';
    setResponsibilityRows(['']);

    expModal.classList.add('open');
    roleInput.focus();
  }

  function openEditModal(btn) {
    expForm.action = btn.dataset.updateUrl;
    expMethodInput.value = 'PUT';
    expModalTitle.textContent = 'Edit Experience';
    expSubmitBtn.textContent = 'Update Experience';

    roleInput.value = btn.dataset.role || '';
    orgInput.value = btn.dataset.organization || '';
    periodInput.value = btn.dataset.period || '';
    sortInput.value = btn.dataset.sortOrder || '0';

    const rawResp = (btn.dataset.responsibilities || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean);
    setResponsibilityRows(rawResp);

    expModal.classList.add('open');
    roleInput.focus();
  }

  document.getElementById('btn-open-create')?.addEventListener('click', openCreateModal);
  document.getElementById('btn-open-create-empty')?.addEventListener('click', openCreateModal);

  document.querySelectorAll('.btn-edit-exp').forEach((btn) => {
    btn.addEventListener('click', () => openEditModal(btn));
  });

  function closeExpModal() {
    expModal.classList.remove('open');
  }

  document.getElementById('btn-close-exp-modal')?.addEventListener('click', closeExpModal);
  document.getElementById('btn-cancel-exp-modal')?.addEventListener('click', closeExpModal);

  expModal?.addEventListener('click', (e) => {
    if (e.target === expModal) closeExpModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeExpModal();
  });

  addRespBtn?.addEventListener('click', () => {
    respFields.appendChild(respTemplate.content.cloneNode(true));
    updateRespButtons();
  });

  respFields?.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.remove-resp');
    if (!removeBtn || respFields.querySelectorAll('.resp-entry').length === 1) return;
    removeBtn.closest('.resp-entry').remove();
    updateRespButtons();
  });

  updateRespButtons();
</script>
@endpush