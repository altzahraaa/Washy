@extends('adminlte::page')

@section('title', 'Manajemen Pelanggan Blueberry')

@section('content')
<div class="pt-4 px-3 fade-in">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold text-blueberry-dark">Database Pelanggan 🫐</h2>
            <p class="text-muted small">Pantau loyalitas member dan status pembayaran VIP otomatis.</p>
        </div>
        <button class="btn btn-blueberry-vibrant text-white rounded-pill px-4 shadow-sm font-weight-bold transition-hover" data-toggle="modal" data-target="#modal-add-user">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Pelanggan
        </button>
    </div>

    {{-- STATS CARDS --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm blueberry-stats-card bg-blueberry-dark h-100">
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
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm blueberry-stats-card bg-blueberry-vibrant h-100">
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
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm blueberry-stats-card bg-blueberry-gold h-100">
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
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light-blueberry text-blueberry-dark">
                    <tr>
                        <th class="pl-4 border-0">Profil Pelanggan</th>
                        <th class="border-0">Status VIP</th>
                        <th class="border-0">Saldo Poin</th>
                        <th class="border-0">Kontak</th>
                        <th class="border-0">Tgl Bergabung</th>
                        <th class="text-center border-0">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="blueberry-avatar shadow-sm mr-3">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="d-block font-weight-bold text-dark">{{ $user->name }}</span>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->is_member)
                                <span class="badge badge-blueberry-pill-gold px-3 py-2">
                                    <i class="fas fa-gem mr-1"></i> VIP ACTIVE
                                </span>
                            @else
                                <span class="badge badge-pill badge-light border px-3 py-2 text-muted">REGULAR</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-weight-bold text-blueberry-gold">
                                <i class="fas fa-coins mr-1 small"></i> {{ number_format($user->points) }}
                            </span>
                        </td>
                        <td>
                            <small class="font-weight-bold text-dark"><i class="fas fa-phone-alt mr-1 text-muted"></i> {{ $user->phone ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="text-muted small">
                                <i class="far fa-calendar-alt mr-1"></i> {{ $user->created_at->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" data-toggle="modal" data-target="#modal-delete-{{ $user->id }}" title="Hapus User">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>

                    {{-- Modal Delete --}}
                    <div class="modal fade" id="modal-delete-{{ $user->id }}">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content border-0 shadow-lg blueberry-modal">
                                <div class="modal-body text-center p-5">
                                    <div class="bg-light-danger d-inline-block p-4 rounded-circle mb-4">
                                        <i class="fas fa-exclamation-triangle fa-3x text-danger"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Hapus Pelanggan?</h5>
                                    <p class="text-muted small">Tindakan ini tidak bisa dibatalkan.</p>
                                    <div class="d-flex justify-content-center mt-4">
                                        <button type="button" class="btn btn-light px-4 mr-2 rounded-pill" data-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger px-4 rounded-pill shadow-sm">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <p class="text-muted">Tidak ada data pelanggan ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH USER --}}
<div class="modal fade" id="modal-add-user" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg blueberry-modal">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title font-weight-bold text-blueberry-dark">Pelanggan Baru 🫐</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 blueberry-input" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold">Nomor WhatsApp</label>
                        <input type="text" name="phone" class="form-control rounded-pill px-3 blueberry-input" required placeholder="08xxx">
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold">Email</label>
                        <input type="email" name="email" class="form-control rounded-pill px-3 blueberry-input" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">Password Default</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3 blueberry-input" required value="laundry123">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-blueberry-vibrant text-white rounded-pill px-4 shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    :root {
        --blueberry-dark: #1e3a8a;
        --blueberry-vibrant: #3b82f6;
        --blueberry-gold: #f59e0b;
        --blueberry-light: #dbeafe;
    }

    .text-blueberry-dark { color: var(--blueberry-dark); }
    .text-blueberry-gold { color: var(--blueberry-gold); }
    .bg-blueberry-dark { background-color: var(--blueberry-dark); }
    .bg-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .bg-blueberry-gold { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .btn-blueberry-vibrant { background-color: var(--blueberry-vibrant); border: none; transition: 0.3s; }
    .btn-blueberry-vibrant:hover { filter: brightness(1.1); transform: translateY(-2px); }

    .blueberry-card-container { border-radius: 20px; border-top: 5px solid var(--blueberry-dark) !important; }
    .blueberry-stats-card { border-radius: 20px; border: none; }
    .stats-icon-wrapper { background: rgba(255, 255, 255, 0.2); padding: 12px; border-radius: 12px; }

    .blueberry-avatar {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, var(--blueberry-dark), var(--blueberry-vibrant));
        color: white; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; font-weight: bold;
    }

    .badge-blueberry-pill-gold { background-color: #fff9e6; color: #b45309; border: 1px solid #fde68a; border-radius: 50px; }
    .blueberry-modal { border-radius: 25px; }
    .blueberry-input { background-color: #f8faff; border: 1px solid #e2e8f0; }
    .bg-light-danger { background-color: #fff1f2; }

    .fade-in { animation: fadeIn 0.5s ease-in; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
@stop
