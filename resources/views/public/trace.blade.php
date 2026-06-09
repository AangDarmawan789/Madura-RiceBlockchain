@extends('layouts.app')
@section('title', 'Telusur Beras Madura — MaduRice-Chain')

@section('body')
<div x-data="{
    batchId: '',
    searched: false,
    loading: false,
    fraudDetected: false,
    qrModal: false,
    moisture: 14.2,
    moistureWarning: false,
    searchBatch() {
        if (!this.batchId) return;
        this.loading = true;
        this.searched = false;
        this.fraudDetected = false;
        setTimeout(() => {
            this.loading = false;
            this.searched = true;
            this.moistureWarning = this.moisture > 14.0;
            if (this.batchId.toLowerCase().includes('fraud')) {
                this.fraudDetected = true;
            }
        }, 1800);
    }
}">

{{-- ========== NAVBAR ========== --}}
<nav class="fixed top-0 inset-x-0 z-50 glass border-b border-chain-800/50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <a href="#" class="flex items-center gap-2">
        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-rice-500 to-rice-700 flex items-center justify-center">
          <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.172 13.828a4 4 0 015.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
          </svg>
        </div>
        <span class="text-xl font-bold text-gradient">MaduRice-Chain</span>
      </a>
      <div class="hidden md:flex items-center gap-6 text-sm text-chain-300">
        <a href="#trace" class="hover:text-rice-400 transition">Telusur</a>
        <a href="#about" class="hover:text-rice-400 transition">Tentang</a>
        <a href="/dashboard" class="px-4 py-2 rounded-lg bg-rice-600 hover:bg-rice-500 text-white text-sm font-medium transition">Portal Aktor</a>
      </div>
    </div>
  </div>
</nav>

{{-- ========== HERO SECTION ========== --}}
<section id="trace" class="relative pt-32 pb-20 px-4 overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-b from-rice-900/20 via-chain-950 to-chain-950"></div>
  <div class="absolute top-20 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-rice-500/5 rounded-full blur-3xl"></div>

  <div class="relative max-w-3xl mx-auto text-center">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rice-500/10 border border-rice-500/20 text-rice-400 text-xs font-medium mb-6">
      <span class="w-2 h-2 rounded-full bg-rice-400 animate-pulse"></span>
      Hyperledger Fabric v2.5 — Jaringan Aktif
    </div>
    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-4">
      Telusuri Asal-Usul<br>
      <span class="text-gradient">Beras Madura</span> Anda
    </h1>
    <p class="text-chain-400 text-lg md:text-xl max-w-xl mx-auto mb-10">
      Verifikasi keaslian beras dari sawah petani di Bangkalan, Sampang, Pamekasan & Sumenep hingga ke tangan Anda melalui blockchain.
    </p>

    {{-- Search Bar --}}
    <div class="flex flex-col sm:flex-row gap-3 max-w-xl mx-auto">
      <div class="relative flex-1">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-chain-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input x-model="batchId" @keydown.enter="searchBatch()" type="text" id="batch-search-input"
          placeholder="Masukkan Batch ID (cth: BATCH-2026-005)"
          class="w-full pl-12 pr-4 py-4 rounded-xl bg-chain-800/80 border border-chain-700 text-white placeholder-chain-500 focus:outline-none focus:ring-2 focus:ring-rice-500 focus:border-transparent transition text-sm">
      </div>
      <button @click="searchBatch()" id="btn-search-batch"
        class="px-6 py-4 rounded-xl bg-gradient-to-r from-rice-600 to-rice-500 hover:from-rice-500 hover:to-rice-400 text-white font-semibold text-sm transition-all shadow-lg shadow-rice-500/25 hover:shadow-rice-500/40 flex items-center justify-center gap-2"
        :class="loading && 'opacity-70 pointer-events-none'">
        <svg x-show="!loading" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <svg x-show="loading" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
        <span x-text="loading ? 'Memverifikasi...' : 'Telusuri'"></span>
      </button>
      <button @click="qrModal = true" id="btn-scan-qr"
        class="px-5 py-4 rounded-xl bg-chain-800 border border-chain-700 hover:border-rice-500/50 text-chain-300 hover:text-rice-400 transition flex items-center justify-center gap-2 text-sm font-medium">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
        Scan QR
      </button>
    </div>
  </div>
</section>

{{-- ========== FRAUD ALERT BANNER ========== --}}
<div x-show="fraudDetected" x-cloak x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
     class="max-w-4xl mx-auto px-4 mb-8">
  <div class="flex items-start gap-4 p-5 rounded-2xl bg-red-500/10 border border-red-500/30">
    <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
      <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <div>
      <h3 class="text-red-400 font-bold text-lg">⚠ PERINGATAN KEAMANAN DATA</h3>
      <p class="text-red-300/80 text-sm mt-1">Data Telah Dimanipulasi! Hash On-Chain Tidak Cocok dengan Database Cloud. Batch ini ditandai untuk investigasi oleh otoritas terkait.</p>
      <p class="text-red-400/60 text-xs mt-2 font-mono">SHA-256 Expected: 9f86d08...e2d | Actual: 3c7a2b1...f4a</p>
    </div>
  </div>
</div>

{{-- ========== TIMELINE ========== --}}
<section x-show="searched && !fraudDetected" x-cloak class="max-w-4xl mx-auto px-4 pb-24">
  <h2 class="text-2xl font-bold text-white mb-2 animate-fade-in">Riwayat Batch: <span class="text-rice-400 font-mono" x-text="batchId"></span></h2>
  <p class="text-chain-400 text-sm mb-10 animate-fade-in">Perjalanan beras dari hulu ke hilir, terverifikasi di blockchain.</p>

  <div class="relative">
    {{-- Timeline vertical line --}}
    <div class="absolute left-6 md:left-8 top-0 bottom-0 w-0.5 timeline-line rounded-full"></div>

    {{-- Step 1: HULU --}}
    <div class="relative flex gap-5 md:gap-8 mb-12 animate-slide-up" style="animation-delay:0.1s">
      <div class="relative z-10 flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-gradient-to-br from-rice-500 to-rice-700 flex items-center justify-center shadow-lg shadow-rice-500/20">
        <svg class="w-6 h-6 md:w-7 md:h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
      </div>
      <div class="flex-1 p-5 md:p-6 rounded-2xl bg-chain-900/80 border border-chain-800 hover:border-rice-500/30 transition group">
        <div class="flex flex-wrap items-center gap-3 mb-3">
          <h3 class="text-lg font-bold text-white">Hulu — Data Panen</h3>
          <span class="px-2.5 py-0.5 rounded-full bg-rice-500/15 text-rice-400 text-xs font-semibold border border-rice-500/25">✓ VALID</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Petani</span>
            <span class="text-white font-medium">H. Ahmad Maulana</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Lokasi Sawah</span>
            <span class="text-white font-medium">Kec. Bluto, Sumenep</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Varietas</span>
            <span class="text-white font-medium">Padi Rojolele Madura</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Tanggal Panen</span>
            <span class="text-white font-medium">28 April 2026</span>
          </div>
        </div>
        <p class="text-chain-500 text-xs mt-3 font-mono">Tx: 0x7a3f...b8c2 • Block #14,209</p>
      </div>
    </div>

    {{-- Step 2: PRODUKSI --}}
    <div class="relative flex gap-5 md:gap-8 mb-12 animate-slide-up" style="animation-delay:0.3s">
      <div class="relative z-10 flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl flex items-center justify-center shadow-lg"
           :class="moistureWarning ? 'bg-gradient-to-br from-amber-500 to-amber-700 shadow-amber-500/20' : 'bg-gradient-to-br from-rice-500 to-rice-700 shadow-rice-500/20'">
        <svg class="w-6 h-6 md:w-7 md:h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
      </div>
      <div class="flex-1 p-5 md:p-6 rounded-2xl bg-chain-900/80 border transition"
           :class="moistureWarning ? 'border-amber-500/30' : 'border-chain-800 hover:border-rice-500/30'">
        <div class="flex flex-wrap items-center gap-3 mb-3">
          <h3 class="text-lg font-bold text-white">Produksi — Penggilingan (RMU)</h3>
          <span x-show="!moistureWarning" class="px-2.5 py-0.5 rounded-full bg-rice-500/15 text-rice-400 text-xs font-semibold border border-rice-500/25">✓ VALID</span>
          <span x-show="moistureWarning" class="px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-400 text-xs font-semibold border border-amber-500/25 animate-pulse">⚠ PERLU PENINJAUAN</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">RMU</span>
            <span class="text-white font-medium">UD Jaya Makmur, Pamekasan</span>
          </div>
          <div class="p-3 rounded-lg" :class="moistureWarning ? 'bg-amber-500/10 ring-1 ring-amber-500/20' : 'bg-chain-800/60'">
            <span class="text-xs block mb-1" :class="moistureWarning ? 'text-amber-400' : 'text-chain-500'">Kadar Air</span>
            <span class="font-medium" :class="moistureWarning ? 'text-amber-300' : 'text-white'" x-text="moisture + '%'"></span>
            <span x-show="moistureWarning" class="text-amber-400/60 text-xs ml-1">(Maks: 14%)</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Butir Patah</span>
            <span class="text-white font-medium">4.8%</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Tanggal Giling</span>
            <span class="text-white font-medium">2 Mei 2026</span>
          </div>
        </div>
        <p class="text-chain-500 text-xs mt-3 font-mono">Tx: 0x1b9e...d4f7 • Block #14,215</p>
      </div>
    </div>

    {{-- Step 3: HILIR --}}
    <div class="relative flex gap-5 md:gap-8 animate-slide-up" style="animation-delay:0.5s">
      <div class="relative z-10 flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-gradient-to-br from-rice-500 to-rice-700 flex items-center justify-center shadow-lg shadow-rice-500/20">
        <svg class="w-6 h-6 md:w-7 md:h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
      </div>
      <div class="flex-1 p-5 md:p-6 rounded-2xl bg-chain-900/80 border border-chain-800 hover:border-rice-500/30 transition group">
        <div class="flex flex-wrap items-center gap-3 mb-3">
          <h3 class="text-lg font-bold text-white">Hilir — Distribusi & Logistik</h3>
          <span class="px-2.5 py-0.5 rounded-full bg-rice-500/15 text-rice-400 text-xs font-semibold border border-rice-500/25">✓ VALID</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Transit</span>
            <span class="text-white font-medium">Jembatan Suramadu → Surabaya</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">No. Kendaraan</span>
            <span class="text-white font-medium font-mono">L 1234 AB</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Pengemudi</span>
            <span class="text-white font-medium">Pak Slamet Riyadi</span>
          </div>
          <div class="p-3 rounded-lg bg-chain-800/60">
            <span class="text-chain-500 text-xs block mb-1">Tgl. Kirim → Tgl. Tiba</span>
            <span class="text-white font-medium">5 Mei → 6 Mei 2026</span>
          </div>
        </div>
        <div class="mt-4 p-3 rounded-lg bg-rice-500/5 border border-rice-500/10">
          <div class="flex items-center gap-2 text-rice-400 text-xs font-medium">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Tujuan: Pasar Keputran, Surabaya — Diterima oleh Toko Beras Sejahtera
          </div>
        </div>
        <p class="text-chain-500 text-xs mt-3 font-mono">Tx: 0x4c2d...a1e9 • Block #14,230</p>
      </div>
    </div>
  </div>
</section>

{{-- ========== QR MODAL ========== --}}
<div x-show="qrModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
  <div class="absolute inset-0 bg-black/70" @click="qrModal = false"></div>
  <div class="relative w-full max-w-sm rounded-2xl bg-chain-900 border border-chain-700 p-6 text-center"
       x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
    <button @click="qrModal = false" class="absolute top-4 right-4 text-chain-400 hover:text-white transition">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="w-16 h-16 rounded-2xl bg-rice-500/10 flex items-center justify-center mx-auto mb-4">
      <svg class="w-8 h-8 text-rice-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
    </div>
    <h3 class="text-white text-lg font-bold mb-2">Scan QR Code</h3>
    <p class="text-chain-400 text-sm mb-5">Arahkan kamera ke QR Code pada kemasan beras Madura untuk verifikasi otomatis.</p>
    <div class="w-full aspect-square rounded-xl bg-chain-800 border-2 border-dashed border-chain-600 flex items-center justify-center mb-5">
      <div class="text-center">
        <div class="w-20 h-20 border-2 border-rice-500/50 rounded-lg mx-auto mb-3 flex items-center justify-center animate-pulse-slow">
          <svg class="w-8 h-8 text-rice-500/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h4v4H4V4zm12 0h4v4h-4V4zM4 16h4v4H4v-4zm14 2h2v2h-2v-2zm-4-4h2v2h-2v-2zm4 0h2v2h-2v-2zm-8 4h2v2h-2v-2z"/></svg>
        </div>
        <p class="text-chain-500 text-xs">Simulasi Kamera Aktif...</p>
      </div>
    </div>
    <button @click="batchId = 'BATCH-2026-005'; qrModal = false; searchBatch()"
      class="w-full py-3 rounded-xl bg-gradient-to-r from-rice-600 to-rice-500 text-white font-semibold text-sm hover:from-rice-500 hover:to-rice-400 transition-all">
      Simulasi: Gunakan BATCH-2026-005
    </button>
  </div>
</div>

{{-- ========== FOOTER ========== --}}
<footer class="border-t border-chain-800/50 py-8 px-4 text-center">
  <p class="text-chain-500 text-sm">&copy; 2026 MaduRice-Chain — Blockchain Traceability System Beras Madura.</p>
  <p class="text-chain-600 text-xs mt-1">Powered by Hyperledger Fabric & MBRRSM Data Triage</p>
</footer>

</div>
@endsection
