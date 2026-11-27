@extends('layouts.admin')

@section('title', 'Profil | Admin Portfolio')
@section('page_title', 'Profil')

@push('styles')
  @vite('resources/css/admin-profile.css')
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
        <h2>Ringkasan Profil</h2>
        <small>Kelola identitas, IPK, pendidikan, kontak, bahasa, narasi ringkasan, dan foto profil.</small>
      </div>

      @if($profile && $profile->id)
        <div class="profile-header-actions">
          <button type="button" class="btn btn-primary profile-action-btn" id="btn-open-edit">
            &#9998; Edit Profil
          </button>
          <form class="form-delete"
                data-confirm-message="Yakin ingin menghapus data profil?"
                action="{{ route('admin.profile.destroy', ['profile' => $profile->id]) }}"
                method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger profile-action-btn">Hapus Profil</button>
          </form>
        </div>
      @else
        <button type="button" class="btn btn-primary" id="btn-open-create">
          + Buat Profil
        </button>
      @endif
    </div>

    @if($profile)
      @php
        $parsedLanguages = preg_split('/\s*·\s*|\r\n|\r|\n/u', trim((string) $profile->languages_text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
      @endphp

      <div class="profile-summary-grid">
        <div class="profile-sidebar-col">
          <div class="avatar-box">
            @if($profile->photo_path)
              <img src="{{ asset('storage/' . $profile->photo_path) }}" alt="{{ $profile->full_name }}" />
            @else
              <span class="avatar-fallback">NA</span>
            @endif
          </div>

          <div class="gpa-highlight">
            <span>IPK / GPA</span>
            <strong>{{ $profile->gpa }}</strong>
          </div>

          <div class="social-links-row">
            <a href="{{ $profile->github_url ?: '#' }}" target="_blank" rel="noopener noreferrer"
               class="social-pill {{ $profile->github_url ? '' : 'disabled' }}">
              GitHub
            </a>
            <a href="{{ $profile->linkedin_url ?: '#' }}" target="_blank" rel="noopener noreferrer"
               class="social-pill {{ $profile->linkedin_url ? '' : 'disabled' }}">
              LinkedIn
            </a>
          </div>
        </div>

        <div>
          <div class="info-grid">
            <div class="info-item">
              <div class="info-label">Nama Lengkap</div>
              <div class="info-val">{{ $profile->full_name }}</div>
            </div>
            <div class="info-item">
              <div class="info-label">Nama Singkat (Hero Card)</div>
              <div class="info-val">{{ $profile->short_name }}</div>
            </div>
            <div class="info-item">
              <div class="info-label">Headline Role</div>
              <div class="info-val">{{ $profile->headline_role }}</div>
            </div>
            <div class="info-item">
              <div class="info-label">Pendidikan</div>
              <div class="info-val">
                {{ $profile->education_degree }} — {{ $profile->education_school }}
                @if($profile->education_years) ({{ $profile->education_years }}) @endif
              </div>
            </div>
            <div class="info-item">
              <div class="info-label">Lokasi &amp; Telepon</div>
              <div class="info-val">{{ $profile->location }} · {{ $profile->phone }}</div>
            </div>
            <div class="info-item">
              <div class="info-label">Email</div>
              <div class="info-val">{{ $profile->email }}</div>
            </div>
            <div class="info-item">
              <div class="info-label">Kemampuan Bahasa</div>
              <div class="lang-badges">
                @foreach($parsedLanguages as $lang)
                  <span class="lang-badge">{{ trim($lang) }}</span>
                @endforeach
              </div>
            </div>
          </div>

          <div class="narrative-stack">
            <div class="text-block">
              <strong>Ringkasan Profil (Hero)</strong>
              {{ $profile->summary }}
            </div>

            <div class="text-block">
              <strong>About Paragraf 1</strong>
              {{ $profile->about_paragraph_1 }}
            </div>

          </div>
        </div>
      </div>
    @else
      <div class="empty-state">
        <p>Belum ada data profil &amp; IPK yang tersimpan.</p>
        <button type="button" class="btn btn-primary" id="btn-open-create-empty">+ Tambah Profil &amp; IPK</button>
      </div>
    @endif
  </div>
</div>

<!-- Modal Create / Update Profil -->
<div class="modal-backdrop {{ $errors->any() ? 'open' : '' }}" id="profile-modal" role="dialog" aria-modal="true" aria-labelledby="profile-modal-title">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="profile-modal-title">{{ $profile ? 'Edit Profil & IPK' : 'Tambah Profil & IPK' }}</h3>
      <button type="button" class="modal-close" id="btn-close-modal" aria-label="Tutup modal">&times;</button>
    </div>

    <form id="profile-form"
          action="{{ ($profile && $profile->id) ? route('admin.profile.update', ['profile' => $profile->id]) : route('admin.profile.store') }}"
          method="POST"
          enctype="multipart/form-data">
      @csrf
      @if($profile && $profile->id)
        @method('PUT')
      @endif

      @php
        $languageInputs = old('languages');
        if (!is_array($languageInputs)) {
            $languageText = (string) old('languages_text', $profile->languages_text ?? 'Indonesian (Active) · English (EPT Score 620)');
            $languageInputs = preg_split('/\s*·\s*|\r\n|\r|\n/u', trim($languageText), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        }
        $languageInputs = array_values(array_filter(array_map('trim', $languageInputs), fn ($language) => $language !== ''));
        if (!$languageInputs) {
            $languageInputs = [''];
        }
      @endphp

      <div class="form-section-title">Identitas &amp; Akademik</div>
      <div class="grid-2">
        <div class="field">
          <label>Nama Lengkap</label>
          <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name ?? '') }}" required />
        </div>
        <div class="field">
          <label>Nama Singkat (Hero Card)</label>
          <input type="text" name="short_name" value="{{ old('short_name', $profile->short_name ?? '') }}" required />
        </div>
        <div class="field">
          <label>Headline Role</label>
          <input type="text" name="headline_role" value="{{ old('headline_role', $profile->headline_role ?? '') }}" required />
        </div>
        <div class="field">
          <label>IPK / GPA</label>
          <input type="text" name="gpa" value="{{ old('gpa', $profile->gpa ?? '') }}" required />
        </div>
        <div class="field">
          <label>Gelar / Jenjang Pendidikan</label>
          <input type="text" name="education_degree" value="{{ old('education_degree', $profile->education_degree ?? '') }}" required />
        </div>
        <div class="field">
          <label>Kampus</label>
          <input type="text" name="education_school" value="{{ old('education_school', $profile->education_school ?? '') }}" required />
        </div>
        <div class="field">
          <label>Tahun Pendidikan</label>
          <input type="text" name="education_years" value="{{ old('education_years', $profile->education_years ?? '') }}" placeholder="Contoh: 2022–2026" />
        </div>
        <div class="field">
          <label>Lokasi</label>
          <input type="text" name="location" value="{{ old('location', $profile->location ?? '') }}" required />
        </div>
      </div>

      <div class="form-section-title">Kontak, Tautan &amp; Bahasa</div>
      <div class="grid-2">
        <div class="field">
          <label>No. HP / WhatsApp</label>
          <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? '') }}" required />
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}" required />
        </div>
        <div class="field">
          <label>GitHub URL</label>
          <input type="url" name="github_url" value="{{ old('github_url', $profile->github_url ?? '') }}" placeholder="https://github.com/..." />
        </div>
        <div class="field">
          <label>LinkedIn URL</label>
          <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}" placeholder="https://linkedin.com/in/..." />
        </div>
      </div>

      <div class="field">
        <label>Kemampuan Bahasa</label>
        <div class="language-fields" id="language-fields">
          @foreach($languageInputs as $language)
            <div class="language-entry">
              <input type="text" name="languages[]" value="{{ $language }}" aria-label="Bahasa" placeholder="Contoh: English (EPT Score 620)" required />
              <button type="button" class="btn btn-danger remove-language" @if(count($languageInputs) === 1) disabled @endif>Hapus</button>
            </div>
          @endforeach
        </div>
        <template id="language-entry-template">
          <div class="language-entry">
            <input type="text" name="languages[]" aria-label="Bahasa" placeholder="Contoh: English (EPT Score 620)" required />
            <button type="button" class="btn btn-danger remove-language">Hapus</button>
          </div>
        </template>
        <div>
          <button type="button" class="btn btn-outline" id="add-language">+ Tambah Bahasa</button>
        </div>
      </div>

      <div class="form-section-title">Ringkasan &amp; Foto Profil</div>
      <div class="field">
        <label>Ringkasan Profil (Hero)</label>
        <textarea name="summary" required>{{ old('summary', $profile->summary ?? '') }}</textarea>
      </div>

      <div class="grid-2">
        <div class="field">
          <label>About Paragraf 1</label>
          <textarea name="about_paragraph_1" required>{{ old('about_paragraph_1', $profile->about_paragraph_1 ?? '') }}</textarea>
        </div>
      </div>

      <div class="field">
        <label for="profile-photo-input">Foto Profil (Opsional)</label>
        <div class="photo-upload-row">
          <div class="photo-preview">
            <img
              id="profile-photo-preview"
              alt="Pratinjau foto profil"
              @if($profile && $profile->photo_path)
                src="{{ asset('storage/' . $profile->photo_path) }}"
              @else
                hidden
              @endif
            />
            <span class="photo-preview-empty" id="photo-preview-empty" @if($profile && $profile->photo_path) hidden @endif>
              Belum ada foto
            </span>
          </div>
          <div class="photo-upload-controls">
            <input type="file" id="profile-photo-input" name="photo" accept="image/*" />
            <small>Format JPG, PNG, atau WEBP · Maksimal 3 MB · Disarankan rasio potret (4:5).</small>
          </div>
        </div>
      </div>

      <div class="field">
        <label for="profile-cv-input">CV (PDF, maksimal 10 MB)</label>
        @if($profile && $profile->cv_path)
          <p style="margin-bottom: 8px;">
            CV aktif:
            <a href="{{ asset('storage/' . $profile->cv_path) }}" target="_blank" rel="noopener noreferrer">Lihat CV</a>
          </p>
        @endif
        <input type="file" id="profile-cv-input" name="cv" accept="application/pdf,.pdf" />
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="btn-cancel-modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Data</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const profileModal = document.getElementById('profile-modal');
  const openTriggers = [
    document.getElementById('btn-open-edit'),
    document.getElementById('btn-open-create'),
    document.getElementById('btn-open-create-empty'),
  ].filter(Boolean);

  const closeTriggers = [
    document.getElementById('btn-close-modal'),
    document.getElementById('btn-cancel-modal'),
  ].filter(Boolean);

  openTriggers.forEach(btn => {
    btn.addEventListener('click', () => profileModal.classList.add('open'));
  });

  closeTriggers.forEach(btn => {
    btn.addEventListener('click', () => profileModal.classList.remove('open'));
  });

  profileModal?.addEventListener('click', (e) => {
    if (e.target === profileModal) profileModal.classList.remove('open');
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') profileModal?.classList.remove('open');
  });

  const photoInput = document.getElementById('profile-photo-input');
  const photoPreview = document.getElementById('profile-photo-preview');
  const photoPreviewEmpty = document.getElementById('photo-preview-empty');
  let photoPreviewUrl = null;

  photoInput.addEventListener('change', () => {
    const file = photoInput.files?.[0];
    if (!file) return;

    if (photoPreviewUrl) URL.revokeObjectURL(photoPreviewUrl);
    photoPreviewUrl = URL.createObjectURL(file);
    photoPreview.src = photoPreviewUrl;
    photoPreview.hidden = false;
    photoPreviewEmpty.hidden = true;
  });

  const languageFields = document.getElementById('language-fields');
  const languageTemplate = document.getElementById('language-entry-template');
  const addLanguageButton = document.getElementById('add-language');

  function updateLanguageRemoveButtons() {
    const entries = languageFields.querySelectorAll('.language-entry');
    entries.forEach((entry) => {
      entry.querySelector('.remove-language').disabled = entries.length === 1;
    });
  }

  addLanguageButton.addEventListener('click', () => {
    languageFields.appendChild(languageTemplate.content.cloneNode(true));
    updateLanguageRemoveButtons();
  });

  languageFields.addEventListener('click', (event) => {
    const removeButton = event.target.closest('.remove-language');
    if (!removeButton || languageFields.querySelectorAll('.language-entry').length === 1) return;

    removeButton.closest('.language-entry').remove();
    updateLanguageRemoveButtons();
  });
</script>
@endpush