@extends('layouts.app')

@section('content')
    <h2 style="text-align:center;">Chart Dosen Tetap per Jabatan Akademik</h2>

    <div class="chart-content">
        <canvas id="dosenChart" width="800" height="400"></canvas>
    </div>
@endsection

@push('scripts')
    {{-- Import Chart.js dari CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Import file JS chart khusus --}}
    <script>
        // Data dari backend dimasukkan ke dalam JS variabel global
        window.chartLabels = {!! json_encode($programStudi) !!};
        window.chartDatasets = {!! json_encode($datasets) !!};
    </script>

    <script src="{{ asset('js/charts/dosenChart.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/chart-style.css') }}">
@endpush
