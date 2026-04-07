@extends('adminlte::page')

@section('title', 'Dashboard Blueberry')

@section('content')
<div class="container-fluid pt-4 fade-in-up">

    {{-- HERO SECTION --}}
    <div class="card border-0 shadow-lg overflow-hidden mb-4 hero-card">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-7 text-white">
                    <h5 class="opacity-75 mb-1">Selamat datang kembali,</h5>
                    <h1 class="font-weight-bold mb-3">
                        {{ Auth::user()->name }}
                        @if(Auth::user()->is_member)
                            <span class="badge vip-badge ml-2">
                                <i class="fas fa-crown mr-1"></i> BLUEBERRY VIP
                            </span>
                        @endif
                    </h1>
                    <p class="mb-4 opacity-75">Cucian menumpuk? Tenang, serahkan pada ahlinya. Kami pastikan pakaianmu kembali segar dengan aroma khas Blueberry!</p>

                    <div class="d-flex flex-wrap shadow-sm rounded-lg p-3 glass-card-dark">
                        <div class="mr-4 border-right pr-4 border-white-25">
                            <small class="d-block opacity-75 text-white text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Saldo Blueberry</small>
                            <span class="h4 font-weight-bold text-white">🫐 {{ number_format(Auth::user()->points) }} <small style="font-size: 12px;">Pts</small></span>
                        </div>
                        <div>
                            <small class="d-block opacity-75 text-white text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Total Laundry</small>
                            <span class="h4 font-weight-bold text-white"><i class="fas fa-history mr-2 opacity-50"></i>{{ $transactions->count() }}x</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 d-none d-md-block text-center text-white">
                    <i class="fas fa-wind fa-3x mb-3 d-block opacity-25"></i>
                    <i class="fas fa-tshirt fa-10x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ACTION & VIP UPGRADE SECTION --}}
    <div class="row mb-4">
        {{-- BOOKING BUTTON --}}
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('booking.create') }}" class="card border-0 shadow-sm text-center p-3 h-100 bg-white action-card">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fas fa-plus fa-lg"></i>
                </div>
                <span class="font-weight-bold text-dark d-block">Booking</span>
                <small class="text-muted small">Pesan Layanan</small>
            </a>
        </div>

        {{-- REWARD SHOP BUTTON --}}
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('point.shop') }}" class="card border-0 shadow-sm text-center p-3 h-100 bg-white action-card">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fas fa-gift fa-lg"></i>
                </div>
                <span class="font-weight-bold text-dark d-block">Reward Shop</span>
                <small class="text-muted small">Tukar Blueberry</small>
            </a>
        </div>

        {{-- VIP STATUS / UPGRADE --}}
        <div class="col-12 col-md-6 mb-3">
            @if(Auth::user()->is_member)
                <div class="card border-0 shadow-sm p-4 h-100 bg-white border-left-success">
                    <div class="d-flex align-items-center">
                        <div class="mr-4">
                            <div class="icon-circle-success shadow-sm">
                                <i class="fas fa-star fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div>
                            <span class="font-weight-bold text-dark d-block h5 mb-1">Privilege VIP Aktif</span>
                            <p class="text-muted small mb-0 text-success">
                                <i class="fas fa-check-circle mr-1"></i> Bonus poin 2x lebih banyak & layanan prioritas!
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm p-4 h-100 bg-white border-left-blueberry">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <div class="d-flex align-items-center">
                            <div class="mr-4">
                                <div class="icon-circle shadow-sm">
                                    <i class="fas fa-gem fa-2x text-primary"></i>
                                </div>
                            </div>
                            <div>
                                <span class="font-weight-bold text-dark d-block h5 mb-1">Upgrade ke VIP Member</span>
                                <p class="text-muted small mb-0">Hanya Rp {{ number_format($price) }} untuk selamanya.</p>
                            </div>
                        </div>
                        <button id="pay-button" class="btn btn-blueberry px-4 mt-3 mt-md-0 shadow-sm rounded-pill font-weight-bold">
                            Daftar Sekarang
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        {{-- LAST ACTIVITY TABLE --}}
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-xl modern-card">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="font-weight-bold m-0 text-blueberry-dark">Aktivitas Terakhir</h5>
                    <a href="#" class="text-muted small">Lihat Semua</a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light-blueberry text-blueberry-dark small text-uppercase font-weight-bold">
                            <tr>
                                <th class="pl-4 py-3 border-0">Layanan</th>
                                <th class="py-3 border-0 text-center">Status</th>
                                <th class="pr-4 text-right py-3 border-0">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                @php
                                    $name = strtolower($trx->service->name);
                                    $icon = 'fa-tshirt';
                                    if (str_contains($name, 'kering') && str_contains($name, 'setrika')) $icon = 'fa-wind';
                                    elseif (str_contains($name, 'setrika')) $icon = 'fa-iron';
                                    elseif (str_contains($name, 'ekspres') || str_contains($name, 'kilat')) $icon = 'fa-bolt';
                                    elseif (str_contains($name, 'selimut') || str_contains($name, 'bed')) $icon = 'fa-bed';
                                    elseif (str_contains($name, 'sepatu')) $icon = 'fa-shoe-prints';
                                @endphp
                                <tr>
                                    <td class="pl-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-mini mr-3">
                                                <i class="fas {{ $icon }}"></i>
                                            </div>
                                            <div>
                                                <span class="font-weight-bold d-block text-dark">{{ $trx->service->name }}</span>
                                                <small class="text-muted">{{ $trx->created_at->format('d M Y, H:i') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-pill py-2 px-3 {{ $trx->status == 'completed' ? 'badge-success' : 'badge-soft' }}">
                                            {{ strtoupper($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="pr-4 text-right py-3">
                                        <span class="font-weight-bold text-blueberry-dark">Rp {{ number_format($trx->total_price) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5">
                                        <p class="text-muted m-0">Belum ada riwayat transaksi.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TRACKING SECTION --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 rounded-xl modern-card">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="font-weight-bold m-0 text-blueberry-dark">Lacak Cucian</h5>
                </div>
                <div class="card-body">
                    @php $latest = $transactions->first(); @endphp
                    @if($latest && !in_array($latest->status, ['completed', 'canceled']))
                        <div class="tracking-box mb-4">
                            <small class="d-block mb-1 text-uppercase font-weight-bold text-blueberry-vibrant" style="font-size: 10px;">Order Aktif:</small>
                            <span class="font-weight-bold text-blueberry-dark">#{{ $latest->id }} - {{ $latest->service->name }}</span>
                        </div>

                        <div class="tracking-list ml-2">
                            <div class="tracking-step active">
                                <div class="step-dot"></div>
                                <span class="font-weight-bold d-block text-dark small">Pesanan Diterima</span>
                                <small class="text-muted">Menunggu antrian.</small>
                            </div>
                            <div class="tracking-step {{ $latest->status == 'processing' ? 'active' : '' }}">
                                <div class="step-dot"></div>
                                <span class="font-weight-bold d-block text-dark small">Proses Pembersihan</span>
                                <small class="text-muted">Dicuci & Disetrika.</small>
                            </div>
                            <div class="tracking-step">
                                <div class="step-dot"></div>
                                <span class="font-weight-bold d-block text-dark small">Siap Dijemput</span>
                                <small class="text-muted">Sudah harum & rapi!</small>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-double fa-4x mb-3 text-success opacity-50"></i>
                            <p class="text-muted small font-italic">Semua cucianmu sudah selesai.<br>Pakaian bersih membuat hari ceria!</p>
                            <a href="{{ route('booking.create') }}" class="btn btn-blueberry-sm rounded-pill mt-2">Mulai Booking Baru</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    :root {
        --blueberry-dark: #1e3a8a;
        --blueberry-vibrant: #3b82f6;
        --blueberry-soft: #eff6ff;
        --blueberry-light: #dbeafe;
    }

    .fade-in-up { animation: fadeInUp 0.6s ease-out; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* HERO */
    .hero-card {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        border-radius: 25px !important;
    }
    .glass-card-dark {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .vip-badge {
        background: #dbeafe;
        color: #1e3a8a;
        font-size: 14px;
        vertical-align: middle;
        padding: 5px 12px;
        border-radius: 50px;
    }

    /* CARDS */
    .modern-card { border-radius: 25px !important; }
    .action-card {
        border-radius: 20px !important;
        transition: all 0.3s ease;
    }
    .action-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(30, 58, 138, 0.1) !important;
    }
    .border-left-blueberry { border-left: 5px solid var(--blueberry-dark) !important; }
    .border-left-success { border-left: 5px solid #10b981 !important; }

    /* ICONS */
    .icon-circle {
        width: 60px; height: 60px;
        background: var(--blueberry-soft);
        color: var(--blueberry-vibrant);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
    }
    .icon-circle-success {
        width: 60px; height: 60px;
        background: #f0fff4;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
    }
    .icon-mini {
        width: 40px; height: 40px;
        background: var(--blueberry-soft);
        color: var(--blueberry-vibrant);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
    }

    /* BUTTONS */
    .btn-blueberry { background: var(--blueberry-dark); color: white; border: none; }
    .btn-blueberry:hover { color: white; filter: brightness(1.2); }
    .btn-blueberry-sm { background: var(--blueberry-soft); color: var(--blueberry-dark); font-weight: bold; border: 1px solid var(--blueberry-light); }

    /* TABLE & BADGE */
    .text-blueberry-dark { color: var(--blueberry-dark); }
    .bg-light-blueberry { background-color: #f8faff; }
    .badge-soft { background: var(--blueberry-soft); color: var(--blueberry-dark); }

    /* TRACKING */
    .tracking-box { background: var(--blueberry-soft); padding: 15px; border-radius: 15px; }
    .tracking-list { position: relative; padding-left: 20px; border-left: 2px dashed #e2e8f0; }
    .tracking-step { position: relative; padding-bottom: 25px; }
    .step-dot {
        position: absolute; left: -27px; top: 5px;
        width: 12px; height: 12px;
        background: #cbd5e1; border-radius: 50%; border: 2px solid white;
    }
    .tracking-step.active .step-dot {
        background: var(--blueberry-vibrant);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
    }
    .tracking-step.active span { color: var(--blueberry-dark) !important; }
</style>
@stop

@section('js')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    if(payButton) {
        payButton.onclick = function (e) {
            e.preventDefault();

            // AMBIL TOKEN DARI PHP
            const token = "{{ $snapToken }}";

            if (token === "") {
                alert("Gagal mendapatkan token pembayaran. Silakan muat ulang halaman.");
                return;
            }

            window.snap.pay(token, {
                onSuccess: function (result) {
                    window.location.href = "{{ route('vip.success') }}";
                },
                onPending: function (result) {
                    alert("Menunggu pembayaran Anda!");
                },
                onError: function (result) {
                    alert("Pembayaran gagal!");
                }
            });
        };
    }
</script>
@stop
