@extends('layouts.customer')
@section('title', 'Jual Kamera | PusatKamera.id')
@section('meta_description', 'Panduan menjual kamera bekas ke PusatKamera. Pelajari alurnya dan tawarkan kameramu melalui WhatsApp.')
@push('styles')
<link rel="stylesheet" href="{{ \App\Helpers\CssAssetHelper::css('css/legacy/sell-camera.css') }}?v=3">
@endpush
@section('content')
<main class="sell-camera-page">
    <div class="container">
        <header class="sell-camera-heading">
            <h1>JUAL KAMERA</h1>
            <p>Ingin jual kamera? Ikuti panduannya, lalu hubungi tim kami.</p>
        </header>
        <section class="sell-camera-requirements" aria-labelledby="sell-camera-requirements-title">
            <h2 id="sell-camera-requirements-title">Kelengkapan Penjualan</h2>
            <div class="sell-camera-requirements-list">
                <div class="sell-camera-requirements-choice" role="group" aria-labelledby="sell-camera-choice-label">
                    <p class="sell-camera-requirements-label" id="sell-camera-choice-label">Kelengkapan Kamera</p>
                    <div class="sell-camera-requirements-options">
                        <div class="sell-camera-requirement">
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                            <h3>Box kamera</h3>
                        </div>
                        <span class="sell-camera-requirements-or">dan/atau</span>
                        <div class="sell-camera-requirement">
                            <i class="bi bi-receipt" aria-hidden="true"></i>
                            <h3>Nota pembelian</h3>
                        </div>
                    </div>
                </div>
                <span class="sell-camera-requirements-plus"><span aria-hidden="true">+</span><span class="visually-hidden">dan</span></span>
                <div class="sell-camera-requirements-identity">
                    <p class="sell-camera-requirements-label">Lengkapi dengan</p>
                    <div class="sell-camera-requirement">
                        <i class="bi bi-person-vcard" aria-hidden="true"></i>
                        <h3>Identitas diri</h3>
                        <p>KTP, SIM, paspor, atau lainnya</p>
                    </div>
                </div>
            </div>
        </section>
        <div class="sell-camera-posters">
            @forelse($posters as $poster)
                <button type="button" class="sell-camera-poster" data-original="{{ $poster->original_url }}" data-poster-alt="{{ $poster->alt_text ?: 'Panduan jual kamera — bagian '.$loop->iteration }}" aria-haspopup="dialog" aria-controls="poster-dialog" aria-label="Perbesar {{ $poster->alt_text ?: 'Panduan jual kamera — bagian '.$loop->iteration }}">
                    <img src="{{ $poster->preview_url }}" alt="{{ $poster->alt_text ?: 'Panduan jual kamera — bagian '.$loop->iteration }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first) fetchpriority="high" @endif decoding="async">
                </button>
            @empty
                <p class="sell-camera-empty">Panduan bergambar akan segera tersedia. Kamu tetap bisa menghubungi tim kami untuk menawarkan kamera.</p>
            @endforelse
        </div>
        <div class="sell-camera-action">
            @if($whatsAppUrl)
                <a href="{{ $whatsAppUrl }}" class="sell-camera-cta" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Tawarkan Kamera via WhatsApp <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            @else
                <a href="{{ url('/contact') }}" class="sell-camera-cta">Hubungi Tim Kami <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            @endif
        </div>
    </div>
</main>
<dialog id="poster-dialog" class="poster-dialog" aria-labelledby="poster-dialog-title">
    <div class="poster-dialog-heading"><h2 id="poster-dialog-title">Panduan Jual Kamera</h2><form method="dialog"><button type="submit" aria-label="Tutup poster"><i class="bi bi-x-lg" aria-hidden="true"></i></button></form></div>
    <p class="poster-dialog-hint">Geser gambar untuk melihat detailnya.</p>
    <div class="poster-dialog-image"><img id="poster-dialog-image" alt=""></div>
</dialog>
@endsection
@push('scripts')
<script src="{{ asset('js/sell-camera.js') }}?v=1" defer></script>
@endpush
