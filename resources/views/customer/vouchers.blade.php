@extends('adminlte::page')

@section('title', 'Voucher Blueberry Saya')

@section('content')
<div class="container-fluid pt-4 fade-in-up">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div class="bg-blueberry-soft p-3 rounded-circle mr-3 shadow-sm border border-white">
                <span style="font-size: 1.5rem;">🎟️</span>
            </div>
            <div>
                <h2 class="font-weight-bold text-blueberry-dark mb-0">Voucher Saya</h2>
                <p class="text-muted mb-0">Gunakan koleksi voucher Blueberry-mu untuk layanan lebih hemat.</p>
            </div>
        </div>
        <div class="d-none d-md-block">
            <a href="{{ route('point.shop') }}" class="btn btn-outline-blueberry rounded-pill font-weight-bold">
                Tukar Blueberry 🫐
            </a>
        </div>
    </div>

    <ul class="nav nav-pills mb-4 blueberry-tabs p-1 bg-white shadow-sm d-inline-flex" id="pills-tab" role="tablist" style="border-radius: 50px;">
        <li class="nav-item">
            <a class="nav-link active rounded-pill px-4 py-2" id="active-tab" data-toggle="pill" href="#active" role="tab">
                Tersedia <span class="badge badge-blueberry-vibrant ml-1 text-white">{{ $activeVouchers->count() }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill px-4 py-2" id="history-tab" data-toggle="pill" href="#history" role="tab">Riwayat</a>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="active" role="tabpanel">
            <div class="row">
                @forelse($activeVouchers as $voucher)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="coupon-card shadow-sm transition-hover">
                        <div class="coupon-left bg-blueberry-gradient">
                            <div class="coupon-inner-circle shadow-sm">
                                <i class="fas fa-ticket-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <div class="coupon-main bg-white">
                            <div class="mb-1">
                                <span class="badge badge-blueberry-soft text-blueberry-dark px-2 py-1 mb-2" style="font-size: 10px; letter-spacing: 0.5px;">BLUEBERRY EXCLUSIVE</span>
                                <h5 class="font-weight-bold text-dark mb-0 text-truncate" title="{{ $voucher->name }}">{{ $voucher->name }}</h5>
                            </div>
                            <h4 class="text-blueberry-vibrant font-weight-bold mb-2">Rp {{ number_format($voucher->discount_value) }}</h4>

                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                <small class="text-muted"><i class="far fa-clock mr-1"></i> {{ $voucher->created_at->format('d M Y') }}</small>
                                <a href="{{ route('booking.create') }}" class="btn btn-blueberry-sm rounded-pill px-3 font-weight-bold shadow-sm">Gunakan</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 bg-white shadow-sm border-blueberry-light" style="border-radius: 30px;">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="100" class="opacity-50 mb-4 blueberry-float">
                    <h5 class="text-blueberry-dark font-weight-bold">Belum Ada Voucher</h5>
                    <p class="text-muted px-4">Tukarkan <span class="text-blueberry-vibrant font-weight-bold">Blueberry Points</span> Anda di Point Shop untuk mendapatkan voucher!</p>
                    <a href="{{ route('point.shop') }}" class="btn btn-blueberry text-white rounded-pill px-4 mt-2 font-weight-bold shadow">Cari Voucher 🫐</a>                </div>
                @endforelse
            </div>
        </div>

        <div class="tab-pane fade" id="history" role="tabpanel">
            <div class="row">
                @forelse($usedVouchers as $voucher)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="coupon-card used shadow-sm">
                        <div class="coupon-left bg-secondary border-right">
                            <i class="fas fa-check-circle fa-2x opacity-50 text-white"></i>
                        </div>
                        <div class="coupon-main bg-white">
                            <h5 class="font-weight-bold mb-1 text-muted">{{ $voucher->name }}</h5>
                            <h4 class="text-secondary font-weight-bold mb-2">Rp {{ number_format($voucher->discount_value) }}</h4>
                            <div class="mt-3 pt-2 border-top text-right">
                                <span class="badge badge-light px-3 py-2 rounded-pill font-italic">Sudah Terpakai</span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-history fa-3x text-light mb-3"></i>
                    <p class="text-muted font-italic">Belum ada riwayat penggunaan voucher.</p>
                </div>
                @endforelse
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

    .text-blueberry-dark { color: var(--blueberry-dark); }
    .text-blueberry-vibrant { color: var(--blueberry-vibrant); }
    .bg-blueberry-soft { background-color: var(--blueberry-soft); }
    .bg-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .badge-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .border-blueberry-light { border: 1px solid var(--blueberry-light); }

    /* TABS MODERNIZE */
    .blueberry-tabs .nav-link {
        color: var(--blueberry-dark);
        font-weight: 700;
        transition: all 0.3s ease;
        border: none;
    }
    .blueberry-tabs .nav-link.active {
        background: var(--blueberry-dark) !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(30, 58, 138, 0.2);
    }

    /* MODERN COUPON CARD */
    .coupon-card {
        display: flex;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        min-height: 160px;
        background: white;
    }

    .coupon-left {
        width: 110px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        position: relative;
        z-index: 1;
    }

    .bg-blueberry-gradient {
        background: linear-gradient(135deg, var(--blueberry-dark) 0%, var(--blueberry-vibrant) 100%);
    }

    /* Sobekan Tiket Efek (Radial Circle Cutouts) */
    .coupon-left::after {
        content: "";
        position: absolute;
        right: -7px;
        top: 0;
        bottom: 0;
        width: 14px;
        background-image: radial-gradient(circle at 14px 14px, transparent 0, transparent 7px, white 7px, white 14px);
        background-size: 14px 22px;
        z-index: 2;
    }

    .coupon-main {
        flex: 1;
        padding: 22px;
        border-radius: 0 20px 20px 0;
    }

    /* BUTTONS */
    .btn-blueberry {
        background-color: var(--blueberry-white);
        color: white;
        border: none;
        transition: 0.3s;
    }
    .btn-blueberry:hover {
        background-color: var(--blueberry-vibrant);
        color: white;
        transform: translateY(-2px);
    }

    .btn-outline-blueberry {
        border: 2px solid var(--blueberry-dark);
        color: var(--blueberry-dark);
        transition: 0.3s;
    }
    .btn-outline-blueberry:hover {
        background-color: var(--blueberry-dark);
        color: white;
    }

    .btn-blueberry-sm {
        background-color: var(--blueberry-soft);
        color: var(--blueberry-dark);
        border: 1px solid var(--blueberry-light);
        font-size: 13px;
        padding: 6px 18px;
        transition: 0.3s;
    }
    .btn-blueberry-sm:hover {
        background-color: var(--blueberry-dark);
        color: white;
    }

    /* USED STATE */
    .coupon-card.used {
        filter: grayscale(1);
        opacity: 0.7;
    }

    /* ANIMATIONS */
    .transition-hover {
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .transition-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(30, 58, 138, 0.15) !important;
    }

    .blueberry-float {
        animation: floating 3s ease-in-out infinite;
    }
    @keyframes floating {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    .fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@stop
