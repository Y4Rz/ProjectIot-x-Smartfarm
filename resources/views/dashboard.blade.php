@extends('layouts.app')

@section('content')
  {{-- Kartu status utama + parameter sensor/aktuator --}}
  @include('partials.status-cards', ['latest' => $latest ?? null])

  <div class="grid md:grid-cols-2 gap-4">
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-bold mb-2">📈 Riwayat Jarak Hama (HC-SR04)</h2>
      <canvas id="chart-jarak" height="220"></canvas>
      <p class="text-xs text-slate-500 mt-2">Garis merah = ambang BAHAYA 50 cm (histeresis keluar 55 cm). Data null = gagal baca, ditahan 1,5 dtk oleh firmware.</p>
    </div>
    {{-- Panel kontrol interaktif --}}
    @include('partials.actuator-control', ['latest' => $latest ?? null])
  </div>

  {{-- Riwayat + spesifikasi alat --}}
  @include('partials.history-table', ['history' => $history ?? [], 'controls' => $controls ?? []])
  @include('partials.hardware-specs')
@endsection

@push('scripts')
  <script src="{{ asset('js/dashboard-polling.js') }}"></script>
  <script src="{{ asset('js/dashboard-chart.js') }}"></script>
  <script src="{{ asset('js/dashboard-control.js') }}"></script>
@endpush
