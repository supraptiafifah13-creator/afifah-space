@extends('layouts.admin')

@section('title', 'Achievements & Certifications | Admin Portfolio')
@section('page_title', 'Achievements & Certifications')

@push('styles')
  @vite('resources/css/admin-achievement.css')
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
        <h2>Daftar Achievements & Certifications</h2>
        <small>Kelola prestasi, sertifikasi, dan pelatihan beserta tahun atau skor.</small>
      </div>

      <button type="button" class="btn btn-primary" id="btn-open-create">
        + Tambah Item
      </button>
    </div>

    @if($achievements->isNotEmpty())
      <div class="filter-pills" role="tablist" aria-label="Filter prestasi dan sertifikasi">
        <button type="button" class="filter-pill active" data-filter="all">Semua ({{ $achievements->count() }})</button>
        <button type="button" class="filter-pill" data-filter="achievement">Achievements ({{ $achievements->where('type', 'achievement')->count() }})</button>
        <button type="button" class="filter-pill" data-filter="certification">Certifications ({{ $achievements->where('type', 'certification')->count() }})</button>
        <button type="button" class="filter-pill" data-filter="training">Training ({{ $achievements->where('type', 'training')->count() }})</button>
      </div>

      <div class="ach-grid" id="ach-grid">
        @foreach($achievements as $ach)
          @php
            $typeLabels = [
              'achievement' => 'Achievement',
              'certification' => 'Certification',
              'training' => 'Training',
            ];
            $isNonAchievement = $ach->type !== 'achievement';
          @endphp

          <article class="ach-item" data-type="{{ $ach->type }}">
            <div>
              @if($ach->image_path)
                <img class="achievement-cover" src="{{ asset('storage/' . $ach->image_path) }}" alt="Foto {{ $ach->title }}" loading="lazy" />
              @endif
              <div class="ach-top-row">
                <span class="badge-type {{ $isNonAchievement ? 'cert' : '' }}">
                  {{ $typeLabels[$ach->type] ?? $ach->type }}
                </span>

                <div class="ach-meta-group">
                  @if($ach->year_or_tag)
                    <span class="badge-tag">{{ $ach->year_or_tag }}</span>
                  @endif
                  <span class="badge-order">· Urutan: {{ $ach->sort_order }}</span>
                </div>
              </div>

              <div class="ach-title">{{ $ach->title }}</div>
              <p class="ach-desc">{{ $ach->description }}</p>
            </div>

            <div class="ach-actions">
              <button type="button"
                      class="btn btn-outline btn-edit-ach"
                      data-type="{{ $ach->type }}"
                      data-title="{{ $ach->title }}"
                      data-year-or-tag="{{ $ach->year_or_tag }}"
                      data-description="{{ $ach->description }}"
                      data-image-url="{{ $ach->image_path ? asset('storage/' . $ach->image_path) : '' }}"
                      data-sort-order="{{ $ach->sort_order }}"
                      data-update-url="{{ route('admin.achievements.update', ['achievement' => $ach->id]) }}">
                ✎ Edit
              </button>

              <form class="form-delete"
                    data-confirm-message="Yakin ingin menghapus item '{{ $ach->title }}'?"
                    action="{{ route('admin.achievements.destroy', ['achievement' => $ach->id]) }}"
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
        <p>Belum ada data Achievements & Certifications yang tersimpan.</p>
        <button type="button" class="btn btn-primary" id="btn-open-create-empty">+ Tambah Item Pertama</button>
      </div>
    @endif
  </div>
</div>

