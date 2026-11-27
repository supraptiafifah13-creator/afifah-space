@extends('layouts.admin')

@section('title', 'Admin Panel | Portfolio Afifah')
@section('page_title', 'Kelola Konten Portfolio')

@push('styles')
<style>
  .stack-gap { display: grid; gap: 24px; }
  .alert {
    background: var(--light);
    border: 1px solid var(--primary);
    color: var(--dark);
    padding: 12px 18px;
    border-radius: 12px;
    font-weight: 600;
  }
  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 24px;
    scroll-margin-top: 86px;
  }
  .card h2 {
    font-size: 18.5px;
    margin-bottom: 16px;
    color: var(--dark);
  }
  .grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }
  .field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 14px;
  }
  label {
    font-size: 13px;
    font-weight: 700;
    color: var(--dark);
  }
  input, textarea, select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid var(--border);
    font-family: inherit;
    font-size: 14px;
    background: #fff;
    color: var(--dark);
  }
  .category-options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  .category-options label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .category-options input[type="checkbox"] {
    width: auto;
  }
  textarea {
    min-height: 88px;
    resize: vertical;
  }
  .list-box {
    margin-top: 18px;
    display: grid;
    gap: 10px;
  }
  .list-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--bg);
    border: 1px solid var(--border);
    font-size: 13.5px;
  }
  .analytics-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
  }
  .analytics-stat {
    padding: 18px;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: var(--bg);
  }
  .analytics-stat strong {
    display: block;
    color: var(--primary);
    font-size: 25px;
    line-height: 1.2;
  }
  .analytics-stat span {
    display: block;
    margin-top: 5px;
    color: var(--text);
    font-size: 12.5px;
    font-weight: 600;
  }
  .analytics-breakdown {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
  }
  .analytics-breakdown h3,
  .analytics-recent h3 {
    margin-bottom: 10px;
    color: var(--dark);
    font-size: 15px;
  }
  .analytics-table-wrap {
    overflow-x: auto;
  }
  .analytics-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }
  .analytics-table th,
  .analytics-table td {
    padding: 9px 10px;
    border-bottom: 1px solid var(--border);
    text-align: left;
    vertical-align: top;
  }
  .analytics-table th {
    color: var(--text);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  .analytics-empty {
    color: var(--text);
    font-size: 13px;
  }
  @media (max-width: 768px) {
    .grid-2 { grid-template-columns: 1fr; }
    .analytics-stats { grid-template-columns: 1fr; }
    .analytics-breakdown { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')
<div class="stack-gap">
  @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
  @endif

  <section class="card" aria-labelledby="analytics-title">
    <h2 id="analytics-title">Analytics Kunjungan Halaman</h2>
    <div class="analytics-stats">
      <div class="analytics-stat">
        <strong>{{ number_format($totalVisits) }}</strong>
        <span>Total kunjungan</span>
      </div>
      <div class="analytics-stat">
        <strong>{{ number_format($uniqueVisitorsToday) }}</strong>
        <span>Pengunjung unik hari ini</span>
      </div>
      <div class="analytics-stat">
        <strong>{{ number_format($visitsLastSevenDays) }}</strong>
        <span>Kunjungan 7 hari terakhir</span>
      </div>
    </div>

    <div class="analytics-breakdown">
      <div>
        <h3>Halaman Terpopuler</h3>
        <div class="analytics-table-wrap">
          <table class="analytics-table">
            <thead><tr><th>Path</th><th>Kunjungan</th></tr></thead>
            <tbody>
              @forelse($topPages as $page)
                <tr><td>{{ $page->path }}</td><td>{{ number_format($page->visits) }}</td></tr>
              @empty
                <tr><td colspan="2" class="analytics-empty">Belum ada data kunjungan.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      <div>
        <h3>Sumber Rujukan Teratas</h3>
        <div class="analytics-table-wrap">
          <table class="analytics-table">
            <thead><tr><th>Host</th><th>Kunjungan</th></tr></thead>
            <tbody>
              @forelse($topReferrers as $referrer)
                <tr><td>{{ $referrer->referer_host }}</td><td>{{ number_format($referrer->visits) }}</td></tr>
              @empty
                <tr><td colspan="2" class="analytics-empty">Belum ada sumber rujukan.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="analytics-recent">
      <h3>Kunjungan Terbaru</h3>
      <div class="analytics-table-wrap">
        <table class="analytics-table">
          <thead>
            <tr><th>Waktu</th><th>Path</th><th>Perangkat</th><th>Browser / Platform</th><th>Referrer</th></tr>
          </thead>
          <tbody>
            @forelse($recentVisits as $visit)
              <tr>
                <td>{{ $visit->visited_at->format('d M Y H:i') }}</td>
                <td>{{ $visit->path }}</td>
                <td>{{ ucfirst($visit->device_type) }}</td>
                <td>{{ implode(' / ', array_filter([$visit->browser, $visit->platform])) ?: 'Unknown' }}</td>
                <td>{{ $visit->referer_host ?? 'Direct' }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="analytics-empty">Belum ada kunjungan tercatat.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 1. Ringkasan Profil & IPK -->
  <form id="sec-profile" class="card" action="{{ route('admin.profile.update', $profile) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <h2>1. Ringkasan Profil & IPK</h2>
    <div class="grid-2">
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required />
      </div>
      <div class="field">
        <label>Nama Singkat (Hero Card)</label>
        <input type="text" name="short_name" value="{{ old('short_name', $profile->short_name) }}" required />
      </div>
      <div class="field">
        <label>Headline Role</label>
        <input type="text" name="headline_role" value="{{ old('headline_role', $profile->headline_role) }}" required />
      </div>
      <div class="field">
        <label>IPK / GPA</label>
        <input type="text" name="gpa" value="{{ old('gpa', $profile->gpa) }}" required />
      </div>
      <div class="field">
        <label>Gelar / Jenjang Pendidikan</label>
        <input type="text" name="education_degree" value="{{ old('education_degree', $profile->education_degree) }}" required />
      </div>
      <div class="field">
        <label>Kampus</label>
        <input type="text" name="education_school" value="{{ old('education_school', $profile->education_school) }}" required />
      </div>
      <div class="field">
        <label>Tahun Pendidikan</label>
        <input type="text" name="education_years" value="{{ old('education_years', $profile->education_years) }}" />
      </div>
      <div class="field">
        <label>Lokasi</label>
        <input type="text" name="location" value="{{ old('location', $profile->location) }}" required />
      </div>
      <div class="field">
        <label>No. HP / WhatsApp</label>
        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" required />
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $profile->email) }}" required />
      </div>
      <div class="field">
        <label>Kemampuan Bahasa</label>
        <input type="text" name="languages_text" value="{{ old('languages_text', $profile->languages_text) }}" required />
      </div>
      <div class="field">
        <label>GitHub URL</label>
        <input type="url" name="github_url" value="{{ old('github_url', $profile->github_url) }}" />
      </div>
      <div class="field">
        <label>LinkedIn URL</label>
        <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" />
      </div>
    </div>
    <div class="field">
      <label>Ringkasan Profil (Hero)</label>
      <textarea name="summary" required>{{ old('summary', $profile->summary) }}</textarea>
    </div>
    <div class="grid-2">
      <div class="field">
        <label>About Paragraf 1</label>
        <textarea name="about_paragraph_1" required>{{ old('about_paragraph_1', $profile->about_paragraph_1) }}</textarea>
      </div>
    </div>
    <div class="field">
      <label>Foto Profil (Opsional)</label>
      <input type="file" name="photo" accept="image/*" />
      @if($profile->photo_path)
        <small style="color: var(--text);">Foto aktif: {{ $profile->photo_path }}</small>
      @endif
    </div>
    <button type="submit" class="btn btn-primary">Simpan Profil & IPK</button>
  </form>

  <!-- 2. Experience -->
  <div id="sec-experience" class="card">
    <h2>2. Experience</h2>
    <form action="{{ route('admin.experiences.store') }}" method="POST">
      @csrf
      <div class="grid-2">
        <div class="field">
          <label>Role / Posisi</label>
          <input type="text" name="role" placeholder="Fullstack Developer, Research Project" required />
        </div>
        <div class="field">
          <label>Instansi / Perusahaan</label>
          <input type="text" name="organization" placeholder="Universitas Harkat Negeri" required />
        </div>
        <div class="field">
          <label>Periode</label>
          <input type="text" name="period" placeholder="Mar 2026 – Oct 2026" required />
        </div>
        <div class="field">
          <label>Urutan (Opsional)</label>
          <input type="number" name="sort_order" value="0" />
        </div>
      </div>
      <div class="field">
        <label>Tanggung Jawab (1 baris = 1 poin)</label>
        <textarea name="responsibilities" placeholder="Mengembangkan WebGIS...
Mengelola MongoDB..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">+ Tambah Experience</button>
    </form>

    <div class="list-box">
      @foreach($experiences as $exp)
        <div class="list-item">
          <div><strong>{{ $exp->role }}</strong> — {{ $exp->organization }} ({{ $exp->period }})</div>
          <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      @endforeach
    </div>
  </div>

  <!-- 3. Project Experience -->
  <div id="sec-projects" class="card">
    <h2>3. Project Experience</h2>
    <form action="{{ route('admin.projects.store') }}" method="POST">
      @csrf
      <div class="grid-2">
        <div class="field">
          <label>Nama Project</label>
          <input type="text" name="title" placeholder="WebGIS Kesehatan Kab. Tegal" required />
        </div>
        <div class="field">
          <label>Subtitle</label>
          <input type="text" name="subtitle" placeholder="Dinas Kesehatan Kab. Tegal" />
        </div>
        <div class="field">
          <label>Role di Project</label>
          <input type="text" name="role" placeholder="Full Stack Developer & ML Developer" required />
        </div>
        <div class="field">
          <label>Kategori Filter (pilih satu atau lebih)</label>
          <div class="category-options">
            @foreach(\App\Models\Project::CATEGORY_LABELS as $category => $label)
              <label>
                <input type="checkbox" name="categories[]" value="{{ $category }}" @if($category === 'web') checked @endif />
                {{ $label }}
              </label>
            @endforeach
          </div>
        </div>
        <div class="field">
          <label>Label Badge (Opsional)</label>
          <input type="text" name="badge_label" placeholder="2026 / Computer Vision / NLP" />
        </div>
        <div class="field">
          <label>Technologies (pisahkan dengan koma)</label>
          <input type="text" name="tech_stack" placeholder="Python, Flask, MongoDB, Scikit-learn" required />
        </div>
      </div>
      <div class="field">
        <label>Ringkasan Singkat Project</label>
        <textarea name="summary" required></textarea>
      </div>
      <div class="field">
        <label>Poin Detail / Highlights (1 baris = 1 poin)</label>
        <textarea name="highlights" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">+ Tambah Project</button>
    </form>

    <div class="list-box">
      @foreach($projects as $proj)
        <div class="list-item">
          <div>
            <strong>{{ $proj->title }}</strong> (
            @foreach($proj->categories ?? [] as $category)
              {{ \App\Models\Project::CATEGORY_LABELS[$category] ?? $category }}@if(!$loop->last), @endif
            @endforeach
            ) — {{ $proj->role }}
          </div>
          <form action="{{ route('admin.projects.destroy', $proj) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      @endforeach
    </div>
  </div>

  <!-- 4. Competencies -->
  <div id="sec-competencies" class="card">
    <h2>4. Competencies</h2>
    <form action="{{ route('admin.competencies.store') }}" method="POST">
      @csrf
      <div class="grid-2">
        <div class="field">
          <label>Judul Kategori</label>
          <input type="text" name="category_title" placeholder="Web Development" required />
        </div>
        <div class="field">
          <label>Jenis Kompetensi</label>
          <select name="type">
            <option value="technical">Technical Competency</option>
            <option value="soft">Non-Technical Competency</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label>Daftar Skill (pisahkan dengan koma)</label>
        <input type="text" name="skills" placeholder="HTML, CSS, JavaScript, PHP, Laravel, Bootstrap" required />
      </div>
      <button type="submit" class="btn btn-primary">+ Tambah Competency</button>
    </form>

    <div class="list-box">
      @foreach($competencies as $comp)
        <div class="list-item">
          <div><strong>{{ $comp->category_title }}</strong> [{{ $comp->type }}]: {{ $comp->skills }}</div>
          <form action="{{ route('admin.competencies.destroy', $comp) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      @endforeach
    </div>
  </div>

  <!-- 5. Achievements & Certifications -->
  <div id="sec-achievements" class="card">
    <h2>5. Achievements & Certifications</h2>
    <form action="{{ route('admin.achievements.store') }}" method="POST">
      @csrf
      <div class="grid-2">
        <div class="field">
          <label>Judul Prestasi / Sertifikasi</label>
          <input type="text" name="title" placeholder="Data Science – BNSP" required />
        </div>
        <div class="field">
          <label>Jenis</label>
          <select name="type">
            <option value="achievement">Achievement (Prestasi)</option>
            <option value="certification">Certification (Sertifikasi & Pelatihan)</option>
          </select>
        </div>
        <div class="field">
          <label>Tahun / Badge (Opsional)</label>
          <input type="text" name="year_or_tag" placeholder="2025 / Score 620" />
        </div>
      </div>
      <div class="field">
        <label>Deskripsi</label>
        <textarea name="description" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">+ Tambah Item</button>
    </form>

    <div class="list-box">
      @foreach($achievements as $ach)
        <div class="list-item">
          <div><strong>{{ $ach->title }}</strong> [{{ $ach->type }}] {{ $ach->year_or_tag ? "({$ach->year_or_tag})" : '' }}</div>
          <form action="{{ route('admin.achievements.destroy', $ach) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection