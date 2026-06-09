@extends('layouts.app')
@section('title', 'Dashboard — MaduRice-Chain')

@section('body')
<div x-data="{
    sidebarOpen: false,
    role: 'Pemilik RMU',
    profileOpen: false,
    roleOpen: false,
    consensusLoading: false,
    formSaved: false,
    grainId: 'GRN-2026-048',
    moisture: '',
    brokenRate: '',
    opCost: '',
    showCost: false,
    simulateConsensus() {
        this.consensusLoading = true;
        this.formSaved = false;
        setTimeout(() => { this.consensusLoading = false; this.formSaved = true; }, 2500);
    }
}" x-cloak>

{{-- SIDEBAR --}}
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
  class="fixed inset-y-0 left-0 z-40 w-64 bg-chain-900 border-r border-chain-800 transition-transform duration-300 lg:translate-x-0">
  <div class="flex items-center gap-3 h-16 px-5 border-b border-chain-800">
    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rice-500 to-rice-700 flex items-center justify-center">
      <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.172 13.828a4 4 0 015.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
    </div>
    <span class="text-lg font-bold text-gradient">MaduRice</span>
  </div>
  <nav class="p-4 space-y-1">
    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-rice-500/10 text-rice-400 text-sm font-medium">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/></svg>
      Dashboard
    </a>
    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-chain-400 hover:text-white hover:bg-chain-800/50 text-sm transition">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
      Input Transaksi
    </a>
    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-chain-400 hover:text-white hover:bg-chain-800/50 text-sm transition">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      Ledger Status
    </a>
    <div class="pt-4 mt-4 border-t border-chain-800">
      <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400/70 hover:text-red-400 hover:bg-red-500/5 text-sm transition">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Logout
      </a>
    </div>
  </nav>
</aside>

{{-- OVERLAY --}}
<div x-show="sidebarOpen" @click="sidebarOpen=false" class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-transition.opacity></div>