<!-- Modal Create / Update Achievement & Certification -->
<div class="modal-backdrop {{ $errors->any() ? 'open' : '' }}" id="achievement-modal" role="dialog" aria-modal="true" aria-labelledby="achievement-modal-title">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="achievement-modal-title">Tambah Achievement / Certification</h3>
      <button type="button" class="modal-close" id="btn-close-ach-modal" aria-label="Tutup modal">×</button>
    </div>

    <form id="achievement-form" action="{{ route('admin.achievements.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="_method" id="ach-form-method" value="POST" />

      <div class="grid-2">
        <div class="field">
          <label for="ach-type">Jenis</label>
          <select id="ach-type" name="type" required>
            <option value="achievement" {{ old('type') === 'achievement' ? 'selected' : '' }}>Achievement (Prestasi)</option>
            <option value="certification" {{ old('type') === 'certification' ? 'selected' : '' }}>Certification (Sertifikasi)</option>
            <option value="training" {{ old('type') === 'training' ? 'selected' : '' }}>Training (Pelatihan)</option>
          </select>
        </div>

        <div class="field">
          <label for="ach-tag">Tahun / Badge / Skor (Opsional)</label>
          <input type="text" id="ach-tag" name="year_or_tag" value="{{ old('year_or_tag') }}" placeholder="Contoh: 2025 / Score 620 / Event" />
        </div>

        <div class="field" style="grid-column: 1 / -1;">
          <label for="ach-title">Judul Prestasi / Sertifikasi</label>
          <input type="text" id="ach-title" name="title" value="{{ old('title') }}" placeholder="Contoh: Data Science – BNSP" required />
        </div>

        <div class="field">
          <label for="ach-sort-order">Urutan Tampil</label>
          <input type="number" id="ach-sort-order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>
      </div>

      <div class="field">
        <label for="ach-image">Foto Achievement / Sertifikat (opsional, maks. 5 MB)</label>
        <input type="file" id="ach-image" name="image" accept="image/jpeg,image/png,image/webp" />
        <small>Unggah foto baru untuk mengganti foto saat ini, atau pilih hapus foto di bawah.</small>
        <div class="achievement-image-preview" id="ach-image-preview">
          <img src="" alt="Pratinjau foto achievement atau sertifikat" id="ach-image-preview-img" />
          <small id="ach-image-preview-label"></small>
        </div>
        <div class="achievement-image-removal" id="ach-image-removal">
          <label for="ach-remove-image">
            <input type="checkbox" id="ach-remove-image" name="remove_image" value="1" />
            Hapus foto saat ini
          </label>
        </div>
      </div>

      <div class="field">
        <label for="ach-description">Deskripsi</label>
        <textarea id="ach-description" name="description" placeholder="Tuliskan detail pencapaian, penyelenggara, atau kompetensi sertifikasi..." required>{{ old('description') }}</textarea>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="btn-cancel-ach-modal">Batal</button>
        <button type="submit" class="btn btn-primary" id="ach-submit-btn">Simpan Item</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const achModal = document.getElementById('achievement-modal');
  const achForm = document.getElementById('achievement-form');
  const achMethodInput = document.getElementById('ach-form-method');
  const achModalTitle = document.getElementById('achievement-modal-title');
  const achSubmitBtn = document.getElementById('ach-submit-btn');

  const typeSelect = document.getElementById('ach-type');
  const tagInput = document.getElementById('ach-tag');
  const titleInput = document.getElementById('ach-title');
  const sortInput = document.getElementById('ach-sort-order');
  const descInput = document.getElementById('ach-description');
  const imageInput = document.getElementById('ach-image');
  const imagePreview = document.getElementById('ach-image-preview');
  const imagePreviewImg = document.getElementById('ach-image-preview-img');
  const imagePreviewLabel = document.getElementById('ach-image-preview-label');
  const imageRemovalControl = document.getElementById('ach-image-removal');
  const removeImageInput = document.getElementById('ach-remove-image');
  let temporaryImageUrl = null;
  let currentImageUrl = '';

  const storeUrl = achForm.action;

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
    achForm.action = storeUrl;
    achMethodInput.value = 'POST';
    achModalTitle.textContent = 'Tambah Achievement / Certification';
    achSubmitBtn.textContent = 'Simpan Item';

    typeSelect.value = 'achievement';
    tagInput.value = '';
    titleInput.value = '';
    sortInput.value = '0';
    descInput.value = '';
    imageInput.value = '';
    currentImageUrl = '';
    removeImageInput.checked = false;
    imageRemovalControl.classList.remove('visible');
    showImagePreview('', '');

    achModal.classList.add('open');
    titleInput.focus();
  }

  function openEditModal(btn) {
    achForm.action = btn.dataset.updateUrl;
    achMethodInput.value = 'PUT';
    achModalTitle.textContent = 'Edit Achievement / Certification';
    achSubmitBtn.textContent = 'Update Item';

    typeSelect.value = btn.dataset.type || 'achievement';
    tagInput.value = btn.dataset.yearOrTag || '';
    titleInput.value = btn.dataset.title || '';
    sortInput.value = btn.dataset.sortOrder || '0';
    descInput.value = btn.dataset.description || '';
    imageInput.value = '';
    currentImageUrl = btn.dataset.imageUrl || '';
    removeImageInput.checked = false;
    imageRemovalControl.classList.toggle('visible', Boolean(currentImageUrl));
    showImagePreview(currentImageUrl, currentImageUrl ? 'Foto saat ini' : '');

    achModal.classList.add('open');
    titleInput.focus();
  }

  document.getElementById('btn-open-create')?.addEventListener('click', openCreateModal);
  document.getElementById('btn-open-create-empty')?.addEventListener('click', openCreateModal);

  document.querySelectorAll('.btn-edit-ach').forEach((btn) => {
    btn.addEventListener('click', () => openEditModal(btn));
  });

  function closeAchModal() {
    achModal.classList.remove('open');
  }

  document.getElementById('btn-close-ach-modal')?.addEventListener('click', closeAchModal);
  document.getElementById('btn-cancel-ach-modal')?.addEventListener('click', closeAchModal);

  achModal?.addEventListener('click', (e) => {
    if (e.target === achModal) closeAchModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAchModal();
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
  const achItems = document.querySelectorAll('.ach-item');
  filterPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      filterPills.forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const filter = pill.dataset.filter;
      achItems.forEach((item) => {
        const match = filter === 'all' || item.dataset.type === filter;
        item.classList.toggle('hidden', !match);
      });
    });
  });

</script>
@endpush