@extends('layouts.admin')

@section('title', 'Kegiatan | Admin Portfolio')
@section('page_title', 'Kegiatan')

@push('styles')
  @vite('resources/css/admin-activity.css')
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
        <h2>Daftar Kegiatan</h2>
        <small>Kelola dokumentasi presentasi project, pengabdian masyarakat, seminar, atau kegiatan lainnya.</small>
      </div>

      <button type="button" class="btn btn-primary" id="btn-open-create">
        + Tambah Kegiatan
      </button>
    </div>

    @if($activities->isNotEmpty())
      <div class="act-grid">
        @foreach($activities as $index => $act)
          @php
            $activityImagePaths = $act->allImagePaths();
            $activityImageUrls = array_map(fn ($path) => asset('storage/' . $path), $activityImagePaths);
          @endphp
          <article class="act-item">
            <div>
              @if($activityImageUrls)
                <div class="act-gallery">
                  @foreach($activityImageUrls as $imageIndex => $imageUrl)
                    <img class="act-thumb" src="{{ $imageUrl }}" alt="{{ $act->title }} - Foto {{ $imageIndex + 1 }}" loading="lazy" />
                  @endforeach
                </div>
              @endif

              <div class="act-top-row">
                <span class="badge-num">#{{ $index + 1 }}</span>
                <div class="act-meta-group">
                  @if($act->year_or_date)
                    <span class="badge-tag">{{ $act->year_or_date }}</span>
                  @endif
                  <span class="badge-order">· Urutan: {{ $act->sort_order }}</span>
                </div>
              </div>

              <div class="act-title">{{ $act->title }}</div>
              @if($act->organization)
                <div class="act-org">{{ $act->organization }}</div>
              @endif
              <p class="act-desc">{{ $act->description }}</p>
            </div>

            <div class="act-actions">
              <button type="button"
                      class="btn btn-outline btn-edit-act"
                      data-title="{{ $act->title }}"
                      data-organization="{{ $act->organization }}"
                      data-year-or-date="{{ $act->year_or_date }}"
                      data-description="{{ $act->description }}"
                      data-image-urls="{{ json_encode($activityImageUrls) }}"
                      data-sort-order="{{ $act->sort_order }}"
                      data-update-url="{{ route('admin.activities.update', ['activity' => $act->id]) }}">
                ✎ Edit
              </button>

              <form class="form-delete"
                    data-confirm-message="Yakin ingin menghapus kegiatan '{{ $act->title }}'?"
                    action="{{ route('admin.activities.destroy', ['activity' => $act->id]) }}"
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
        <p>Belum ada data kegiatan yang tersimpan.</p>
        <button type="button" class="btn btn-primary" id="btn-open-create-empty">+ Tambah Kegiatan Pertama</button>
      </div>
    @endif
  </div>
</div>

