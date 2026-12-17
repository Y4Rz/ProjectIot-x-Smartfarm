@extends('layouts.app')

@section('content')
  {{-- Kartu status utama + parameter sensor/aktuator --}}
  @include('partials.status-cards', ['latest' => $latest ?? null])

  <div class="grid md:grid-cols-5 gap-5">
    <div class="panel p-4 md:col-span-3">
      <div class="flex items-baseline justify-between mb-3">
        <h2 class="label">Riwayat Jarak</h2>
        <span class="text-[10px] text-muted font-mono">HC-SR04 · 50 data terakhir</span>
      </div>
      <canvas id="chart-jarak" height="220"></canvas>
      <p class="text-[11px] text-muted mt-2">Garis putus-putus = ambang BAHAYA 50 cm (histeresis keluar 55 cm). Celah garis = pembacaan gagal, ditahan 1,5 dtk oleh firmware.</p>
    </div>
    {{-- Panel kontrol interaktif --}}
    @include('partials.actuator-control', ['latest' => $latest ?? null])
  </div>

  {{-- Riwayat deteksi + kontrol --}}
  @include('partials.history-table', ['history' => $history ?? [], 'controls' => $controls ?? []])
@endsection

@push('scripts')
  <script src="{{ asset('js/dashboard-polling.js') }}"></script>
  <script src="{{ asset('js/dashboard-chart.js') }}"></script>
  <script src="{{ asset('js/dashboard-control.js') }}"></script>
@endpush
