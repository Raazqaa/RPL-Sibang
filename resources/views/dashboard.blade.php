
@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')

<div class="mx-auto max-w-6xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-brand text-3xl font-bold tracking-tight text-[#231B15]">
                TB Muhammad
            </h1>

            <p class="mt-0.5 text-xs text-[#7C7269]">
                Ringkasan hari ini &middot; {{ $formattedDate }}
            </p>
        </div>

        <a
            href="{{ \Illuminate\Support\Facades\Route::has('reports.index') ? route('reports.index') : '#laporan' }}"
            class="inline-flex items-center rounded-xl bg-[#A85319] px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-[#8E4412]"
        >
            Cetak Laporan
        </a>
    </div>

    {{-- Banner Kondisi Toko --}}
    <section class="relative overflow-hidden rounded-2xl bg-linear-to-r from-[#A85319] via-[#B45D1E] to-[#984A14] px-6 py-5 text-white shadow-sm">

        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-white/85">
                    Kondisi toko hari ini
                </p>

                <h2 class="mt-1 font-brand text-2xl font-bold sm:text-3xl">
                    Stok sehat, {{ $incomingItemsCount }} barang masuk.
                </h2>

                <p class="mt-1 text-xs text-white/85">
                    {{ $lowStockCount }} barang perlu restock segera
                </p>
            </div>

            <a
                href="{{ \Illuminate\Support\Facades\Route::has('items.index') ? route('items.index', ['filter' => 'low_stock']) : '#stok-menipis' }}"
                class="inline-flex items-center rounded-xl bg-white px-4 py-2 text-xs font-semibold text-[#A85319] shadow-sm hover:bg-[#FFF8F2]"
            >
                Lihat stok menipis
            </a>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Penjualan --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-sm">
            <p class="text-xs font-medium text-[#7C7269]">
                Penjualan hari ini
            </p>

            <p class="mt-2 font-brand text-2xl font-bold text-[#231B15]">
                {{ $salesTodayLabel }}
            </p>

            <p class="mt-2 text-xs font-medium text-[#2E7D4B]">
                &#9650; {{ $salesGrowthPercent }}% dari kemarin
            </p>
        </div>

        {{-- Barang Masuk --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-sm">
            <p class="text-xs font-medium text-[#7C7269]">
                Barang masuk
            </p>

            <p class="mt-2 font-brand text-2xl font-bold text-[#231B15]">
                {{ $incomingItemsCount }} item
            </p>

            <p class="mt-2 text-xs font-medium text-[#2E7D4B]">
                {{ $suppliersCount }} pemasok
            </p>
        </div>

        {{-- SKU Aktif --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-sm">
            <p class="text-xs font-medium text-[#7C7269]">
                Total SKU aktif
            </p>

            <p class="mt-2 font-brand text-2xl font-bold text-[#231B15]">
                {{ number_format($activeSkuCount, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-[#8C8278]">
                {{ $categoriesCount }} kategori
            </p>
        </div>

        {{-- Stok Menipis --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-5 shadow-sm">
            <p class="text-xs font-medium text-[#7C7269]">
                Stok menipis
            </p>

            <p class="mt-2 font-brand text-2xl font-bold text-[#231B15]">
                {{ $lowStockCount }}
            </p>

            <p class="mt-2 text-xs font-medium text-[#C2412D]">
                Perlu restock
            </p>
        </div>

    </section>

    {{-- Grafik dan Perhatian --}}
    <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">

        {{-- Grafik Penjualan --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-sm lg:col-span-7">

            <h3 class="font-brand text-lg font-bold text-[#231B15]">
                Penjualan 7 hari terakhir
            </h3>

            <div class="mt-6 flex h-52 items-end justify-between gap-3 px-1">

                @foreach ($weeklySales as $bar)
                    <div class="flex flex-1 flex-col items-center gap-2.5">

                        <div
                            style="height: {{ $bar['value'] }}%;"
                            class="w-full max-w-13.5 rounded-t-xl transition-all
                            {{ $bar['active']
                                ? 'bg-[#A85319]'
                                : 'bg-[#F0E5DA] hover:bg-[#E5D4C3]' }}"
                        ></div>

                        <span class="text-xs {{ $bar['active'] ? 'font-semibold text-[#231B15]' : 'text-[#8C8278]' }}">
                            {{ $bar['day'] }}
                        </span>

                    </div>
                @endforeach

            </div>
        </div>

        {{-- Barang Perlu Perhatian --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-sm lg:col-span-5">

            <h3 class="font-brand text-lg font-bold text-[#231B15]">
                Perlu perhatian
            </h3>

            <ul class="mt-4 divide-y divide-[#F0E9E1]">

                @foreach ($attentionItems as $item)
                    <li class="flex items-center justify-between gap-3 py-3.5 text-sm first:pt-1 last:pb-0">

                        <span class="font-medium text-[#2E251E]">
                            {{ $item['name'] }}
                        </span>

                        <span class="shrink-0 text-xs font-semibold text-[#C2412D]">
                            {{ $item['stock_label'] }}
                        </span>

                    </li>
                @endforeach

            </ul>
        </div>

    </section>

</div>

@endsection
