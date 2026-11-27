@extends('layouts.admin')

@section('title', 'Competencies | Admin Portfolio')
@section('page_title', 'Competencies')

@push('styles')
  @vite('resources/css/admin-competency.css')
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
        <h2>Daftar Competencies</h2>
        <small>Kelola kategori kompetensi teknis dan non-teknis beserta daftar skill-nya.</small>
      </div>

      <button type="button" class="btn btn-primary" id="btn-open-create">
        + Tambah Competency
      </button>
    </div>

    @if($competencies->isNotEmpty())
      <div class="filter-pills" role="tablist" aria-label="Filter kompetensi">
        <button type="button" class="filter-pill active" data-filter="all">Semua ({{ $competencies->count() }})</button>
        <button type="button" class="filter-pill" data-filter="technical">Technical ({{ $competencies->where('type', 'technical')->count() }})</button>
        <button type="button" class="filter-pill" data-filter="soft">Non-Technical ({{ $competencies->where('type', 'soft')->count() }})</button>
      </div>

      <div class="comp-grid" id="comp-grid">
        @foreach($competencies as $comp)
          @php
            $skillList = array_values(array_filter(array_map('trim', explode(',', (string) $comp->skills))));
            $isSoft = $comp->type === 'soft';
          @endphp

          <article class="comp-item" data-type="{{ $comp->type }}">
            <div>
              <div class="comp-top-row">
                <span class="badge-type {{ $isSoft ? 'soft' : '' }}">
                  {{ $isSoft ? 'Non-Technical' : 'Technical' }}
                </span>
                <span class="badge-meta">{{ count($skillList) }} Skill · Urutan: {{ $comp->sort_order }}</span>
              </div>

              <div class="comp-title">{{ $comp->category_title }}</div>

              @if(!empty($skillList))
                <div class="skill-chips">
                  @foreach($skillList as $sk)
                    <span class="skill-chip">{{ $sk }}</span>
                  @endforeach
                </div>
              @endif
            </div>

            <div class="comp-actions">
              <button type="button"
                      class="btn btn-outline btn-edit-comp"
                      data-category-title="{{ $comp->category_title }}"
                      data-type="{{ $comp->type }}"
                      data-skills="{{ $comp->skills }}"
                      data-sort-order="{{ $comp->sort_order }}"
                      data-update-url="{{ route('admin.competencies.update', ['competency' => $comp->id]) }}">
                ✎ Edit
              </button>

              <form class="form-delete"
                    data-confirm-message="Yakin ingin menghapus competency '{{ $comp->category_title }}'?"
                    action="{{ route('admin.competencies.destroy', ['competency' => $comp->id]) }}"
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
        <p>Belum ada data Competencies yang tersimpan.</p>
        <button type="button" class="btn btn-primary" id="btn-open-create-empty">+ Tambah Competency Pertama</button>
      </div>
    @endif
  </div>
</div>

