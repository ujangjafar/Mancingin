@extends('layouts.app')
@section('title', 'Pembayaran — Mancingin')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    {{-- Step Indicator --}}
    <div class="flex items-center gap-0 mb-10 max-w-md mx-auto">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 wave-bg text-white rounded-full flex items-center justify-center text-sm font-bold">✓</div>
            <span class="text-sm font-semibold text-ocean-700">Keranjang</span>
        </div>
        <div class="flex-1 h-1 bg-ocean-600 mx-2"></div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 wave-bg text-white rounded-full flex items-center justify-center text-sm font-bold">✓</div>
            <span class="text-sm font-semibold text-ocean-700">Checkout</span>
        </div>
        <div class="flex-1 h-1 bg-ocean-600 mx-2"></div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 wave-bg text-white rounded-full flex items-center justify-center text-sm font-bold">3</div>
            <span class="text-sm font-semibold text-ocean-700">Bayar</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="wave-bg p-6 text-white text-center">
            <h1 class="text-2xl font-bold">💳 Pembayaran QRIS</h1>
            <p class="text-ocean-200 text-sm mt-1">Invoice: <span class="font-bold text-white">{{ $order->invoice_number }}</span></p>
        </div>

        <div class="p-6">

            {{-- Total --}}
            <div class="bg-ocean-50 rounded-xl p-4 text-center mb-6">
                <p class="text-sm text-gray-500">Total yang harus dibayar</p>
                <p class="text-3xl font-bold text-ocean-700 mt-1">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </p>
            </div>

            {{-- QR Code Placeholder --}}
            <div class="border-2 border-dashed border-ocean-300 rounded-2xl p-8 text-center mb-6">
                <div class="inline-block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4">
                    <div class="w-48 h-48 bg-gray-100 rounded-lg flex items-center justify-center mx-auto">
                        <div class="text-center">
                            <div class="text-6xl mb-2">▦</div>
                            <p class="text-xs text-gray-500 font-semibold">QRIS Mancingin</p>
                        </div>
                    </div>
                </div>
                <p class="text-sm font-semibold text-ocean-800">Scan QR Code di atas</p>
                <p class="text-xs text-gray-500 mt-1">Gunakan aplikasi mobile banking atau e-wallet apapun</p>

                <div class="flex justify-center gap-2 mt-3 flex-wrap">
                    @foreach(['GoPay','OVO','DANA','ShopeePay','BCA','BRI','Mandiri'] as $wallet)
                    <span class="text-xs bg-ocean-100 text-ocean-700 px-2 py-1 rounded-full font-medium">{{ $wallet }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Cara Bayar --}}
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                <h3 class="font-bold text-yellow-800 text-sm mb-2">📋 Cara Pembayaran:</h3>
                <ol class="text-yellow-700 text-sm space-y-1 list-decimal list-inside">
                    <li>Buka aplikasi e-wallet atau m-banking kamu</li>
                    <li>Pilih fitur Scan QR / QRIS</li>
                    <li>Scan QR Code di atas</li>
                    <li>Bayar sejumlah <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></li>
                    <li>Screenshot bukti pembayaran</li>
                    <li>Upload bukti pembayaran di bawah ini</li>
                </ol>
            </div>

            {{-- Upload Bukti Bayar --}}
            <form action="{{ route('payment.proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4">
                    @foreach($errors->all() as $error)
                    <p class="text-red-600 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        📸 Upload Bukti Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-ocean-400 transition"
                         onclick="document.getElementById('proof_file').click()">
                        <div id="previewContainer" class="hidden mb-3">
                            <img id="previewImg" class="max-h-48 mx-auto rounded-lg shadow-sm">
                        </div>
                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 mb-2"></i>
                            <p class="text-sm text-gray-500">Klik untuk pilih gambar</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, JPEG, PNG • Maks. 2MB</p>
                        </div>
                        <input type="file" id="proof_file" name="payment_proof"
                               accept="image/jpg,image/jpeg,image/png" class="hidden"
                               onchange="previewProof(this)">
                    </div>
                </div>

                <button type="submit"
                    class="w-full wave-bg text-white py-4 rounded-xl font-bold text-lg hover:opacity-90 transition flex items-center justify-center gap-2">
                    <i class="fas fa-upload"></i> Konfirmasi Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewProof(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewContainer').classList.remove('hidden');
                document.getElementById('uploadPlaceholder').classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection