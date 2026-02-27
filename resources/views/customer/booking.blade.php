@extends('adminlte::page')

@section('title', 'Pilih Layanan')

@section('content')
<div class="container-fluid pt-5 pb-5 fade-in-up">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold text-blueberry-dark">Layanan Terbaik Untukmu 🫐</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Pilih paket layanan yang sesuai dengan kebutuhan pakaianmu. Setelah memilih, silakan bawa pakaianmu langsung ke outlet kami untuk diproses.
        </p>
    </div>

    <div class="row justify-content-center">
        @foreach($services as $service)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 p-4 border-0 shadow-hover text-center position-relative overflow-hidden blueberry-card-service">

                <div class="position-absolute" style="top:0; left:0; right:0; height: 8px; background: linear-gradient(90deg, #1e3a8a 0%, #3b82f6 100%);"></div>

                <div class="mb-4 mt-2">
                    <div class="d-inline-block p-4 rounded-circle shadow-sm bg-blueberry-soft text-blueberry-vibrant">
                        @php
        $icon = 'fa-tshirt'; // Default untuk cuci lipat biasa
        $name = strtolower($service->name);

        // 1. Cuci Kering Setrika (Ada kata 'kering' dan 'setrika')
        if(str_contains($name, 'kering') && str_contains($name, 'setrika')) {
            $icon = 'fa-wind';
            }
            // 2. Cuci Kering Saja (Tanpa setrika)
            elseif(str_contains($name, 'kering')) {
                $icon = 'fa-tshirt';
            }
            // 3. Setrika Express / Kilat (Hanya jasa setrika tapi cepat)
            elseif(str_contains($name, 'setrika')) {
                $icon = 'fa-bolt';
            }

            // 4. Spesial: Express / Kilat (Jika tidak mengandung kata setrika/kering di atas)
            if(str_contains($name, 'ekspres') || str_contains($name, 'kilat')) {
                $icon = 'fa-bolt';
            }

            // 5. Bed Cover / Selimut
            if(str_contains($name, 'selimut') || str_contains($name, 'bed')) {
                $icon = 'fa-bed';
            }

            // 6. Cuci Sepatu Premium (Menu baru)
            if(str_contains($name, 'sepatu')) {
                $icon = 'fa-shoe-prints';
            }
        @endphp

                        <i class="fas {{ $icon }} fa-3x"></i>
                    </div>
                </div>

                <h4 class="font-weight-bold text-blueberry-dark mb-1">{{ $service->name }}</h4>
                <small class="text-muted d-block mb-3 font-italic">Pengerjaan profesional & wangi</small>

                <div class="my-4 py-3 bg-light-blueberry rounded-pill border-blueberry-light">
                    <span class="h2 font-weight-bold text-blueberry-vibrant mb-0">Rp {{ number_format($service->price_per_kg) }}</span>
                    <span class="text-muted">/{{ $service->unit }}</span>
                </div>

                <ul class="list-unstyled text-left mb-4 px-3">
                    <li class="mb-2"><i class="fas fa-check-circle text-blueberry-vibrant mr-2"></i> Pembersihan Mendalam</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-blueberry-vibrant mr-2"></i> Parfum Premium Blueberry</li>
                    <li><i class="fas fa-check-circle text-blueberry-vibrant mr-2"></i> Packing Rapi & Higienis</li>
                </ul>

                <button class="btn btn-blueberry btn-block btn-lg mt-auto shadow-sm rounded-pill font-weight-bold py-3 transition-hover"
                        onclick="setService('{{ $service->id }}', '{{ $service->name }}')"
                        data-toggle="modal" data-target="#modal-booking">
                    Pilih Layanan <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="modal-booking" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg blueberry-modal">
            <div class="modal-body p-5 text-center">
                <div class="mb-4 text-blueberry-vibrant">
                    <div class="bg-blueberry-soft d-inline-block p-4 rounded-circle">
                        <i class="fas fa-calendar-check fa-4x"></i>
                    </div>
                </div>

                <h3 class="font-weight-bold text-blueberry-dark">Konfirmasi Booking</h3>
                <p class="text-muted mb-4">Layanan yang Anda pilih:</p>

                <div class="p-3 bg-blueberry-soft rounded-lg mb-4 border-blueberry-light">
                    <h4 class="font-weight-bold text-blueberry-dark m-0" id="service_name_display">-</h4>
                </div>

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="service_id" id="service_id_input">

                    <div class="form-group text-left mb-4">
                        <label class="small font-weight-bold text-blueberry-dark ml-2 text-uppercase">Gunakan Voucher Hadiah</label>
                        <select name="user_voucher_id" class="form-control border-0 bg-light-blueberry rounded-pill shadow-sm px-3 blueberry-input-height">
                            <option value="">-- Tanpa Voucher --</option>
                            @foreach(Auth::user()->vouchers()->where('is_used', false)->get() as $v)
                                <option value="{{ $v->id }}">🫐 {{ $v->name }} (-Rp {{ number_format($v->discount_value) }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted ml-2 mt-2 d-block italic font-weight-light">
                            <i class="fas fa-info-circle mr-1"></i> Voucher didapatkan dari penukaran poin.
                        </small>
                    </div>

                    <div class="alert alert-blueberry-light border-0 small text-left mb-4 shadow-sm" style="border-radius: 15px;">
                        <i class="fas fa-exclamation-circle mr-2"></i> <strong>Penting:</strong> Bawa pakaian ke outlet setelah konfirmasi. Berat final akan dihitung oleh admin saat timbang.
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <button type="button" class="btn btn-light btn-block py-3 rounded-pill font-weight-bold" data-dismiss="modal">Batal</button>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-blueberry btn-block py-3 shadow-sm rounded-pill font-weight-bold">Konfirmasi</button>
                        </div>
                    </div>
                </form>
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
    .bg-light-blueberry { background-color: #f8faff; }
    .border-blueberry-light { border: 1px solid var(--blueberry-light); }

    .blueberry-card-service {
        border-radius: 25px !important;
        background: #fff;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .shadow-hover:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(30, 58, 138, 0.15) !important;
    }

    .btn-blueberry {
        background: linear-gradient(135deg, var(--blueberry-dark) 0%, var(--blueberry-vibrant) 100%);
        color: white;
        border: none;
    }

    .btn-blueberry:hover {
        color: white;
        filter: brightness(1.1);
        transform: scale(1.02);
    }

    .alert-blueberry-light {
        background-color: #f0f7ff;
        color: #1e40af;
        border-left: 4px solid var(--blueberry-dark);
    }

    .blueberry-modal {
        border-radius: 30px !important;
        overflow: hidden;
    }

    .blueberry-input-height {
        height: 55px !important;
    }

    .transition-hover {
        transition: all 0.3s;
    }

    /* Animation */
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@stop

@section('js')
<script>
    function setService(id, name) {
        document.getElementById('service_id_input').value = id;
        document.getElementById('service_name_display').innerText = name;
    }
</script>
@stop