{{-- MAIN WRAPPER --}}
<div class="lg:ml-64 min-h-screen flex flex-col">

  {{-- TOP NAVBAR --}}
  <header class="sticky top-0 z-20 h-16 glass border-b border-chain-800/50 flex items-center justify-between px-4 sm:px-6">
    <button @click="sidebarOpen=!sidebarOpen" class="lg:hidden p-2 rounded-lg text-chain-400 hover:text-white hover:bg-chain-800 transition">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="hidden lg:flex items-center gap-2 text-sm text-chain-400">
      <span>Dashboard</span><span class="text-chain-600">/</span><span class="text-white font-medium" x-text="role"></span>
    </div>
    <div class="flex items-center gap-3">
      {{-- Role Selector --}}
      <div class="relative" @click.away="roleOpen=false">
        <button @click="roleOpen=!roleOpen" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-chain-800 border border-chain-700 text-sm text-chain-300 hover:text-white transition">
          <span x-text="role"></span>
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="roleOpen" x-transition class="absolute right-0 mt-2 w-52 rounded-xl bg-chain-900 border border-chain-700 shadow-xl py-1 z-50">
          <template x-for="r in ['Pemilik RMU','Petani Hulu','Distributor Hilir','Admin Sistem']" :key="r">
            <button @click="role=r; roleOpen=false" class="w-full text-left px-4 py-2.5 text-sm hover:bg-chain-800 transition"
              :class="role===r ? 'text-rice-400 font-medium' : 'text-chain-300'" x-text="r"></button>
          </template>
        </div>
      </div>
      {{-- Profile --}}
      <div class="relative" @click.away="profileOpen=false">
        <button @click="profileOpen=!profileOpen" class="w-9 h-9 rounded-full bg-gradient-to-br from-rice-500 to-rice-700 flex items-center justify-center text-white text-sm font-bold">M</button>
        <div x-show="profileOpen" x-transition class="absolute right-0 mt-2 w-56 rounded-xl bg-chain-900 border border-chain-700 shadow-xl p-4 z-50">
          <p class="text-white font-semibold text-sm">Moh. Rizki Fauzan</p>
          <p class="text-chain-500 text-xs mt-0.5" x-text="role"></p>
          <hr class="border-chain-800 my-3">
          <a href="#" class="text-red-400 text-sm hover:text-red-300 transition">Keluar</a>
        </div>
      </div>
    </div>
  </header>

  {{-- MAIN CONTENT --}}
  <main class="flex-1 p-4 sm:p-6 lg:p-8">

    {{-- Analytics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
      {{-- Card 1 --}}
      <div class="p-5 rounded-2xl bg-chain-900/80 border border-chain-800 hover:border-rice-500/20 transition group">
        <div class="flex items-center justify-between mb-3">
          <span class="text-chain-400 text-sm font-medium">Total Penggilingan</span>
          <div class="w-9 h-9 rounded-xl bg-rice-500/10 flex items-center justify-center">
            <svg class="w-5 h-5 text-rice-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
          </div>
        </div>
        <p class="text-3xl font-extrabold text-white">2,5 <span class="text-lg font-medium text-chain-400">Ton Beras</span></p>
        <div class="flex items-center gap-1 mt-2">
          <span class="text-rice-400 text-xs font-medium">↑ 12.5%</span>
          <span class="text-chain-500 text-xs">dari bulan lalu</span>
        </div>
        {{-- Mini chart --}}
        <div class="flex items-end gap-1 mt-3 h-8">
          <div class="w-full rounded-sm bg-rice-500/20 h-[40%]"></div>
          <div class="w-full rounded-sm bg-rice-500/20 h-[55%]"></div>
          <div class="w-full rounded-sm bg-rice-500/20 h-[35%]"></div>
          <div class="w-full rounded-sm bg-rice-500/20 h-[70%]"></div>
          <div class="w-full rounded-sm bg-rice-500/30 h-[60%]"></div>
          <div class="w-full rounded-sm bg-rice-500/30 h-[80%]"></div>
          <div class="w-full rounded-sm bg-rice-500/40 h-[90%]"></div>
          <div class="w-full rounded-sm bg-rice-500 h-full"></div>
        </div>
      </div>
      {{-- Card 2 --}}
      <div class="p-5 rounded-2xl bg-chain-900/80 border border-chain-800 hover:border-amber-500/20 transition group">
        <div class="flex items-center justify-between mb-3">
          <span class="text-chain-400 text-sm font-medium">Active Batch Tracking</span>
          <div class="w-9 h-9 rounded-xl bg-amber-500/10 flex items-center justify-center">
            <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
          </div>
        </div>
        <p class="text-2xl font-extrabold text-white font-mono">BATCH-2026-005</p>
        <div class="flex items-center gap-2 mt-2">
          <span class="w-2 h-2 rounded-full bg-rice-400 animate-pulse"></span>
          <span class="text-rice-400 text-xs font-medium">On-Chain • Terverifikasi</span>
        </div>
        <div class="mt-3 p-2.5 rounded-lg bg-chain-800/60 text-xs text-chain-400 font-mono">
          Blok: #14,230 • Node: peer0.rmu.madurice.net
        </div>
      </div>
    </div>

    {{-- Role-Specific Form (Pemilik RMU) --}}
    <div x-show="role === 'Pemilik RMU'" x-transition class="mb-8">
      <div class="rounded-2xl bg-chain-900/80 border border-chain-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-chain-800 flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rice-500 to-rice-700 flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
          </div>
          <div>
            <h2 class="text-white font-bold">INPUT DATA PRODUKSI</h2>
            <p class="text-chain-500 text-xs">Channel 2 — Milling (Penggilingan)</p>
          </div>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Grain ID --}}
            <div>
              <label class="block text-chain-400 text-sm font-medium mb-2">Grain ID (Gabah)</label>
              <select x-model="grainId" class="w-full px-4 py-3 rounded-xl bg-chain-800 border border-chain-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-rice-500 focus:border-transparent transition appearance-none">
                <option value="GRN-2026-048">GRN-2026-048 — Rojolele Sumenep</option>
                <option value="GRN-2026-049">GRN-2026-049 — IR64 Pamekasan</option>
                <option value="GRN-2026-050">GRN-2026-050 — Ciherang Bangkalan</option>
              </select>
            </div>
            {{-- Moisture --}}
            <div>
              <label class="block text-chain-400 text-sm font-medium mb-2">Kadar Air (%)</label>
              <input x-model="moisture" type="number" step="0.1" placeholder="Maks. 14.0%"
                class="w-full px-4 py-3 rounded-xl bg-chain-800 border border-chain-700 text-white text-sm placeholder-chain-600 focus:outline-none focus:ring-2 focus:ring-rice-500 focus:border-transparent transition">
            </div>
            {{-- Broken Rate --}}
            <div>
              <label class="block text-chain-400 text-sm font-medium mb-2">Butir Patah (%)</label>
              <input x-model="brokenRate" type="number" step="0.1" placeholder="Maks. 5.0%"
                class="w-full px-4 py-3 rounded-xl bg-chain-800 border border-chain-700 text-white text-sm placeholder-chain-600 focus:outline-none focus:ring-2 focus:ring-rice-500 focus:border-transparent transition">
            </div>
            {{-- Operational Cost --}}
            <div>
              <label class="block text-chain-400 text-sm font-medium mb-2">Biaya Operasional (Rp)</label>
              <div class="relative">
                <input :type="showCost ? 'text' : 'password'" x-model="opCost" placeholder="Data terenkripsi"
                  class="w-full pl-4 pr-12 py-3 rounded-xl bg-chain-800 border border-chain-700 text-white text-sm placeholder-chain-600 focus:outline-none focus:ring-2 focus:ring-rice-500 focus:border-transparent transition font-mono">
                <button @click="showCost=!showCost" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-chain-500 hover:text-rice-400 transition">
                  <svg x-show="!showCost" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                  <svg x-show="showCost" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                </button>
              </div>
              <p class="text-chain-600 text-xs mt-1.5 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Private Data Collection — Hanya visibel untuk Pemilik RMU
              </p>
            </div>
          </div>

          {{-- Submit Button --}}
          <div class="mt-6 flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <button @click="simulateConsensus()" :disabled="consensusLoading"
              class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-gradient-to-r from-rice-600 to-rice-500 hover:from-rice-500 hover:to-rice-400 text-white font-semibold text-sm transition-all shadow-lg shadow-rice-500/25 hover:shadow-rice-500/40 flex items-center justify-center gap-2 disabled:opacity-60 disabled:pointer-events-none">
              <template x-if="!consensusLoading && !formSaved">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                  SIMPAN DAN SIMULASIKAN KONSENSUS BLOCKCHAIN
                </span>
              </template>
              <template x-if="consensusLoading">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
                  Endorsing peers... Konsensus RAFT berjalan
                </span>
              </template>
              <template x-if="formSaved && !consensusLoading">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                  Konsensus Tercapai — Blok Tertulis
                </span>
              </template>
            </button>
            <div x-show="formSaved" x-transition class="text-rice-400 text-xs font-mono">
              ✓ Tx: 0x8f2a...c3b1 committed to Block #14,231
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Other role placeholders --}}
    <div x-show="role === 'Petani Hulu'" x-transition class="p-8 rounded-2xl bg-chain-900/80 border border-chain-800 text-center">
      <div class="w-16 h-16 rounded-2xl bg-rice-500/10 flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-rice-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945"/></svg>
      </div>
      <h3 class="text-white font-bold text-lg mb-2">Form Input Data Panen</h3>
      <p class="text-chain-400 text-sm">Modul Channel 1 — Upstream (Hulu) untuk pencatatan data panen oleh petani di wilayah Madura.</p>
    </div>

    <div x-show="role === 'Distributor Hilir'" x-transition class="p-8 rounded-2xl bg-chain-900/80 border border-chain-800 text-center">
      <div class="w-16 h-16 rounded-2xl bg-amber-500/10 flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
      </div>
      <h3 class="text-white font-bold text-lg mb-2">Manajemen Distribusi & Logistik</h3>
      <p class="text-chain-400 text-sm">Modul Channel 3 — Downstream (Hilir) untuk pencatatan data transit Suramadu dan pengiriman ke pasar retail.</p>
    </div>

    <div x-show="role === 'Admin Sistem'" x-transition class="p-8 rounded-2xl bg-chain-900/80 border border-chain-800 text-center">
      <div class="w-16 h-16 rounded-2xl bg-chain-500/10 flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-chain-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      </div>
      <h3 class="text-white font-bold text-lg mb-2">Panel Administrasi Jaringan</h3>
      <p class="text-chain-400 text-sm">Kelola konfigurasi jaringan Hyperledger Fabric, MSP, dan kebijakan endorsement consensus.</p>
    </div>

  </main>
</div>
</div>
@endsection
