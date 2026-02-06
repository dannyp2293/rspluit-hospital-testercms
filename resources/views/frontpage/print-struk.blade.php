@extends('layouts.base-frontpage')

@section('title', 'Print Struk')

@section('content')
    <div class="container" style="max-width:430px;margin:60px auto;">
        <div class="text-center mb-4">
            <h3 class="fw-bold">🖨️ Struk Siap Dicetak</h3>
        </div>
        <!-- Modal Otomatis -->
        <div class="modal show fade" id="autoPrintModal" tabindex="-1" aria-modal="true" role="dialog" style="display:block; background:rgba(0,0,0,0.15);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title">Konfirmasi Cetak Struk</h5>
                    </div>
                    <div class="modal-body">
                        <label class="mb-2 fw-bold">Preview Struk:</label>
                        <pre style="background:#222; color:#fff; border-radius:10px; padding:14px;font-size:15px;">{{ $struk }}</pre>
                    </div>
                    <div class="modal-footer border-top-0 pt-0 d-flex flex-column">
                        @php
                            $encodedStruk = rawurlencode($struk);
                            $rawbtLink = "rawbt:{$encodedStruk}";
                        @endphp
                        <a href="{{ $rawbtLink }}" id="printBtn" class="btn btn-success btn-sm mb-2">
                            <i class="zmdi zmdi-print text-white"></i> Cetak Sekarang
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-primary">
                            ⬅️ Kembali ke Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Script auto-click tombol print -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var btn = document.getElementById('printBtn');
                if(btn) btn.click();
            }, 500); // Delay agar modal tampil dulu, baru auto-click
        });
    </script>
@endsection
