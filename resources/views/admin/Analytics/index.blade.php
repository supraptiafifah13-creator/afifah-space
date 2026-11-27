@extends('layouts.admin')

@section('title', 'Analytics Kunjungan | Admin Portfolio')
@section('page_title', 'Analytics Kunjungan')

@push('styles')
  @vite('resources/css/admin-analytics.css')
@endpush

@section('content')
<div class="stack-gap">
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
</div>
@endsection
