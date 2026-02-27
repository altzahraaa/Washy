@extends('adminlte::page')

@section('title', 'Manajemen Transaksi Blueberry')

@section('content')
<div class="pt-4 px-3">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="font-weight-bold text-blueberry-dark">Arus Transaksi 🫐</h2>
            <p class="text-muted small">Kelola proses cucian dan status pembayaran pelanggan.</p>
        </div>
        <div class="text-right">
            <div class="badge badge-blueberry-soft text-blueberry px-3 py-2 rounded-pill shadow-sm">
                <i class="fas fa-receipt mr-2"></i> {{ $transactions->count() }} Total Order
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm blueberry-card-container">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light-blueberry text-blueberry-dark">
                    <tr>
                        <th class="pl-4 border-0">Pelanggan</th>
                        <th class="border-0">Layanan</th>
                        <th class="border-0 text-center">Status</th>
                        <th class="border-0">Berat/Unit</th>
                        <th class="border-0">Total Tagihan</th>
                        <th class="border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="blueberry-avatar shadow-sm mr-3">
                                    {{ substr($trx->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="d-block font-weight-bold text-dark">{{ $trx->user->name }}</span>
                                    @if($trx->user->is_member)
                                        <span class="badge badge-warning text-white py-0 px-2" style="font-size: 10px;">VIP MEMBER</span>
                                    @else
                                        <small class="text-muted">Regular Customer</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-blueberry-dark font-weight-bold">{{ $trx->service->name }}</div>
                            <small class="text-muted italic">#{{ $trx->id }}</small>
                        </td>
                        <td class="text-center">
                            @php
                                $statusClasses = [
                                    'booking' => 'bg-info',
                                    'processing' => 'bg-blueberry-vibrant',
                                    'completed' => 'bg-success',
                                    'canceled' => 'bg-danger'
                                ];
                                $statusClass = $statusClasses[$trx->status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge badge-pill {{ $statusClass }} text-white px-3 py-2 shadow-sm" style="min-width: 90px;">
                                {{ strtoupper($trx->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="h6 font-weight-bold text-dark">{{ $trx->weight }}</span>
                            <small class="text-muted text-uppercase">{{ $trx->service->unit }}</small>
                        </td>
                        <td>
                            <div class="text-success font-weight-bold h6 mb-0">Rp {{ number_format($trx->total_price) }}</div>
                            @if($trx->payment_status == 'paid')
                                <span class="badge badge-pill badge-blueberry-soft text-blueberry py-0 px-2 border" style="font-size: 10px;">LUNAS</span>
                            @else
                                <span class="badge badge-pill badge-light text-danger py-0 px-2 border" style="font-size: 10px;">BELUM BAYAR</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-blueberry-icon rounded-circle transition-hover" data-toggle="modal" data-target="#modal-process-{{ $trx->id }}">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modal-process-{{ $trx->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg blueberry-modal">
                                <div class="modal-header bg-blueberry-dark text-white p-4">
                                    <h5 class="modal-title font-weight-bold">
                                        <i class="fas fa-edit mr-2"></i> Kelola Order #{{ $trx->id }}
                                    </h5>
                                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.transactions.update', $trx->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body p-4 bg-light-blueberry">

                                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                                            <div class="card-body p-3">
                                                <div class="row align-items-center text-sm">
                                                    <div class="col-6 border-right">
                                                        <small class="text-muted d-block text-uppercase font-weight-bold">Layanan</small>
                                                        <span class="text-blueberry font-weight-bold">{{ $trx->service->name }}</span>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block text-uppercase font-weight-bold">Harga Satuan</small>
                                                        <span class="text-dark font-weight-bold">Rp {{ number_format($trx->service->price_per_kg) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($trx->user_voucher_id)
                                        <div class="alert alert-blueberry-voucher border-0 mb-4 shadow-sm">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-ticket-alt mr-3 fa-lg"></i>
                                                <div>
                                                    <small class="d-block opacity-75">VOUCHER TERPASANG:</small>
                                                    <span class="font-weight-bold">{{ $trx->voucher->name }} (-Rp {{ number_format($trx->voucher->discount_value) }})</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="form-group mb-4">
                                            <label class="small font-weight-bold text-muted text-uppercase">Input Berat Aktual ({{ $trx->service->unit }})</label>
                                            <div class="input-group">
                                                <input type="number" step="0.1" name="weight" class="form-control blueberry-input-large"
                                                       id="weight-{{ $trx->id }}" value="{{ $trx->weight }}" required
                                                       oninput="calculateTotal({{ $trx->id }}, {{ $trx->service->price_per_kg }}, {{ $trx->voucher->discount_value ?? 0 }})">
                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-blueberry-dark text-white border-0">{{ strtoupper($trx->service->unit) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mb-4">
                                            <label class="small font-weight-bold text-muted text-uppercase">Total Tagihan Final</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text border-0 bg-transparent h4 text-success font-weight-bold">Rp</span>
                                                </div>
                                                <input type="text" class="form-control border-0 bg-transparent h4 font-weight-bold text-success"
                                                       id="total-{{ $trx->id }}" value="{{ number_format($trx->total_price) }}" readonly>
                                            </div>
                                        </div>

                                        <hr class="blueberry-divider">

                                        <div class="row mt-4">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold text-muted text-uppercase">Status Pengerjaan</label>
                                                    <select name="status" class="form-control blueberry-select shadow-sm">
                                                        <option value="booking" {{ $trx->status == 'booking' ? 'selected' : '' }}>🔵 Booking</option>
                                                        <option value="processing" {{ $trx->status == 'processing' ? 'selected' : '' }}>⚙️ Proses</option>
                                                        <option value="completed" {{ $trx->status == 'completed' ? 'selected' : '' }}>✅ Selesai</option>
                                                        <option value="canceled" {{ $trx->status == 'canceled' ? 'selected' : '' }}>❌ Batal</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold text-muted text-uppercase">Status Bayar</label>
                                                    <select name="payment_status" class="form-control blueberry-select shadow-sm">
                                                        <option value="unpaid" {{ $trx->payment_status == 'unpaid' ? 'selected' : '' }}>🔴 Belum Bayar</option>
                                                        <option value="paid" {{ $trx->payment_status == 'paid' ? 'selected' : '' }}>🟢 Lunas</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0 bg-light-blueberry">
                                        <button type="submit" class="btn btn-blueberry btn-block rounded-pill font-weight-bold py-3 shadow">
                                            <i class="fas fa-save mr-2"></i> Update & Simpan Data
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Blueberry Palette Global */
    :root {
        --blueberry-dark: #1e3a8a;
        --blueberry-vibrant: #3b82f6;
        --blueberry-soft: #eff6ff;
        --blueberry-light: #dbeafe;
    }

    .text-blueberry-dark { color: var(--blueberry-dark); }
    .text-blueberry { color: var(--blueberry-vibrant); }
    .bg-blueberry-vibrant { background-color: var(--blueberry-vibrant); }
    .bg-blueberry-soft { background-color: var(--blueberry-soft); }
    .bg-blueberry-dark { background-color: var(--blueberry-dark); }
    .bg-light-blueberry { background-color: #f8faff; }

    /* Layout & Table */
    .blueberry-card-container {
        border-radius: 20px;
        overflow: hidden;
        border-top: 5px solid var(--blueberry-dark) !important;
    }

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

    /* Status Badges */
    .badge-blueberry-soft {
        background-color: var(--blueberry-soft);
        color: var(--blueberry-dark);
        border: 1px solid var(--blueberry-light);
    }

    /* Icons & Buttons */
    .btn-blueberry-icon {
        background-color: var(--blueberry-soft);
        color: var(--blueberry-dark);
        border: none;
        width: 40px;
        height: 40px;
    }
    .btn-blueberry-icon:hover {
        background-color: var(--blueberry-dark);
        color: white;
    }

    .btn-blueberry {
        background-color: var(--blueberry-dark);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-blueberry:hover {
        background-color: var(--blueberry-vibrant);
        color: white;
        transform: translateY(-2px);
    }

    /* Modal & Inputs */
    .blueberry-modal {
        border-radius: 25px;
        overflow: hidden;
    }

    .blueberry-input-large {
        border: 2px solid var(--blueberry-light);
        border-radius: 12px 0 0 12px !important;
        padding: 25px 15px;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .blueberry-select {
        border: 1px solid var(--blueberry-light);
        border-radius: 10px;
        height: 45px !important;
    }

    .alert-blueberry-voucher {
        background-color: #fff9e6;
        color: #b45309;
        border-radius: 15px;
        border-left: 5px solid #f59e0b;
    }

    .blueberry-divider { border-top: 2px dashed var(--blueberry-light); }

    .transition-hover {
        transition: transform 0.2s;
    }
    .transition-hover:hover {
        transform: scale(1.1);
    }

    .table td { vertical-align: middle !important; padding: 1.2rem 0.75rem; }
</style>
@stop

@section('js')
<script>
    function calculateTotal(id, pricePerUnit, discount) {
        let weightInput = document.getElementById('weight-' + id).value;
        let weight = parseFloat(weightInput) || 0;

        let total = (weight * pricePerUnit) - discount;
        if (total < 0) total = 0;

        document.getElementById('total-' + id).value = total.toLocaleString('id-ID');
    }
</script>
@stop
