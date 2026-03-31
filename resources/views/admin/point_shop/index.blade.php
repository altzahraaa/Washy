@extends('adminlte::page')

@section('title', 'Kelola Point Shop')

@section('content')
<div class="pt-4 px-2">
    @if(session('success'))
        <div class="alert alert-blueberry alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle mr-3 fa-lg"></i>
                <div>
                    <span class="font-weight-bold">Berhasil!</span> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card border-0 shadow-sm blueberry-card-container">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="font-weight-bold m-0 text-blueberry-dark"><i class="fas fa-store mr-2"></i> Katalog Hadiah Blueberry</h4>
                <p class="text-muted small mb-0">Manajemen inventory poin untuk loyalitas pelanggan.</p>
            </div>
            <button class="btn btn-blueberry shadow-sm px-4 rounded-pill font-weight-bold transition-hover" data-toggle="modal" data-target="#modal-create">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Item
            </button>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light-blueberry text-blueberry-dark">
                    <tr>
                        <th class="pl-4 border-0">Informasi Barang</th>
                        <th class="border-0">Nilai Tukar</th>
                        <th class="border-0">Status Stok</th>
                        <th class="text-center border-0">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-blueberry-soft rounded-circle d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 45px; height: 45px;">
                                    <i class="fas fa-gift text-blueberry"></i>
                                </div>
                                <div>
                                    <span class="font-weight-bold d-block text-dark mb-0">{{ $item->name }}</span>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 200px;">{{ $item->description }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-inline-flex align-items-center bg-blueberry-light px-3 py-1 rounded-pill border-blueberry-soft">
                                <span class="blueberry-token mr-2">🫐</span>
                                <span class="font-weight-bold text-blueberry-dark">{{ $item->points_required }} <small>Pts</small></span>
                            </div>
                        </td>
                        <td>
                            @if($item->stock < 5)
                                <span class="badge badge-pill badge-danger py-2 px-3">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Sisa {{ $item->stock }}
                                </span>
                            @else
                                <span class="badge badge-pill badge-info-soft py-2 px-3 text-primary">
                                    <i class="fas fa-boxes mr-1"></i> {{ $item->stock }} Unit
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                <button class="btn btn-white btn-sm px-3 border-right" data-toggle="modal" data-target="#modal-edit-{{ $item->id }}" title="Edit">
                                    <i class="fas fa-pencil-alt text-primary"></i>
                                </button>
                                <button class="btn btn-white btn-sm px-3" data-toggle="modal" data-target="#modal-delete-{{ $item->id }}" title="Hapus">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="modal-edit-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                                <div class="modal-header bg-blueberry-vibrant text-white border-0">
                                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i> Edit Item</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                {{-- PERBAIKAN: Route ke .update dan tambah @method('PUT') --}}
                                <form action="{{ route('admin.point-shop.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Barang</label>
                                            <input type="text" name="name" value="{{ $item->name }}" class="form-control rounded-pill" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold">Deskripsi</label>
                                            <textarea name="description" class="form-control" rows="3" style="border-radius: 15px;">{{ $item->description }}</textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="font-weight-bold text-blueberry-dark">Poin (Pts)</label>
                                                <input type="number" name="points_required" value="{{ $item->points_required }}" class="form-control rounded-pill" required min="1">
                                            </div>
                                            <div class="col-6">
                                                <label class="font-weight-bold">Stok Unit</label>
                                                <input type="number" name="stock" value="{{ $item->stock }}" class="form-control rounded-pill" required min="0">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-blueberry rounded-pill px-4 shadow-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL DELETE --}}
                    <div class="modal fade" id="modal-delete-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                                <div class="modal-body text-center p-4">
                                    <div class="text-danger mb-3">
                                        <i class="fas fa-trash-alt fa-3x"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Hapus Item?</h5>
                                    <p class="text-muted small">Barang <b>{{ $item->name }}</b> akan dihapus permanen.</p>
                                    <form action="{{ route('admin.point-shop.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="d-flex justify-content-center mt-3" style="gap: 10px;">
                                            <button type="button" class="btn btn-light rounded-pill px-3" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger rounded-pill px-3 shadow-sm">Ya, Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <p class="text-muted mb-0">Belum ada data hadiah.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header bg-blueberry-dark text-white border-0">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-2"></i> Item Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            {{-- PERBAIKAN: Route ke admin.point-shop.store --}}
            <form action="{{ route('admin.point-shop.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Barang</label>
                        <input type="text" name="name" class="form-control rounded-pill" placeholder="Nama hadiah..." required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Info singkat barang..." style="border-radius: 15px;"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="font-weight-bold text-blueberry-dark">Nilai Poin</label>
                            <input type="number" name="points_required" class="form-control rounded-pill" placeholder="0" required min="1">
                        </div>
                        <div class="col-6">
                            <label class="font-weight-bold">Stok Awal</label>
                            <input type="number" name="stock" class="form-control rounded-pill" placeholder="0" required min="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-blueberry rounded-pill px-4 shadow-sm">Simpan Item</button>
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
        --blueberry-soft: #eff6ff;
        --blueberry-light: #dbeafe;
    }

    .alert-blueberry {
        background-color: var(--blueberry-dark);
        color: white;
    }

    .blueberry-token {
        font-size: 1.1rem;
        filter: drop-shadow(0 2px 2px rgba(30, 58, 138, 0.2));
        display: inline-block;
        transition: transform 0.3s ease;
    }

    tr:hover .blueberry-token {
        transform: scale(1.2) rotate(10deg);
    }

    .border-blueberry-soft { border: 1px solid #bfdbfe; }
    .text-blueberry-dark { color: var(--blueberry-dark); }
    .bg-blueberry-dark { background-color: var(--blueberry-dark); }
    .bg-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .bg-blueberry-soft { background-color: var(--blueberry-soft); }
    .bg-blueberry-light { background-color: var(--blueberry-light); }
    .bg-light-blueberry { background-color: #f8faff; }

    .btn-blueberry {
        background-color: var(--blueberry-dark);
        color: white;
        border: none;
    }
    .btn-blueberry:hover {
        background-color: var(--blueberry-vibrant);
        color: white;
    }

    .blueberry-card-container {
        border-radius: 20px;
        overflow: hidden;
        border-top: 5px solid var(--blueberry-dark) !important;
    }

    .table td {
        vertical-align: middle !important;
        padding: 1.2rem 0.75rem;
    }

    .transition-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2) !important;
    }

    .badge-info-soft {
        background-color: var(--blueberry-soft);
        color: var(--blueberry-vibrant);
    }
</style>
@stop
