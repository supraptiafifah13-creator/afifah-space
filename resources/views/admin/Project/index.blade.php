@extends('layouts.admin')

@section('title', 'Project Experience | Admin Portfolio')
@section('page_title', 'Project Experience')

@push('styles')
  @vite('resources/css/admin-project.css')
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
        <h2>Daftar Project Experience</h2>
        <small>Kelola proyek unggulan, kategori filter, teknologi yang digunakan, dan poin implementasi.</small>
      </div>

      <button type="button" class="btn btn-primary" id="btn-open-create">
        + Tambah Project
      </button>
    </div>

    @if($projects->isNotEmpty())
      <div class="filter-pills" role="tablist" aria-label="Filter proyek">
        <button type="button" class="filter-pill active" data-filter="all">Semua ({{ $projects->count() }})</button>
        @foreach($categoryOptions as $category => $label)
          <button type="button" class="filter-pill" data-filter="{{ $category }}">{{ $label }} ({{ $categoryCounts[$category] }})</button>
        @endforeach
      </div>

      <div class="project-grid" id="project-grid">
        @foreach($projects as $proj)
          @php
            $techs = array_values(array_filter(array_map('trim', explode(',', (string) $proj->tech_stack))));
            $highlights = preg_split('/\r\n|\r|\n/u', trim((string) $proj->highlights), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $projectCategories = $proj->categories ?? [];
          @endphp

          <article class="project-item" data-categories="{{ implode(',', $projectCategories) }}">
            <div>
              @if($proj->image_path)
                <img class="project-cover" src="{{ asset('storage/' . $proj->image_path) }}" alt="Foto {{ $proj->title }}" loading="lazy" />
              @endif
              <div class="project-top-row">
                <div class="project-category-list">
                  @foreach($projectCategories as $category)
                    <span class="badge-cat">{{ $categoryOptions[$category] ?? $category }}</span>
                  @endforeach
                </div>
                <span class="badge-meta">
                  @if($proj->badge_label)
                    <span>{{ $proj->badge_label }}</span> ·
                  @endif
                  <span>Urutan: {{ $proj->sort_order }}</span>
                </span>
              </div>

              <div class="project-title">{{ $proj->title }}</div>
              @if($proj->subtitle)
                <div class="project-subtitle">{{ $proj->subtitle }}</div>
              @endif
              <div class="project-role">{{ $proj->role }}</div>

              <p class="project-summary">{{ $proj->summary }}</p>

              @if(!empty($techs))
                <div class="tech-list">
                  @foreach($techs as $t)
                    <span class="tech-chip">{{ $t }}</span>
                  @endforeach
                </div>
              @endif

              @if(!empty($highlights))
                <div class="highlight-box">
                  <div class="highlight-box-title">Poin Implementasi ({{ count($highlights) }})</div>
                  <ul class="highlight-bullets">
                    @foreach($highlights as $hl)
                      <li>{{ $hl }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif
            </div>

            <div class="project-actions">
              <button type="button"
                      class="btn btn-outline btn-edit-proj"
                      data-title="{{ $proj->title }}"
                      data-subtitle="{{ $proj->subtitle }}"
                      data-role="{{ $proj->role }}"
                      data-categories="{{ implode(',', $projectCategories) }}"
                      data-badge-label="{{ $proj->badge_label }}"
                      data-tech-stack="{{ $proj->tech_stack }}"
                      data-summary="{{ $proj->summary }}"
                      data-highlights="{{ $proj->highlights }}"
                      data-image-url="{{ $proj->image_path ? asset('storage/' . $proj->image_path) : '' }}"
                      data-sort-order="{{ $proj->sort_order }}"
                      data-update-url="{{ route('admin.projects.update', ['project' => $proj->id]) }}">
                ✎ Edit
              </button>

              <form class="form-delete"
                    data-confirm-message="Yakin ingin menghapus project '{{ $proj->title }}'?"
                    action="{{ route('admin.projects.destroy', ['project' => $proj->id]) }}"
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
        <p>Belum ada data Project Experience yang tersimpan.</p>
        <button type="button" class="btn btn-primary" id="btn-open-create-empty">+ Tambah Project Pertama</button>
      </div>
    @endif
  </div>
</div>

<!-- Modal Create / Update Project -->
<div class="modal-backdrop {{ $errors->any() ? 'open' : '' }}" id="project-modal" role="dialog" aria-modal="true" aria-labelledby="project-modal-title">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="project-modal-title">Tambah Project Experience</h3>
      <button type="button" class="modal-close" id="btn-close-proj-modal" aria-label="Tutup modal">×</button>
    </div>

    <form id="project-form" action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="_method" id="proj-form-method" value="POST" />

      <div class="grid-2">
        <div class="field">
          <label for="proj-title">Nama Project</label>
          <input type="text" id="proj-title" name="title" value="{{ old('title') }}" placeholder="Contoh: WebGIS Kesehatan Kab. Tegal" required />
        </div>

        <div class="field">
          <label for="proj-subtitle">Subtitle / Instansi</label>
          <input type="text" id="proj-subtitle" name="subtitle" value="{{ old('subtitle') }}" placeholder="Contoh: Dinas Kesehatan Kab. Tegal" />
        </div>

        <div class="field">
          <label for="proj-role">Role di Project</label>
          <input type="text" id="proj-role" name="role" value="{{ old('role') }}" placeholder="Contoh: Full Stack Developer & ML Developer" required />
        </div>

        <div class="field">
          <span class="field-label">Kategori Filter</span>
          @php
            $oldCategories = old('categories');
            if ($oldCategories === null) {
                $oldCategories = $errors->has('categories') ? [] : ['web'];
            }
            if (!is_array($oldCategories)) {
                $oldCategories = [];
            }
          @endphp
          <div class="category-options" id="proj-categories">
            @foreach($categoryOptions as $category => $label)
              <label class="category-option" for="proj-category-{{ $category }}">
                <input type="checkbox"
                       id="proj-category-{{ $category }}"
                       name="categories[]"
                       value="{{ $category }}"
                       {{ in_array($category, $oldCategories, true) ? 'checked' : '' }} />
                <span>{{ $label }}</span>
              </label>
            @endforeach
          </div>
          <small>Pilih satu atau beberapa kategori.</small>
        </div>

        <div class="field">
          <label for="proj-badge">Label Badge / Tahun (Opsional)</label>
          <input type="text" id="proj-badge" name="badge_label" value="{{ old('badge_label') }}" placeholder="Contoh: 2026 / Computer Vision / NLP" />
        </div>

        <div class="field">
          <label for="proj-sort">Urutan Tampil</label>
          <input type="number" id="proj-sort" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>
      </div>

      <div class="field">
        <label for="proj-tech">Technologies (pisahkan dengan koma)</label>
        <input type="text" id="proj-tech" name="tech_stack" value="{{ old('tech_stack') }}" placeholder="Contoh: Python, Flask, Scikit-learn, MongoDB, HTML, CSS, JavaScript" required />
      </div>

      <div class="field">
        <label for="proj-image">Foto Proyek Web atau Mobile (opsional, maks. 5 MB)</label>
        <input type="file" id="proj-image" name="image" accept="image/jpeg,image/png,image/webp" />
        <small>Unggah foto baru untuk mengganti foto saat ini, atau gunakan opsi hapus di bawah.</small>
        <div class="project-image-preview" id="proj-image-preview">
          <img src="" alt="Pratinjau foto proyek" id="proj-image-preview-img" />
          <small id="proj-image-preview-label"></small>
        </div>
        <div class="project-image-removal" id="proj-image-removal">
          <label for="proj-remove-image">
            <input type="checkbox" id="proj-remove-image" name="remove_image" value="1" />
            Hapus foto saat ini
          </label>
        </div>
      </div>

      <div class="field">
        <label for="proj-summary">Ringkasan Singkat Project</label>
        <textarea id="proj-summary" name="summary" placeholder="Deskripsi ringkas tujuan dan fitur utama proyek..." required>{{ old('summary') }}</textarea>
      </div>

      <div class="field">
        <label>Poin Detail / Highlights</label>
        <div class="hl-fields" id="hl-fields">
          @php
            $oldHighlights = old('highlight_items');
            if (!is_array($oldHighlights) || count($oldHighlights) === 0) {
                $oldHighlights = [''];
            }
          @endphp
          @foreach($oldHighlights as $hl)
            <div class="hl-entry">
              <input type="text" name="highlight_items[]" value="{{ $hl }}" placeholder="Contoh: Mengembangkan aplikasi GIS berbasis web..." required />
              <button type="button" class="btn btn-danger remove-hl" @if(count($oldHighlights) === 1) disabled @endif>Hapus</button>
            </div>
          @endforeach
        </div>

        <template id="hl-entry-template">
          <div class="hl-entry">
            <input type="text" name="highlight_items[]" placeholder="Contoh: Mengintegrasikan fitur analisis sentimen ulasan..." required />
            <button type="button" class="btn btn-danger remove-hl">Hapus</button>
          </div>
        </template>

        <div>
          <button type="button" class="btn btn-outline" id="add-hl">+ Tambah Poin</button>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="btn-cancel-proj-modal">Batal</button>
        <button type="submit" class="btn btn-primary" id="proj-submit-btn">Simpan Project</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const projModal = document.getElementById('project-modal');
  const projForm = document.getElementById('project-form');
  const projMethodInput = document.getElementById('proj-form-method');
  const projModalTitle = document.getElementById('project-modal-title');
  const projSubmitBtn = document.getElementById('proj-submit-btn');

  const titleInput = document.getElementById('proj-title');
  const subtitleInput = document.getElementById('proj-subtitle');
  const roleInput = document.getElementById('proj-role');
  const categoryInputs = document.querySelectorAll('input[name="categories[]"]');
  const badgeInput = document.getElementById('proj-badge');
  const sortInput = document.getElementById('proj-sort');
  const techInput = document.getElementById('proj-tech');
  const summaryInput = document.getElementById('proj-summary');
  const imageInput = document.getElementById('proj-image');
  const imagePreview = document.getElementById('proj-image-preview');
  const imagePreviewImg = document.getElementById('proj-image-preview-img');
  const imagePreviewLabel = document.getElementById('proj-image-preview-label');
  const imageRemovalControl = document.getElementById('proj-image-removal');
  const removeImageInput = document.getElementById('proj-remove-image');
  let temporaryImageUrl = null;
  let currentImageUrl = '';

  const hlFields = document.getElementById('hl-fields');
  const hlTemplate = document.getElementById('hl-entry-template');
  const addHlBtn = document.getElementById('add-hl');

  const storeUrl = projForm.action;

  function setSelectedCategories(categories) {
    const selected = new Set(categories);
    categoryInputs.forEach((input) => {
      input.checked = selected.has(input.value);
    });
  }

  function updateHlButtons() {
    const rows = hlFields.querySelectorAll('.hl-entry');
    rows.forEach((row) => {
      row.querySelector('.remove-hl').disabled = rows.length === 1;
    });
  }

  function setHighlightRows(lines) {
    const cleanLines = Array.isArray(lines) && lines.length > 0 ? lines : [''];
    hlFields.innerHTML = '';
    cleanLines.forEach((text) => {
      const clone = hlTemplate.content.cloneNode(true);
      clone.querySelector('input').value = text;
      hlFields.appendChild(clone);
    });
    updateHlButtons();
  }

  function showImagePreview(url, label) {
    if (temporaryImageUrl && temporaryImageUrl !== url) {
      URL.revokeObjectURL(temporaryImageUrl);
      temporaryImageUrl = null;
    }

    imagePreviewImg.src = url || '';
    imagePreviewLabel.textContent = label || '';
    imagePreview.classList.toggle('visible', Boolean(url));
  }

  function openCreateModal() {
    projForm.action = storeUrl;
    projMethodInput.value = 'POST';
    projModalTitle.textContent = 'Tambah Project Experience';
    projSubmitBtn.textContent = 'Simpan Project';

    titleInput.value = '';
    subtitleInput.value = '';
    roleInput.value = '';
    setSelectedCategories(['web']);
    badgeInput.value = '';
    sortInput.value = '0';
    techInput.value = '';
    summaryInput.value = '';
    imageInput.value = '';
    currentImageUrl = '';
    removeImageInput.checked = false;
    imageRemovalControl.classList.remove('visible');
    showImagePreview('', '');
    setHighlightRows(['']);

    projModal.classList.add('open');
    titleInput.focus();
  }

  function openEditModal(btn) {
    projForm.action = btn.dataset.updateUrl;
    projMethodInput.value = 'PUT';
    projModalTitle.textContent = 'Edit Project Experience';
    projSubmitBtn.textContent = 'Update Project';

    titleInput.value = btn.dataset.title || '';
    subtitleInput.value = btn.dataset.subtitle || '';
    roleInput.value = btn.dataset.role || '';
    setSelectedCategories((btn.dataset.categories || '').split(',').filter(Boolean));
    badgeInput.value = btn.dataset.badgeLabel || '';
    sortInput.value = btn.dataset.sortOrder || '0';
    techInput.value = btn.dataset.techStack || '';
    summaryInput.value = btn.dataset.summary || '';
    imageInput.value = '';
    currentImageUrl = btn.dataset.imageUrl || '';
    removeImageInput.checked = false;
    imageRemovalControl.classList.toggle('visible', Boolean(currentImageUrl));
    showImagePreview(currentImageUrl, currentImageUrl ? 'Foto saat ini' : '');

    const rawHl = (btn.dataset.highlights || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean);
    setHighlightRows(rawHl);

    projModal.classList.add('open');
    titleInput.focus();
  }

  document.getElementById('btn-open-create')?.addEventListener('click', openCreateModal);
  document.getElementById('btn-open-create-empty')?.addEventListener('click', openCreateModal);

  document.querySelectorAll('.btn-edit-proj').forEach((btn) => {
    btn.addEventListener('click', () => openEditModal(btn));
  });

  function closeProjModal() {
    projModal.classList.remove('open');
  }

  document.getElementById('btn-close-proj-modal')?.addEventListener('click', closeProjModal);
  document.getElementById('btn-cancel-proj-modal')?.addEventListener('click', closeProjModal);

  projModal?.addEventListener('click', (e) => {
    if (e.target === projModal) closeProjModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeProjModal();
  });

  addHlBtn?.addEventListener('click', () => {
    hlFields.appendChild(hlTemplate.content.cloneNode(true));
    updateHlButtons();
  });

  hlFields?.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.remove-hl');
    if (!removeBtn || hlFields.querySelectorAll('.hl-entry').length === 1) return;
    removeBtn.closest('.hl-entry').remove();
    updateHlButtons();
  });

  imageInput?.addEventListener('change', () => {
    const file = imageInput.files[0];
    removeImageInput.checked = false;
    if (!file) {
      imageRemovalControl.classList.toggle('visible', Boolean(currentImageUrl));
      showImagePreview(currentImageUrl, currentImageUrl ? 'Foto saat ini' : '');
      return;
    }

    temporaryImageUrl = URL.createObjectURL(file);
    imageRemovalControl.classList.remove('visible');
    showImagePreview(temporaryImageUrl, 'Pratinjau foto baru');
  });

  // Filter Pills
  const filterPills = document.querySelectorAll('.filter-pill');
  const projectItems = document.querySelectorAll('.project-item');
  filterPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      filterPills.forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const filter = pill.dataset.filter;
      projectItems.forEach((item) => {
        const categories = (item.dataset.categories || '').split(',');
        const match = filter === 'all' || categories.includes(filter);
        item.classList.toggle('hidden', !match);
      });
    });
  });

  updateHlButtons();
</script>
@endpush