<!-- Modal Create / Update Competency -->
<div class="modal-backdrop {{ $errors->any() ? 'open' : '' }}" id="competency-modal" role="dialog" aria-modal="true" aria-labelledby="competency-modal-title">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="competency-modal-title">Tambah Competency</h3>
      <button type="button" class="modal-close" id="btn-close-comp-modal" aria-label="Tutup modal">×</button>
    </div>

    <form id="competency-form" action="{{ route('admin.competencies.store') }}" method="POST">
      @csrf
      <input type="hidden" name="_method" id="comp-form-method" value="POST" />

      <div class="grid-2">
        <div class="field">
          <label for="comp-category-title">Judul Kategori</label>
          <input type="text" id="comp-category-title" name="category_title" value="{{ old('category_title') }}" placeholder="Contoh: Web Development" required />
        </div>

        <div class="field">
          <label for="comp-type">Jenis Kompetensi</label>
          <select id="comp-type" name="type" required>
            <option value="technical" {{ old('type') === 'technical' ? 'selected' : '' }}>Technical Competency</option>
            <option value="soft" {{ old('type') === 'soft' ? 'selected' : '' }}>Non-Technical Competency</option>
          </select>
        </div>

        <div class="field">
          <label for="comp-sort-order">Urutan Tampil</label>
          <input type="number" id="comp-sort-order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>
      </div>

      <div class="field">
        <label>Daftar Skill / Kompetensi</label>
        <small>Setiap item maksimal 2.000 karakter dan total daftar maksimal 2.000 karakter.</small>
        <div class="skill-fields" id="skill-fields">
          @php
            $oldSkills = old('skill_items');
            if (!is_array($oldSkills) || count($oldSkills) === 0) {
                $oldSkills = [''];
            }
          @endphp
          @foreach($oldSkills as $sk)
            <div class="skill-entry">
              <input type="text" name="skill_items[]" value="{{ $sk }}" placeholder="Contoh: Laravel" required />
              <button type="button" class="btn btn-danger remove-skill" @if(count($oldSkills) === 1) disabled @endif>Hapus</button>
            </div>
          @endforeach
        </div>

        <template id="skill-entry-template">
          <div class="skill-entry">
            <input type="text" name="skill_items[]" placeholder="Contoh: Python / Problem Solving" required />
            <button type="button" class="btn btn-danger remove-skill">Hapus</button>
          </div>
        </template>

        <div>
          <button type="button" class="btn btn-outline" id="add-skill">+ Tambah Skill</button>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="btn-cancel-comp-modal">Batal</button>
        <button type="submit" class="btn btn-primary" id="comp-submit-btn">Simpan Competency</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const compModal = document.getElementById('competency-modal');
  const compForm = document.getElementById('competency-form');
  const compMethodInput = document.getElementById('comp-form-method');
  const compModalTitle = document.getElementById('competency-modal-title');
  const compSubmitBtn = document.getElementById('comp-submit-btn');

  const categoryInput = document.getElementById('comp-category-title');
  const typeSelect = document.getElementById('comp-type');
  const sortInput = document.getElementById('comp-sort-order');

  const skillFields = document.getElementById('skill-fields');
  const skillTemplate = document.getElementById('skill-entry-template');
  const addSkillBtn = document.getElementById('add-skill');

  const storeUrl = compForm.action;

  function updateSkillButtons() {
    const rows = skillFields.querySelectorAll('.skill-entry');
    rows.forEach((row) => {
      row.querySelector('.remove-skill').disabled = rows.length === 1;
    });
  }

  function setSkillRows(items) {
    const cleanItems = Array.isArray(items) && items.length > 0 ? items : [''];
    skillFields.innerHTML = '';
    cleanItems.forEach((text) => {
      const clone = skillTemplate.content.cloneNode(true);
      clone.querySelector('input').value = text;
      skillFields.appendChild(clone);
    });
    updateSkillButtons();
  }

  function openCreateModal() {
    compForm.action = storeUrl;
    compMethodInput.value = 'POST';
    compModalTitle.textContent = 'Tambah Competency';
    compSubmitBtn.textContent = 'Simpan Competency';

    categoryInput.value = '';
    typeSelect.value = 'technical';
    sortInput.value = '0';
    setSkillRows(['']);

    compModal.classList.add('open');
    categoryInput.focus();
  }

  function openEditModal(btn) {
    compForm.action = btn.dataset.updateUrl;
    compMethodInput.value = 'PUT';
    compModalTitle.textContent = 'Edit Competency';
    compSubmitBtn.textContent = 'Update Competency';

    categoryInput.value = btn.dataset.categoryTitle || '';
    typeSelect.value = btn.dataset.type || 'technical';
    sortInput.value = btn.dataset.sortOrder || '0';

    const rawSkills = (btn.dataset.skills || '').split(/\s*,\s*|\r?\n/).map(s => s.trim()).filter(Boolean);
    setSkillRows(rawSkills);

    compModal.classList.add('open');
    categoryInput.focus();
  }

  document.getElementById('btn-open-create')?.addEventListener('click', openCreateModal);
  document.getElementById('btn-open-create-empty')?.addEventListener('click', openCreateModal);

  document.querySelectorAll('.btn-edit-comp').forEach((btn) => {
    btn.addEventListener('click', () => openEditModal(btn));
  });

  function closeCompModal() {
    compModal.classList.remove('open');
  }

  document.getElementById('btn-close-comp-modal')?.addEventListener('click', closeCompModal);
  document.getElementById('btn-cancel-comp-modal')?.addEventListener('click', closeCompModal);

  compModal?.addEventListener('click', (e) => {
    if (e.target === compModal) closeCompModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeCompModal();
  });

  addSkillBtn?.addEventListener('click', () => {
    skillFields.appendChild(skillTemplate.content.cloneNode(true));
    updateSkillButtons();
  });

  skillFields?.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.remove-skill');
    if (!removeBtn || skillFields.querySelectorAll('.skill-entry').length === 1) return;
    removeBtn.closest('.skill-entry').remove();
    updateSkillButtons();
  });

  // Filter Pills
  const filterPills = document.querySelectorAll('.filter-pill');
  const compItems = document.querySelectorAll('.comp-item');
  filterPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      filterPills.forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const filter = pill.dataset.filter;
      compItems.forEach((item) => {
        const match = filter === 'all' || item.dataset.type === filter;
        item.classList.toggle('hidden', !match);
      });
    });
  });

  updateSkillButtons();
</script>
@endpush