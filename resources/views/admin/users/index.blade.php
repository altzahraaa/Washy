@extends('adminlte::page')

@section('title', 'Manajemen Pelanggan Blueberry')

@section('content')
<div class="pt-4 px-3">
    <div class="mb-4">
        <h2 class="font-weight-bold text-blueberry-dark">Database Pelanggan 🫐</h2>
        <p class="text-muted small">Pantau loyalitas member dan distribusi poin hadiah.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm blueberry-stats-card bg-blueberry-dark">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="stats-icon-wrapper mr-3">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                    <div>
                        <small class="text-white-50 text-uppercase font-weight-bold">Total Pelanggan</small>
                        <h2 class="text-white font-weight-bold mb-0">{{ $users->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm blueberry-stats-card bg-blueberry-vibrant">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="stats-icon-wrapper mr-3">
                        <i class="fas fa-crown fa-2x text-white"></i>
                    </div>
                    <div>
                        <small class="text-white-50 text-uppercase font-weight-bold">Member VIP</small>
                        <h2 class="text-white font-weight-bold mb-0">{{ $users->where('is_member', true)->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm blueberry-stats-card bg-blueberry-gold">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="stats-icon-wrapper mr-3">
                        <i class="fas fa-coins fa-2x text-white"></i>
                    </div>
                    <div>
                        <small class="text-white-50 text-uppercase font-weight-bold">Poin Beredar</small>
                        <h2 class="text-white font-weight-bold mb-0">{{ number_format($users->sum('points')) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm blueberry-card-container">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold m-0 text-blueberry-dark"><i class="fas fa-list mr-2"></i> Daftar Pelanggan</h4>
            <div class="search-wrapper">
                <input type="text" class="form-control form-control-sm rounded-pill px-3 blueberry-search" placeholder="Cari pelanggan...">
            </div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light-blueberry text-blueberry-dark">
                    <tr>
                        <th class="pl-4 border-0">Profil Pelanggan</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Saldo Poin</th>
                        <th class="border-0">Tanggal Gabung</th>
                        <th class="text-center border-0">Aksi Member</th>
                        <th class="text-center border-0">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="blueberry-avatar shadow-sm mr-3">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="d-block font-weight-bold text-dark">{{ $user->name }}</span>
                                    <small class="text-muted font-italic">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->is_member)
                                <span class="badge badge-blueberry-pill-gold px-3 py-2">
                                    <i class="fas fa-gem mr-1"></i> VIP MEMBER
                                </span>
                            @else
                                <span class="badge badge-pill badge-light border px-3 py-2 text-muted">REGULAR</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-weight-bold text-blueberry-gold h6">
                                <i class="fas fa-coins mr-1 small"></i> {{ number_format($user->points) }}
                            </span>
                        </td>
                        <td>
                            <div class="text-muted small">
                                <i class="far fa-calendar-alt mr-1"></i> {{ $user->created_at->format('d M Y') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn {{ $user->is_member ? 'btn-outline-danger' : 'btn-blueberry-outline' }} btn-sm rounded-pill px-4 font-weight-bold transition-hover">
                                    {{ $user->is_member ? 'Hapus VIP' : 'Upgrade VIP' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-light btn-sm rounded-circle text-danger shadow-sm border" data-toggle="modal" data-target="#modal-delete-{{ $user->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modal-delete-{{ $user->id }}">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content border-0 shadow-lg blueberry-modal">
                                <div class="modal-body text-center p-5">
                                    <div class="bg-light-danger d-inline-block p-4 rounded-circle mb-4">
                                        <i class="fas fa-user-minus fa-3x text-danger"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Hapus Data?</h5>
                                    <p class="text-muted small">Seluruh histori transaksi <strong>{{ $user->name }}</strong> mungkin akan terpengaruh.</p>
                                    <div class="d-flex justify-content-center mt-4">
                                        <button type="button" class="btn btn-light px-4 mr-2 rounded-pill" data-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger px-4 rounded-pill shadow-sm">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/blue/waiting.svg" alt="Empty" style="width: 150px;" class="mb-3">
                            <p class="text-muted">Database pelanggan masih kosong.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Blueberry Brand Colors */
    :root {
        --blueberry-dark: #1e3a8a;
        --blueberry-vibrant: #3b82f6;
        --blueberry-soft: #eff6ff;
        --blueberry-light: #dbeafe;
        --blueberry-gold: #f59e0b;
    }

    .text-blueberry-dark { color: var(--blueberry-dark); }
    .text-blueberry-gold { color: var(--blueberry-gold); }
    .bg-blueberry-dark { background-color: var(--blueberry-dark); }
    .bg-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .bg-blueberry-gold { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .bg-light-blueberry { background-color: #f8faff; }

    /* Card Enhancements */
    .blueberry-card-container {
        border-radius: 20px;
        overflow: hidden;
        border-top: 5px solid var(--blueberry-dark) !important;
    }

    .blueberry-stats-card {
        border-radius: 20px;
        transition: transform 0.3s ease;
    }
    .blueberry-stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-icon-wrapper {
        background: rgba(255, 255, 255, 0.2);
        padding: 15px;
        border-radius: 15px;
    }

    /* Table UI */
    .blueberry-avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, var(--blueberry-dark), var(--blueberry-vibrant));
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .badge-blueberry-pill-gold {
        background-color: #fff9e6;
        color: #b45309;
        border: 1px solid #fde68a;
        border-radius: 50px;
    }

    .btn-blueberry-outline {
        border: 2px solid var(--blueberry-vibrant);
        color: var(--blueberry-vibrant);
        background: transparent;
    }
    .btn-blueberry-outline:hover {
        background-color: var(--blueberry-vibrant);
        color: white;
    }

    .blueberry-search {
        border: 1px solid var(--blueberry-light);
        background-color: #f8faff;
    }
    .blueberry-search:focus {
        border-color: var(--blueberry-vibrant);
        box-shadow: none;
    }

    .blueberry-modal {
        border-radius: 25px;
        overflow: hidden;
    }

    .bg-light-danger { background-color: #fff1f2; }

    .transition-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .table td { vertical-align: middle !important; padding: 1rem 0.75rem; }
</style>
@stop
