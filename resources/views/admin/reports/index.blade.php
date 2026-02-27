@extends('adminlte::page')

@section('title', 'Laporan Analitik Blueberry')

@section('content')
<div class="pt-4 px-3">
    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h2 class="font-weight-bold text-blueberry-dark">Laporan Analitik 🫐</h2>
            <p class="text-muted">Wawasan performa bisnis dalam balutan tema Blueberry.</p>
        </div>
        <div class="mb-2">
            <span class="badge badge-blueberry-soft text-blueberry px-3 py-2 rounded-pill">
                <i class="fas fa-sync-alt mr-2"></i> Terakhir diperbarui: {{ now()->format('H:i') }}
            </span>
        </div>
    </div>

    <div class="row">
        </div>

    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm blueberry-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="font-weight-bold text-blueberry-dark"><i class="fas fa-wave-square mr-2 text-blueberry"></i>Tren Pendapatan Bulanan</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height:300px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm blueberry-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="font-weight-bold text-blueberry-dark"><i class="fas fa-chart-pie mr-2 text-blueberry"></i>Varian Layanan</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="chart-container flex-grow-1" style="position: relative; height: 250px; min-height: 250px;">
                        <canvas id="serviceChart"></canvas>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* ... (CSS Anda sebelumnya sudah bagus) ... */
    :root {
        --blueberry-dark: #1e3a8a;
        --blueberry-main: #3b82f6;
        --blueberry-soft: #eff6ff;
    }
    .text-blueberry-dark { color: var(--blueberry-dark); }
    .text-blueberry { color: var(--blueberry-main); }
    .blueberry-card {
        border-radius: 20px;
        border-top: 5px solid var(--blueberry-dark) !important;
        background: white;
    }
    /* Tambahan agar chart responsif */
    .chart-container {
        width: 100%;
        margin: auto;
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = "'Inter', 'sans-serif'";
    Chart.defaults.color = '#64748b';

    // 1. REVENUE CHART (Tetap)
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    const revenueGradient = ctxRevenue.createLinearGradient(0, 0, 0, 400);
    revenueGradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
    revenueGradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyRevenue->pluck('month')) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($monthlyRevenue->pluck('sum')) !!},
                borderColor: '#1e3a8a',
                backgroundColor: revenueGradient,
                fill: true,
                tension: 0.4,
                borderWidth: 4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // 2. SERVICE CHART (PERBAIKAN KONFIGURASI)
    const ctxService = document.getElementById('serviceChart').getContext('2d');
    new Chart(ctxService, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($popularServices->map(fn($s) => $s->service->name ?? 'Dihapus')) !!},
            datasets: [{
                data: {!! json_encode($popularServices->pluck('total')) !!},
                backgroundColor: ['#1e3a8a', '#3b82f6', '#60a5fa', '#93c5fd', '#bfdbfe'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // Penting: Agar mengikuti tinggi container
            layout: {
                padding: {
                    top: 10,
                    bottom: 10
                }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15,
                        font: { size: 11 },
                        usePointStyle: true
                    }
                }
            },
            cutout: '70%' // Membuat lubang tengah lebih besar/elegan
        }
    });
</script>
@stop
