@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    @php
        $hasData = $movements->isNotEmpty();
    @endphp

    <div class="mx-auto max-w-6xl space-y-5">
        {{-- Header Halaman --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-brand text-3xl font-bold tracking-tight text-[#231B15]">
                    Laporan
                </h1>
                <p class="mt-0.5 text-xs text-[#7C7269]">
                    Ringkasan persediaan dan transaksi periode
                </p>
            </div>

            <button type="button" onclick="openConfirmModal()"
                class="cursor-pointer rounded-xl bg-[#A85319] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8E4412]">
                Cetak Laporan
            </button>
        </div>

        {{-- Bar Filter Periode, Kategori, dan Arus --}}
        <form id="filter-form" method="GET" action="{{ route('reports.index') }}"
            class="flex flex-wrap items-center gap-2.5">
            <div
                class="inline-flex items-center gap-1.5 rounded-full border border-[#E7C9AE] bg-[#FBF2E8] px-3.5 py-1.5 text-xs font-medium text-[#9E5018]">
                <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                    onchange="this.form.submit()"
                    class="bg-transparent text-xs font-medium text-[#9E5018] focus:outline-none">
                <span>&ndash;</span>
                <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                    onchange="this.form.submit()"
                    class="bg-transparent text-xs font-medium text-[#9E5018] focus:outline-none">
            </div>

            <select name="kategori" onchange="this.form.submit()"
                class="cursor-pointer rounded-full border border-[#E8DFD4] bg-[#FFFDFB] px-3.5 py-1.5 text-xs font-medium text-[#5C534B] focus:border-[#A85319] focus:outline-none">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($selectedCategory === $cat)>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>

            <select name="arus" onchange="this.form.submit()"
                class="cursor-pointer rounded-full border border-[#E8DFD4] bg-[#FFFDFB] px-3.5 py-1.5 text-xs font-medium text-[#5C534B] focus:border-[#A85319] focus:outline-none">
                <option value="all" @selected($arus === 'all')>Masuk &amp; Keluar</option>
                <option value="masuk" @selected($arus === 'masuk')>Masuk saja</option>
                <option value="keluar" @selected($arus === 'keluar')>Keluar saja</option>
            </select>
        </form>

        {{-- 3 Kartu Ringkasan Keuangan --}}
        <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div
                class="relative overflow-hidden rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-[0_6px_20px_rgba(35,27,21,0.03)]">
                <div class="pointer-events-none absolute -top-8 -right-8 h-24 w-24 rounded-full bg-[#F4EAE0]"></div>
                <p class="relative z-10 text-xs font-medium text-[#7C7269]">Total penjualan</p>
                <p class="relative z-10 mt-2 font-brand text-2xl font-bold text-[#231B15]">
                    {{ $totalPenjualanLabel }}
                </p>
                @if ($hasData)
                    <p class="relative z-10 mt-2 text-xs font-medium text-[#2E7D4B]">
                        &#9650; 8% dari Oktober
                    </p>
                @else
                    <p class="relative z-10 mt-2 text-xs text-[#9C9288]">Belum ada data</p>
                @endif
            </div>

            <div
                class="relative overflow-hidden rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-[0_6px_20px_rgba(35,27,21,0.03)]">
                <div class="pointer-events-none absolute -top-8 -right-8 h-24 w-24 rounded-full bg-[#F4EAE0]"></div>
                <p class="relative z-10 text-xs font-medium text-[#7C7269]">Pengeluaran operasional</p>
                <p class="relative z-10 mt-2 font-brand text-2xl font-bold text-[#231B15]">
                    {{ $pengeluaranLabel }}
                </p>
                @if ($hasData)
                    <p class="relative z-10 mt-2 text-xs text-[#8C8278]">Termasuk restock</p>
                @else
                    <p class="relative z-10 mt-2 text-xs text-[#9C9288]">Belum ada data</p>
                @endif
            </div>

            <div
                class="relative overflow-hidden rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-[0_6px_20px_rgba(35,27,21,0.03)]">
                <div class="pointer-events-none absolute -top-8 -right-8 h-24 w-24 rounded-full bg-[#F4EAE0]"></div>
                <p class="relative z-10 text-xs font-medium text-[#7C7269]">Laba kotor</p>
                <p class="relative z-10 mt-2 font-brand text-2xl font-bold text-[#231B15]">
                    {{ $labaKotorLabel }}
                </p>
                @if ($hasData)
                    <p class="relative z-10 mt-2 text-xs font-medium text-[#2E7D4B]">
                        &#9650; 5% dari Oktober
                    </p>
                @else
                    <p class="relative z-10 mt-2 text-xs text-[#9C9288]">Belum ada data</p>
                @endif
            </div>
        </section>

        {{-- Riwayat Pergerakan Barang atau Empty State --}}
        @if ($hasData)
            <section
                class="overflow-hidden rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-[0_8px_24px_rgba(35,27,21,0.03)]">
                <h2 class="font-brand text-lg font-bold text-[#231B15]">
                    Riwayat pergerakan barang
                </h2>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr
                                class="border-b border-[#F1EAE1] text-[10px] font-semibold tracking-wider text-[#9C9288] uppercase">
                                <th class="py-3 pr-3">Barang</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-3 py-3">Jenis</th>
                                <th class="py-3 pl-3 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F4EDE4] text-xs">
                            @foreach ($movements as $row)
                                @php
                                    $isMasuk = $row['jenis'] === 'Masuk';
                                @endphp
                                <tr class="hover:bg-[#FCF9F5]">
                                    <td class="py-3.5 pr-3 font-semibold text-[#231B15]">
                                        {{ $row['barang'] }}
                                    </td>
                                    <td class="px-3 py-3.5 text-[#6E645B]">
                                        {{ $row['tanggal_label'] }}
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isMasuk ? 'bg-[#E8F5ED] text-[#2E7D4B]' : 'bg-[#FDECE8] text-[#C2412D]' }}">
                                            {{ $row['jenis'] }}
                                        </span>
                                    </td>
                                    <td
                                        class="py-3.5 pl-3 text-right font-semibold {{ $isMasuk ? 'text-[#2E7D4B]' : 'text-[#C2412D]' }}">
                                        {{ $row['jumlah_label'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            <section
                class="flex min-h-70 flex-col items-center justify-center rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] px-6 py-12 text-center shadow-[0_8px_24px_rgba(35,27,21,0.03)]">
                <svg class="h-14 w-14 text-[#E5B88B]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                    <rect x="14" y="22" width="36" height="28" rx="4" fill="#F8E7D6" stroke="#C67D3B"
                        stroke-width="2" />
                    <path d="M14 28H50" stroke="#C67D3B" stroke-width="2" />
                    <path d="M27 34H37" stroke="#C67D3B" stroke-width="2" stroke-linecap="round" />
                    <path d="M48 11V17M45 14H51" stroke="#D9934E" stroke-width="2" stroke-linecap="round" />
                </svg>

                <h2 class="mt-4 font-brand text-lg font-bold text-[#231B15]">
                    Belum ada transaksi pada periode ini
                </h2>
                <p class="mt-1.5 max-w-sm text-xs leading-relaxed text-[#7C7269]">
                    Coba ubah periode atau catat penjualan dan barang masuk agar laporan terisi.
                </p>

                <button type="button" onclick="document.getElementById('start_date').focus()"
                    class="mt-5 cursor-pointer rounded-xl bg-[#A85319] px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8E4412]">
                    Ubah periode
                </button>
            </section>
        @endif
    </div>

    {{-- Modal Konfirmasi Cetak Laporan --}}
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4" role="dialog"
        aria-modal="true">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h3 class="font-brand text-xl font-bold text-[#231B15]">Cetak laporan</h3>
            <p class="mt-2 text-xs leading-relaxed text-[#6E645B]">
                Periode {{ $periodLabel }} &middot; {{ $arusLabel }}. Laporan berisi ringkasan penjualan dan
                {{ $movements->count() }} pergerakan barang.
            </p>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeConfirmModal()"
                    class="cursor-pointer rounded-xl border border-[#E3D9CD] bg-white px-4 py-2 text-xs font-medium text-[#5C534B] hover:bg-[#F7F3EE]">
                    Batal
                </button>
                <a href="{{ route('reports.print', request()->query()) }}"
                    class="inline-flex items-center rounded-xl bg-[#A85319] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#8E4412]">
                    Cetak sekarang
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function openConfirmModal() {
                const modal = document.getElementById('confirm-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeConfirmModal() {
                const modal = document.getElementById('confirm-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        </script>
    @endpush
@endsection
