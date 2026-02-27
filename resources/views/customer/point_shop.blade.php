@extends('adminlte::page')

@section('title', 'Blueberry Point Shop')

@section('content')
<div class="container-fluid pt-4 fade-in-up">

    <div class="card border-0 mb-4 overflow-hidden shadow-lg" style="border-radius: 25px !important; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
        <div class="card-body p-4 p-md-5 position-relative">
            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.1; transform: rotate(15deg);">
                <i class="fas fa-gift fa-10x text-white"></i>
            </div>

            <div class="row align-items-center position-relative">
                <div class="col-md-7 text-white">
                    <h1 class="font-weight-bold mb-2">Blueberry Reward Center 🫐</h1>
                    <p class="lead opacity-75 mb-4">Tukarkan poin Blueberry milikmu dengan berbagai hadiah spesial dan voucher eksklusif.</p>

                    <div class="d-inline-flex align-items-center p-3 glass-card text-white shadow-sm" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid rgba(255,255,255,0.3);">
                        <div class="mr-3">
                            <span style="font-size: 2.5rem;">🫐</span>
                        </div>
                        <div>
                            <small class="d-block opacity-75 font-weight-bold text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Saldo Blueberry Kamu</small>
                            <span class="h3 font-weight-bold mb-0">{{ Auth::user()->points }} <small style="font-size: 14px;">Points</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-blueberry alert-dismissible fade show border-0 shadow-sm rounded-pill px-4 mb-4" role="alert">
            <i class="fas fa-check-circle mr-2 text-white"></i> <span class="text-white">{{ session('success') }}</span>
            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-pill px-4 mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row">
        @forelse($items as $item)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-hover item-card overflow-hidden" style="border-radius: 25px !important;">

                <div class="item-image-wrapper py-5 text-center position-relative" style="background: #eff6ff;">
                    <div class="d-inline-block p-4 rounded-circle bg-white shadow-sm mb-2">
                        <i class="fas fa-gift fa-4x text-blueberry-vibrant"></i>
                    </div>

                    @if($item->stock <= 0)
                        <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center" style="top:0; left:0; background: rgba(255,255,255,0.7); backdrop-filter: blur(2px);">
                            <span class="badge badge-danger px-4 py-2 rounded-pill shadow-sm font-weight-bold">SOLDOUT</span>
                        </div>
                    @elseif($item->stock <= 5)
                        <span class="position-absolute badge badge-danger px-3 py-1" style="top: 15px; right: 15px; border-radius: 10px; font-size: 10px;">
                            <i class="fas fa-fire mr-1"></i> STOK KRITIS
                        </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="font-weight-bold text-blueberry-dark mb-0">{{ $item->name }}</h5>
                        <div class="text-blueberry-vibrant font-weight-bold">
                             <span>🫐</span> {{ $item->points_required }}
                        </div>
                    </div>
                    <p class="text-muted small mb-4" style="min-height: 40px;">{{ $item->description ?? 'Tukarkan poin Blueberry Anda untuk mendapatkan hadiah ini secara cuma-cuma.' }}</p>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted font-weight-bold">Tersedia</small>
                            <small class="text-blueberry-dark font-weight-bold">{{ $item->stock }} Unit</small>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px; background: #e2e8f0;">
                            <div class="progress-bar bg-blueberry-vibrant" style="width: {{ ($item->stock > 0) ? '75%' : '0%' }}; border-radius: 10px;"></div>
                        </div>
                    </div>

                    @if($item->stock <= 0)
                        <button class="btn btn-light btn-block disabled py-3 rounded-pill text-muted font-weight-bold">Stok Habis</button>
                    @elseif(Auth::user()->points < $item->points_required)
                        <div class="text-center p-3 rounded-lg border-blueberry-light" style="background: #f8faff; border: 1px dashed #bfdbfe;">
                            <small class="text-muted d-block mb-2">Kurang <strong>{{ $item->points_required - Auth::user()->points }}</strong> Blueberry lagi</small>
                            <button class="btn btn-secondary btn-sm btn-block rounded-pill" disabled>Poin Tidak Cukup</button>
                        </div>
                    @else
                        <button class="btn btn-blueberry btn-block text-white font-weight-bold shadow-sm py-3 rounded-pill transition-hover"
                                data-toggle="modal" data-target="#modal-redeem-{{ $item->id }}">
                            Tukar Sekarang <i class="fas fa-chevron-right ml-2 small"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-redeem-{{ $item->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg blueberry-modal">
                    <div class="modal-body p-5 text-center">
                        <div class="mb-4">
                            <div class="bg-blueberry-soft d-inline-block p-4 rounded-circle">
                                <span style="font-size: 3rem;">🫐</span>
                            </div>
                        </div>
                        <h3 class="font-weight-bold text-blueberry-dark">Konfirmasi Tukar</h3>
                        <p class="text-muted mb-4 px-3">Anda akan menukarkan <span class="text-blueberry-vibrant font-weight-bold">{{ $item->points_required }} Blueberry</span> untuk <strong>{{ $item->name }}</strong>.</p>

                        <div class="card bg-blueberry-soft border-0 rounded-lg p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small font-weight-bold">Sisa Saldo Nanti:</span>
                                <span class="font-weight-bold text-blueberry-dark h5 mb-0">🫐 {{ Auth::user()->points - $item->points_required }}</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-light btn-block py-3 rounded-pill font-weight-bold" data-dismiss="modal">Batal</button>
                            </div>
                            <div class="col-6">
                                <form action="{{ route('point.redeem', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-blueberry btn-block py-3 text-white font-weight-bold shadow rounded-pill">Ya, Tukar!</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="mb-4">
                <i class="fas fa-store-slash fa-5x text-blueberry-light" style="opacity: 0.5;"></i>
            </div>
            <h4 class="text-muted">Katalog hadiah sedang kosong.</h4>
            <p class="text-muted small">Kumpulkan terus poin Blueberry-mu untuk update hadiah berikutnya!</p>
        </div>
        @endforelse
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
    .bg-blueberry-light { background-color: var(--blueberry-light); }

    .btn-blueberry {
        background: linear-gradient(135deg, var(--blueberry-dark) 0%, var(--blueberry-vibrant) 100%);
        color: white;
        border: none;
    }
    .btn-blueberry:hover {
        color: white;
        filter: brightness(1.1);
    }

    .alert-blueberry {
        background: linear-gradient(to right, var(--blueberry-dark), var(--blueberry-vibrant));
        border-radius: 50px;
    }

    .item-card {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        background: #ffffff;
    }

    .shadow-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(30, 58, 138, 0.15) !important;
    }

    .blueberry-modal {
        border-radius: 30px !important;
        overflow: hidden;
    }

    .item-image-wrapper i {
        transition: transform 0.5s ease;
    }

    .item-card:hover .item-image-wrapper i {
        transform: scale(1.15) rotate(-5deg);
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@stop
