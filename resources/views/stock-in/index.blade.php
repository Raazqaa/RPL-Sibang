@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')
    @php
        $defaultBarangId = old(
            'id_barang',
            $items->firstWhere('nama_barang', 'Semen Tiga Roda 50 kg')?->id_barang ?? $items->first()?->id_barang,
        );
    @endphp

    <div class="mx-auto max-w-6xl space-y-5">
        {{-- Header Halaman --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-brand text-3xl font-bold tracking-tight text-[#231B15]">
                    Barang Masuk
                </h1>
                <p class="mt-0.5 text-xs text-[#7C7269]">
                    Catat penerimaan barang dari pemasok
                </p>
            </div>

            <button type="button" onclick="window.print()"
                class="cursor-pointer rounded-xl bg-[#A85319] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8E4412]">
                Cetak Bukti
            </button>
        </div>

        {{-- Banner Konfirmasi --}}
        @if (session('success_banner'))
            <div class="flex items-center gap-2.5 rounded-xl border border-[#A7D3B8] bg-[#E8F5ED] px-4 py-3 text-xs font-medium text-[#1E6339]"
                role="status">
                <span
                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#2E7D4B] text-white">&#10003;</span>
                <span>{{ session('success_banner') }}</span>
            </div>
        @endif

        {{-- Pesan Error Validasi --}}
        @if ($errors->any())
            <div class="rounded-xl border border-[#F0B8B0] bg-[#FDECE9] px-4 py-3 text-xs text-[#B43222]" role="alert">
                <p class="font-semibold">Periksa kembali data barang masuk:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Grid 2 Kolom: Form Catat Barang Masuk & Riwayat Barang Masuk --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Panel Kiri: Form Pencatatan --}}
            <section class="lg:col-span-5">
                <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-[0_8px_24px_rgba(35,27,21,0.03)]">
                    <h2 class="font-brand text-lg font-bold text-[#231B15]">
                        Catat barang masuk
                    </h2>

                    <form id="stock-in-form" method="POST" action="{{ route('stock-in.store') }}" class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="id_barang" class="block text-xs font-medium text-[#6E645B]">
                                Barang
                            </label>
                            <select id="id_barang" name="id_barang" required
                                class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-3.5 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none">
                                @foreach ($items as $item)
                                    <option value="{{ $item->id_barang }}" @selected((int) $defaultBarangId === (int) $item->id_barang)>
                                        {{ $item->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="jumlah" class="block text-xs font-medium text-[#6E645B]">
                                Jumlah
                            </label>
                            <input id="jumlah" name="jumlah" type="number" min="1"
                                value="{{ old('jumlah', 40) }}" required
                                class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-3.5 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label for="tanggal" class="block text-xs font-medium text-[#6E645B]">
                                Tanggal
                            </label>
                            <input id="tanggal" name="tanggal" type="date"
                                value="{{ old('tanggal', now()->toDateString()) }}" required
                                class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-3.5 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label for="supplier" class="block text-xs font-medium text-[#6E645B]">
                                Supplier
                            </label>
                            <input id="supplier" name="supplier" type="text"
                                value="{{ old('supplier', 'UD Sumber Makmur') }}" placeholder="Contoh: UD Sumber Makmur"
                                required
                                class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-3.5 py-2.5 text-xs text-[#231B15] placeholder-[#A3998F] focus:border-[#A85319] focus:bg-white focus:outline-none">
                        </div>

                        <button type="submit"
                            class="mt-2 w-full cursor-pointer rounded-xl bg-[#A85319] px-4 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8E4412]">
                            Simpan &amp; Tambah Stok
                        </button>
                    </form>
                </div>
            </section>

            {{-- Panel Kanan: Riwayat Barang Masuk atau Empty State --}}
            <section class="lg:col-span-7">
                <div
                    class="h-full rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-[0_8px_24px_rgba(35,27,21,0.03)]">
                    @if ($riwayatMasuk->isEmpty())
                        {{-- Empty State: Riwayat Kosong --}}
                        <div class="flex min-h-85 flex-col items-center justify-center px-4 py-8 text-center">
                            <svg class="h-14 w-14 text-[#E5B88B]" viewBox="0 0 64 64" fill="none"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect x="14" y="22" width="36" height="28" rx="4" fill="#F8E7D6"
                                    stroke="#C67D3B" stroke-width="2" />
                                <path d="M14 28H50" stroke="#C67D3B" stroke-width="2" />
                                <path d="M27 34H37" stroke="#C67D3B" stroke-width="2" stroke-linecap="round" />
                                <path d="M48 11V17M45 14H51" stroke="#D9934E" stroke-width="2" stroke-linecap="round" />
                            </svg>

                            <h2 class="mt-4 font-brand text-lg font-bold text-[#231B15]">
                                Belum ada barang masuk
                            </h2>
                            <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-[#7C7269]">
                                Riwayat penerimaan barang dari pemasok akan muncul di sini setelah kamu mencatat yang
                                pertama.
                            </p>

                            <button type="button" onclick="document.getElementById('jumlah').focus()"
                                class="mt-5 cursor-pointer rounded-xl bg-[#A85319] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8E4412]">
                                Catat barang masuk pertama
                            </button>
                        </div>
                    @else
                        <h2 class="font-brand text-lg font-bold text-[#231B15]">
                            Riwayat barang masuk
                        </h2>

                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full border-collapse text-left">
                                <thead>
                                    <tr
                                        class="border-b border-[#F1EAE1] text-[10px] font-semibold tracking-wider text-[#9C9288] uppercase">
                                        <th class="py-3 pr-3">Barang</th>
                                        <th class="px-3 py-3">Supplier</th>
                                        <th class="px-3 py-3">Tanggal</th>
                                        <th class="py-3 pl-3 text-right">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F4EDE4] text-xs">
                                    @foreach ($riwayatMasuk as $trx)
                                        @php
                                            $detail = $trx->details->first();
                                            $barang = $detail?->barang;
                                            $qty = $detail?->jumlah ?? 0;
                                            $satuanLabel = $barang?->satuan ?? 'unit';
                                            $tglLabel = $trx->tanggal?->locale('id')->translatedFormat('j M') ?? '-';
                                        @endphp
                                        <tr class="hover:bg-[#FCF9F5]">
                                            <td class="py-3.5 pr-3 font-semibold text-[#231B15]">
                                                {{ $barang?->nama_barang ?? 'Barang' }}
                                            </td>
                                            <td class="px-3 py-3.5 text-[#6E645B]">
                                                {{ $trx->supplier ?? '-' }}
                                            </td>
                                            <td class="px-3 py-3.5 text-[#6E645B]">
                                                {{ $tglLabel }}
                                            </td>
                                            <td class="py-3.5 pl-3 text-right">
                                                <span
                                                    class="inline-flex items-center rounded-full bg-[#E8F5ED] px-2.5 py-0.5 text-[11px] font-semibold text-[#2E7D4B]">
                                                    +{{ $qty }} {{ $satuanLabel }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
@endsection
