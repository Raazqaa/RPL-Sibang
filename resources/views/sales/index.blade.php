@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
    @php
        $badgeColors = [
            'bg-[#F9EFE6] text-[#B85D19]',
            'bg-[#EAF6EE] text-[#2E7D4B]',
            'bg-[#F1ECFA] text-[#6D48B6]',
            'bg-[#EBF3FC] text-[#2B6CB0]',
        ];
    @endphp

    <div class="mx-auto max-w-6xl space-y-5" id="pos-app">
        {{-- Header Halaman --}}
        <div>
            <h1 class="font-brand text-3xl font-bold tracking-tight text-[#231B15]">
                Transaksi Penjualan
            </h1>
            <p class="mt-0.5 text-xs text-[#7C7269]">
                Pilih barang, stok divalidasi otomatis
            </p>
        </div>

        {{-- Banner Sukses --}}
        @if (session('success_banner'))
            <div class="flex items-center gap-2.5 rounded-xl border border-[#A7D3B8] bg-[#E8F5ED] px-4 py-3 text-xs font-medium text-[#1E6339]"
                role="status">
                <span
                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#2E7D4B] text-white">&#10003;</span>
                <span>{{ session('success_banner') }}</span>
            </div>
        @endif

        {{-- Banner Error / Validasi Stok --}}
        @if ($errors->any())
            <div class="flex items-center gap-2.5 rounded-xl border border-[#F0B8B0] bg-[#FDECE9] px-4 py-3 text-xs font-medium text-[#B43222]"
                role="alert">
                <span
                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#C2412D] text-[11px] font-bold text-white">!</span>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- Konten 2 Kolom: Kartu Barang & Panel Keranjang --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Daftar Kartu Barang --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 lg:col-span-8">
                @foreach ($items as $index => $item)
                    @php
                        $badgeStyle = $badgeColors[$index % count($badgeColors)];
                        $initial = strtoupper(mb_substr($item->nama_barang, 0, 1));
                    @endphp
                    <button type="button" onclick="addToCart({{ $item->id_barang }})"
                        class="flex cursor-pointer flex-col items-start rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-4 text-left shadow-[0_6px_20px_rgba(35,27,21,0.03)] transition hover:border-[#A85319]/50 hover:shadow-sm">
                        <span
                            class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold {{ $badgeStyle }}">
                            {{ $initial }}
                        </span>

                        <div class="mt-3 text-xs font-bold leading-snug text-[#231B15]">
                            {{ $item->nama_barang }}
                        </div>

                        <div class="mt-1.5 text-[11px] text-[#7C7269]">
                            {{ $item->formatted_harga }} &middot; sisa {{ $item->stok }} {{ $item->satuan }}
                        </div>
                    </button>
                @endforeach
            </div>

            {{-- Panel Keranjang --}}
            <aside class="lg:col-span-4">
                <form id="checkout-form" method="POST" action="{{ route('sales.store') }}"
                    class="rounded-2xl border border-[#ECE4DA] bg-[#FFFDFB] p-6 shadow-[0_8px_24px_rgba(35,27,21,0.04)]">
                    @csrf

                    <h2 class="font-brand text-lg font-bold text-[#231B15]">Keranjang</h2>

                    <div id="cart-empty" class="py-8 text-center text-xs text-[#9C9288]">
                        Belum ada barang di keranjang.
                    </div>

                    <div id="cart-items" class="mt-4 hidden divide-y divide-[#F2EAE0] text-xs"></div>

                    <div id="cart-hidden-inputs"></div>

                    <div class="mt-5 flex items-baseline justify-between border-t border-[#F2EAE0] pt-4">
                        <span class="text-xs font-semibold text-[#231B15]">Total</span>
                        <span id="cart-total" class="font-brand text-xl font-bold text-[#231B15]">Rp 0</span>
                    </div>

                    <button id="submit-btn" type="submit" disabled
                        class="mt-5 w-full rounded-xl bg-[#EAE2D7] px-4 py-3 text-xs font-semibold text-[#A89E94] transition enabled:cursor-pointer enabled:bg-[#A85319] enabled:text-white enabled:hover:bg-[#8E4412]">
                        Proses Transaksi
                    </button>
                </form>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            const catalogData = @json($catalogJs);

            let cart = {};

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            }

            function addToCart(itemId) {
                const product = catalogData[itemId];
                if (!product) return;

                if (!cart[itemId]) {
                    cart[itemId] = {
                        id_barang: product.id,
                        jumlah: 1,
                    };
                } else {
                    cart[itemId].jumlah += 1;
                }

                renderCart();
            }

            function updateQty(itemId, delta) {
                if (!cart[itemId]) return;
                cart[itemId].jumlah += delta;
                if (cart[itemId].jumlah <= 0) {
                    delete cart[itemId];
                }
                renderCart();
            }

            function renderCart() {
                const entries = Object.values(cart);
                const emptyEl = document.getElementById('cart-empty');
                const itemsEl = document.getElementById('cart-items');
                const hiddenEl = document.getElementById('cart-hidden-inputs');
                const totalEl = document.getElementById('cart-total');
                const submitBtn = document.getElementById('submit-btn');

                hiddenEl.innerHTML = '';

                if (entries.length === 0) {
                    emptyEl.classList.remove('hidden');
                    itemsEl.classList.add('hidden');
                    itemsEl.innerHTML = '';
                    totalEl.textContent = formatRupiah(0);
                    submitBtn.disabled = true;
                    return;
                }

                emptyEl.classList.add('hidden');
                itemsEl.classList.remove('hidden');
                submitBtn.disabled = false;

                let grandTotal = 0;
                let listHtml = '';

                entries.forEach((entry, idx) => {
                    const product = catalogData[entry.id_barang];
                    if (!product) return;

                    const subtotal = product.price * entry.jumlah;
                    grandTotal += subtotal;

                    listHtml += `
                    <div class="flex items-center justify-between gap-2 py-2.5 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <div class="truncate font-medium text-[#231B15]">
                                ${product.name} <span class="text-[#7C7269]">x${entry.jumlah}</span>
                            </div>
                            <div class="mt-1 flex items-center gap-1.5 text-[11px] text-[#7C7269]">
                                <button type="button" onclick="updateQty(${product.id}, -1)" class="h-5 w-5 cursor-pointer rounded border border-[#E3D9CD] bg-[#F7F3EE] font-bold text-[#231B15]">-</button>
                                <button type="button" onclick="updateQty(${product.id}, 1)" class="h-5 w-5 cursor-pointer rounded border border-[#E3D9CD] bg-[#F7F3EE] font-bold text-[#231B15]">+</button>
                            </div>
                        </div>
                        <div class="shrink-0 font-semibold text-[#231B15]">
                            ${formatRupiah(subtotal)}
                        </div>
                    </div>
                `;

                    hiddenEl.innerHTML += `
                    <input type="hidden" name="items[${idx}][id_barang]" value="${entry.id_barang}">
                    <input type="hidden" name="items[${idx}][jumlah]" value="${entry.jumlah}">
                `;
                });

                itemsEl.innerHTML = listHtml;
                totalEl.textContent = formatRupiah(grandTotal);
            }

            renderCart();
        </script>
    @endpush
@endsection
