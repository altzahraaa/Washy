@extends('adminlte::page')

@section('title', 'Kelola Layanan Blueberry')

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
                <h4 class="font-weight-bold m-0 text-blueberry-dark"><i class="fas fa-concierge-bell mr-2"></i> Master Data Layanan</h4>
                <p class="text-muted small mb-0">Kelola jenis jasa laundry dan standarisasi harga Anda.</p>
            </div>
            <button class="btn btn-blueberry shadow-sm px-4 rounded-pill font-weight-bold transition-hover" data-toggle="modal" data-target="#modal-create">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Layanan
            </button>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light-blueberry text-blueberry-dark">
                    <tr>
                        <th class="pl-4 border-0">Nama Layanan</th>
                        <th class="border-0">Harga Satuan</th>
                        <th class="border-0">Satuan Unit</th>
                        <th class="text-center border-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-blueberry-soft rounded-lg d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 45px; height: 45px;">
                                    <i class="fas fa-soap text-blueberry"></i>
                                </div>
                                <div>
                                    <span class="font-weight-bold text-dark d-block">{{ $service->name }}</span>
                                    <small class="text-muted">Aktif</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-blueberry-vibrant font-weight-bold h6 mb-0">
                                Rp {{ number_format($service->price_per_kg) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-blueberry-pill px-3 py-2">
                                <i class="fas fa-tag mr-1 small"></i> Per {{ strtoupper($service->unit) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                <button class="btn btn-white btn-sm px-3 border-right" data-toggle="modal" data-target="#modal-edit-{{ $service->id }}" title="Edit">
                                    <i class="fas fa-edit text-primary"></i>
                                </button>
                                <button class="btn btn-white btn-sm px-3" data-toggle="modal" data-target="#modal-delete-{{ $service->id }}" title="Hapus">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="modal-edit-{{ $service->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg blueberry-modal">
                                <div class="modal-header bg-blueberry-dark text-white">
                                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i> Perbarui Layanan</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="form-group mb-3">
                                            <label class="text-uppercase small font-weight-bold text-muted">Nama Layanan</label>
                                            <input type="text" name="name" class="form-control blueberry-input" value="{{ $service->name }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-uppercase small font-weight-bold text-muted">Harga Satuan</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light border-0 text-muted small">Rp</span>
                                                        </div>
                                                        <input type="number" name="price_per_kg" class="form-control blueberry-input" value="{{ $service->price_per_kg }}" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-uppercase small font-weight-bold text-muted">Unit (kg/pcs)</label>
                                                    <input type="text" name="unit" class="form-control blueberry-input" value="{{ $service->unit }}" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="submit" class="btn btn-blueberry btn-block rounded-pill font-weight-bold py-2 shadow-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Delete --}}
                    <div class="modal fade" id="modal-delete-{{ $service->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
                                <div class="modal-body text-center p-5">
                                    <div class="bg-light-danger d-inline-block p-4 rounded-circle mb-4">
                                        <i class="fas fa-trash-alt fa-3x text-danger"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Hapus Layanan?</h5>
                                    <p class="text-muted small">Tindakan ini tidak dapat dibatalkan untuk <strong>{{ $service->name }}</strong>.</p>
                                    <div class="d-flex justify-content-center mt-4">
                                        <button type="button" class="btn btn-light px-4 mr-2 rounded-pill" data-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST">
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
                        <td colspan="4" class="text-center py-5">
                            <div class="text-muted opacity-50 mb-3">
                                <i class="fas fa-folder-open fa-4x"></i>
                            </div>
                            <p class="text-muted italic">Belum ada layanan yang terdaftar dalam sistem.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Create --}}
<div class="modal fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg blueberry-modal">
            <div class="modal-header bg-blueberry-vibrant text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-2"></i> Buat Layanan Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="text-uppercase small font-weight-bold text-muted">Nama Jasa Laundry</label>
                        <input type="text" name="name" class="form-control blueberry-input" placeholder="Contoh: Cuci Karpet Premium" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group mb-3">
                                <label class="text-uppercase small font-weight-bold text-muted">Harga Satuan</label>
                                <input type="number" name="price_per_kg" class="form-control blueberry-input" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-3">
                                <label class="text-uppercase small font-weight-bold text-muted">Satuan (Unit)</label>
                                <input type="text" name="unit" class="form-control blueberry-input" placeholder="kg/pcs/pasang" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-blueberry btn-block rounded-pill font-weight-bold py-2 shadow-sm">Tambahkan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Blueberry Brand Palette */
    :root {
        --blueberry-dark: #1e3a8a;
        --blueberry-vibrant: #3b82f6;
        --blueberry-soft: #eff6ff;
        --blueberry-light: #dbeafe;
    }

    .text-blueberry-dark { color: var(--blueberry-dark); }
    .text-blueberry-vibrant { color: var(--blueberry-vibrant); }
    .bg-blueberry-dark { background-color: var(--blueberry-dark); }
    .bg-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .bg-blueberry-soft { background-color: var(--blueberry-soft); }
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

    .alert-blueberry {
        background: linear-gradient(to right, var(--blueberry-dark), var(--blueberry-vibrant));
        color: white;
        border-radius: 12px;
    }

    /* Table & UI Enhancements */
    .blueberry-card-container {
        border-radius: 20px;
        overflow: hidden;
        border-top: 5px solid var(--blueberry-dark) !important;
    }

    .badge-blueberry-pill {
        background-color: var(--blueberry-soft);
        color: var(--blueberry-dark);
        border: 1px solid var(--blueberry-light);
        border-radius: 50px;
    }

    .blueberry-input {
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        background-color: #f8fafc;
        padding: 12px;
        transition: all 0.3s ease;
    }
    .blueberry-input:focus {
        border-color: var(--blueberry-vibrant);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .blueberry-modal {
        border-radius: 25px;
        overflow: hidden;
    }

    .transition-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.15) !important;
    }

    .bg-light-danger { background-color: #fff1f2; }

    .table td {
        vertical-align: middle !important;
        padding: 1rem 0.75rem;
    }
</style>
@stop
