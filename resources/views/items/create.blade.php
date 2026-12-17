
@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-brand text-3xl font-bold tracking-tight text-[#231B15]">
                    Tambah Barang
                </h1>
                <p class="mt-0.5 text-xs text-[#7C7269]">
                    Lengkapi data barang baru untuk katalog
                </p>
            </div>

            <a href="{{ route('items.index') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-[#A85319] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8E4412]">
                &larr; Kembali
            </a>
        </div>

        {{-- Form Card --}}
        <div class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-sm sm:p-8">

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <p class="font-semibold">Periksa kembali data barang:</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('items.store') }}" class="space-y-5">
                @csrf

                {{-- Nama Barang --}}
                <div>
                    <label for="nama_barang" class="block text-xs font-medium text-[#6E645B]">
                        Nama barang
                    </label>
                    <input
                        id="nama_barang"
                        name="nama_barang"
                        type="text"
                        value="{{ old('nama_barang') }}"
                        placeholder="Contoh: Semen Holcim 40 kg"
                        required
                        class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                    >
                </div>

                {{-- Kategori dan Merek --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="kategori" class="block text-xs font-medium text-[#6E645B]">
                            Kategori
                        </label>
                        <input
                            id="kategori"
                            name="kategori"
                            type="text"
                            list="kategori-list"
                            value="{{ old('kategori') }}"
                            placeholder="Pilih atau ketik kategori"
                            required
                            class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                        >
                        <datalist id="kategori-list">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label for="merek" class="block text-xs font-medium text-[#6E645B]">
                            Merek
                        </label>
                        <input
                            id="merek"
                            name="merek"
                            type="text"
                            value="{{ old('merek') }}"
                            placeholder="Contoh: Holcim"
                            class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>

                {{-- Ukuran dan Satuan --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="ukuran" class="block text-xs font-medium text-[#6E645B]">
                            Ukuran / spesifikasi
                        </label>
                        <input
                            id="ukuran"
                            name="ukuran"
                            type="text"
                            value="{{ old('ukuran') }}"
                            placeholder="Contoh: 40 kg per zak"
                            class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="satuan" class="block text-xs font-medium text-[#6E645B]">
                            Satuan
                        </label>
                        <input
                            id="satuan"
                            name="satuan"
                            type="text"
                            value="{{ old('satuan') }}"
                            placeholder="Contoh: zak, batang, kg, dus"
                            required
                            class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>

                {{-- Harga dan Stok --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="harga_jual" class="block text-xs font-medium text-[#6E645B]">
                            Harga jual
                        </label>
                        <input
                            id="harga_jual"
                            name="harga_jual"
                            type="text"
                            value="{{ old('harga_jual') }}"
                            placeholder="Contoh: Rp 64.000"
                            required
                            class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="stok" class="block text-xs font-medium text-[#6E645B]">
                            Stok awal
                        </label>
                        <input
                            id="stok"
                            name="stok"
                            type="number"
                            min="0"
                            value="{{ old('stok', 0) }}"
                            required
                            class="mt-1.5 w-full rounded-xl border border-[#EAE2D7] bg-[#F7F4EF] px-4 py-2.5 text-xs text-[#231B15] focus:border-[#A85319] focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex items-center justify-end gap-3 pt-3">
                    <a href="{{ route('items.index') }}"
                        class="rounded-xl border border-[#E3D9CD] bg-white px-5 py-2 text-xs font-medium text-[#5C534B] hover:bg-[#F7F3EE]">
                        Batal
                    </a>

                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-[#A85319] px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#8E4412]">
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
