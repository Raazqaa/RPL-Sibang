
@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="mx-auto max-w-6xl space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-brand text-3xl font-bold text-[#231B15]">
                Data Barang
            </h1>
            <p class="mt-1 text-xs text-[#7C7269]">
                Kelola katalog barang dan persediaan toko.
            </p>
        </div>

        <a href="{{ route('items.create') }}"
           class="rounded-xl bg-[#A85319] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#8E4412]">
            + Tambah Barang
        </a>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success_banner'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success_banner') }}
        </div>
    @endif

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('items.index') }}" class="space-y-4">
        @if ($filter)
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama, merek, atau ukuran..."
            class="w-full max-w-sm rounded-xl border border-[#E6DDD2] bg-white px-4 py-3 text-sm focus:border-[#A85319] focus:outline-none"
        >

        <button type="submit"
                class="rounded-xl bg-[#231B15] px-4 py-3 text-xs font-semibold text-white">
            Cari Barang
        </button>

        {{-- Filter kategori --}}
        <div class="flex flex-wrap gap-2">
            @foreach ($categories as $category)
                @php
                    $params = array_filter([
                        'kategori' => $category === 'Semua' ? null : $category,
                        'search' => $search ?: null,
                        'filter' => $filter,
                    ]);
                @endphp

                <a href="{{ route('items.index', $params) }}"
                   class="rounded-full px-4 py-2 text-xs font-medium
                   {{ $selectedCategory === $category
                        ? 'bg-[#A85319] text-white'
                        : 'border border-[#E6DDD2] bg-white text-[#5C534B]' }}">
                    {{ $category }}
                </a>
            @endforeach
        </div>
    </form>

    {{-- Tabel barang --}}
    <div class="overflow-x-auto rounded-2xl border border-[#ECE4DA] bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-[#F7F3EE] text-xs text-[#7C7269]">
                <tr>
                    <th class="px-5 py-4">Nama Barang</th>
                    <th class="px-5 py-4">Kategori</th>
                    <th class="px-5 py-4">Merek</th>
                    <th class="px-5 py-4">Harga</th>
                    <th class="px-5 py-4">Stok</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#F1EAE1]">
                @forelse ($items as $item)
                    <tr class="hover:bg-[#FCF9F5]">
                        <td class="px-5 py-4 font-semibold text-[#231B15]">
                            {{ $item->nama_barang }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $item->kategori }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $item->merek ?? '-' }}
                        </td>

                        <td class="px-5 py-4 font-medium">
                            {{ $item->formatted_harga }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $item->stok <= 12
                                    ? 'bg-red-100 text-red-700'
                                    : 'bg-green-100 text-green-700' }}">
                                {{ $item->stok_label }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