<!-- Modal Create / Update Kegiatan -->
<div class="modal-backdrop {{ $errors->any() ? 'open' : '' }}" id="activity-modal" role="dialog" aria-modal="true" aria-labelledby="activity-modal-title">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="activity-modal-title">Tambah Kegiatan</h3>
      <button type="button" class="modal-close" id="btn-close-act-modal" aria-label="Tutup modal">×</button>
    </div>

    <form id="activity-form" action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="_method" id="act-form-method" value="POST" />

      <div class="field">
        <label for="act-title">Nama / Judul Kegiatan</label>
        <input type="text" id="act-title" name="title" value="{{ old('title') }}"
               placeholder="Contoh: Presentasi Project Website SIPANDA ke Balai Konservasi Sumberdaya Alam Jawa Tengah" required />
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="act-org">Instansi / Lokasi Kegiatan (Opsional)</label>
          <input type="text" id="act-org" name="organization" value="{{ old('organization') }}"
                 placeholder="Contoh: BKSDA Jawa Tengah / SMK Walijaya Kedungbanteng Tegal" />
        </div>

        <div class="field">
          <label for="act-date">Tahun / Tanggal (Opsional)</label>
          <input type="text" id="act-date" name="year_or_date" value="{{ old('year_or_date') }}"
                 placeholder="Contoh: 2025 / Mei 2026" />
        </div>

        <div class="field">
          <label for="act-sort">Urutan Tampil</label>
          <input type="number" id="act-sort" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>

        <div class="field">
          <label for="act-images">Foto Dokumentasi (Opsional, bisa lebih dari satu)</label>
          <input type="file" id="act-images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple />
          <small>Pilih beberapa foto sekaligus. Maksimal 3 MB per foto. Saat edit, foto baru menggantikan foto tersimpan.</small>
          <div class="act-image-previews" id="act-image-previews" aria-live="polite"></div>
        </div>
      </div>

      <div class="field">
        <label for="act-desc">Deskripsi Singkat Kegiatan</label>
        <textarea id="act-desc" name="description"
                  placeholder="Tuliskan ringkasan agenda, hasil presentasi, atau konteks pengabdian kepada masyarakat..." required>{{ old('description') }}</textarea>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="btn-cancel-act-modal">Batal</button>
        <button type="submit" class="btn btn-primary" id="act-submit-btn">Simpan Kegiatan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const actModal = document.getElementById('activity-modal');
  const actForm = document.getElementById('activity-form');
  const actMethodInput = document.getElementById('act-form-method');
  const actModalTitle = document.getElementById('activity-modal-title');
  const actSubmitBtn = document.getElementById('act-submit-btn');

  const titleInput = document.getElementById('act-title');
  const orgInput = document.getElementById('act-org');
  const dateInput = document.getElementById('act-date');
  const sortInput = document.getElementById('act-sort');
  const descInput = document.getElementById('act-desc');
  const imageInput = document.getElementById('act-images');
  const imagePreviews = document.getElementById('act-image-previews');
  let temporaryImageUrls = [];
  let currentImageUrls = [];

  const storeUrl = actForm.action;

  function clearImagePreviews() {
    temporaryImageUrls.forEach((url) => URL.revokeObjectURL(url));
    temporaryImageUrls = [];
    imagePreviews.replaceChildren();
  }

  function renderImagePreviews(images, temporary = false) {
    clearImagePreviews();
    images.forEach(({ url, name }, index) => {
      const item = document.createElement('div');
      item.className = 'act-image-preview-item';

      const image = document.createElement('img');
      image.src = url;
      image.alt = `Pratinjau foto ${index + 1}`;

      const caption = document.createElement('span');
      caption.textContent = name;

      item.append(image, caption);
      imagePreviews.appendChild(item);
      if (temporary) temporaryImageUrls.push(url);
    });
  }

  function openCreateModal() {
    actForm.action = storeUrl;
    actMethodInput.value = 'POST';
    actModalTitle.textContent = 'Tambah Kegiatan';
    actSubmitBtn.textContent = 'Simpan Kegiatan';

    titleInput.value = '';
    orgInput.value = '';
    dateInput.value = '';
    sortInput.value = '0';
    descInput.value = '';
    imageInput.value = '';
    currentImageUrls = [];
    clearImagePreviews();

    actModal.classList.add('open');
    titleInput.focus();
  }

  function openEditModal(btn) {
    actForm.action = btn.dataset.updateUrl;
    actMethodInput.value = 'PUT';
    actModalTitle.textContent = 'Edit Kegiatan';
    actSubmitBtn.textContent = 'Update Kegiatan';

    titleInput.value = btn.dataset.title || '';
    orgInput.value = btn.dataset.organization || '';
    dateInput.value = btn.dataset.yearOrDate || '';
    sortInput.value = btn.dataset.sortOrder || '0';
    descInput.value = btn.dataset.description || '';
    imageInput.value = '';
    currentImageUrls = JSON.parse(btn.dataset.imageUrls || '[]');
    renderImagePreviews(currentImageUrls.map((url, index) => ({
      url,
      name: `Foto tersimpan ${index + 1}`,
    })));

    actModal.classList.add('open');
    titleInput.focus();
  }

  document.getElementById('btn-open-create')?.addEventListener('click', openCreateModal);
  document.getElementById('btn-open-create-empty')?.addEventListener('click', openCreateModal);

  document.querySelectorAll('.btn-edit-act').forEach((btn) => {
    btn.addEventListener('click', () => openEditModal(btn));
  });

  function closeActModal() {
    actModal.classList.remove('open');
    clearImagePreviews();
  }

  document.getElementById('btn-close-act-modal')?.addEventListener('click', closeActModal);
  document.getElementById('btn-cancel-act-modal')?.addEventListener('click', closeActModal);

  actModal?.addEventListener('click', (e) => {
    if (e.target === actModal) closeActModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeActModal();
  });

  imageInput?.addEventListener('change', () => {
    const files = Array.from(imageInput.files || []);
    if (files.length === 0) {
      renderImagePreviews(currentImageUrls.map((url, index) => ({
        url,
        name: `Foto tersimpan ${index + 1}`,
      })));
      return;
    }

    renderImagePreviews(files.map((file) => ({
      url: URL.createObjectURL(file),
      name: file.name,
    })), true);
  });

  document.querySelectorAll('.form-delete').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.dataset.confirmMessage || 'Yakin ingin menghapus kegiatan ini?';
      if (!confirm(msg)) e.preventDefault();
    });
  });
</script>
@endpush