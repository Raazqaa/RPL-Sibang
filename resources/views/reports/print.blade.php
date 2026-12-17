<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Cetak (A4) - Laporan SIBANG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-brand {
            font-family: 'Newsreader', serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #FFFFFF !important;
            }

            #a4-sheet {
                box-shadow: none !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#EFEAE3] text-[#231B15]">
    {{-- Toolbar Atas --}}
    <header
        class="no-print sticky top-0 z-30 flex flex-wrap items-center justify-between gap-3 border-b border-[#E3D9CD] bg-[#F7F3EE] px-6 py-3">
        <div class="rounded-lg border border-[#E3D9CD] bg-white px-3 py-1.5 text-xs font-medium text-[#5C534B]">
            Pratinjau Cetak (A4)
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#A85319] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#8E4412]">
                <span>Cetak / Print (PDF / Printer)</span>
            </button>

            <button type="button" onclick="toggleModal('download-modal', true)"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-[#DDD2C5] bg-white px-3.5 py-1.5 text-xs font-medium text-[#231B15] hover:bg-[#FCF9F5]">
                <span>Unduh PDF</span>
            </button>

            <button type="button" onclick="toggleModal('paper-modal', true)"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-[#DDD2C5] bg-white px-3.5 py-1.5 text-xs font-medium text-[#231B15] hover:bg-[#FCF9F5]">
                <span id="paper-toolbar-label">Pengaturan Kertas (A4, Potret)</span>
            </button>

            <a href="{{ route('reports.index', request()->query()) }}"
                class="inline-flex items-center gap-1 rounded-lg border border-[#DDD2C5] bg-white px-3 py-1.5 text-xs font-medium text-[#5C534B] hover:bg-[#FCF9F5]">
                <span>&times; Tutup</span>
            </a>
        </div>
    </header>

    {{-- Area Kertas A4 --}}
    <main class="px-4 py-8">
        <div class="text-center text-[10px] font-semibold tracking-widest text-[#9C9288] uppercase">
            HASIL CETAK &ndash; LAPORAN PERSEDIAAN &amp; TRANSAKSI
        </div>

        <article id="a4-sheet" class="mx-auto mt-3 max-w-180 rounded-md bg-white p-8 shadow-lg sm:p-10">
            {{-- Kop Dokumen --}}
            <div id="doc-kop" class="flex items-start justify-between border-b border-[#EFE8DF] pb-5">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1B3664] text-sm font-bold text-white">
                        S
                    </div>
                    <div>
                        <div class="text-sm font-bold tracking-wide text-[#1A2438]">SIBANG</div>
                        <div class="text-[9px] tracking-wider text-[#8C8278] uppercase">
                            TB MUHAMMAD &middot; PERSEDIAAN &amp; ADMINISTRASI
                        </div>
                    </div>
                </div>

                <div class="text-right text-[10px] leading-relaxed text-[#7C7269]">
                    <div class="font-semibold tracking-wider text-[#9C9288] uppercase">DOKUMEN RESMI</div>
                    <div>No. Dok: {{ $docNumber }}</div>
                    <div>Tanggal Cetak: {{ $printedAt }}</div>
                </div>
            </div>

            {{-- Judul & Metadata Laporan --}}
            <div class="mt-6">
                <h1 class="font-brand text-xl font-bold tracking-wide text-[#231B15] uppercase">
                    LAPORAN PERSEDIAAN &amp; TRANSAKSI
                </h1>
                <p class="mt-1 text-[11px] text-[#7C7269]">
                    Periode: {{ $periodLabel }} &vert; Kategori: {{ $selectedCategory }} &vert; Arus:
                    {{ $arusLabel }}
                </p>
            </div>

            {{-- 3 Kartu Ringkasan --}}
            <div class="mt-5 grid grid-cols-3 gap-3">
                <div class="rounded-lg border border-[#F1E8DD] bg-[#FCF8F3] p-3.5">
                    <div class="text-[10px] text-[#7C7269]">Total penjualan</div>
                    <div class="mt-1 font-brand text-base font-bold text-[#231B15]">{{ $totalPenjualanLabel }}</div>
                    <div class="mt-1 text-[10px] font-medium text-[#2E7D4B]">&#9650; 8% dari Oktober</div>
                </div>

                <div class="rounded-lg border border-[#F1E8DD] bg-[#FCF8F3] p-3.5">
                    <div class="text-[10px] text-[#7C7269]">Pengeluaran operasional</div>
                    <div class="mt-1 font-brand text-base font-bold text-[#231B15]">{{ $pengeluaranLabel }}</div>
                    <div class="mt-1 text-[10px] text-[#8C8278]">Termasuk restock</div>
                </div>

                <div class="rounded-lg border border-[#F1E8DD] bg-[#FCF8F3] p-3.5">
                    <div class="text-[10px] text-[#7C7269]">Laba kotor</div>
                    <div class="mt-1 font-brand text-base font-bold text-[#231B15]">{{ $labaKotorLabel }}</div>
                    <div class="mt-1 text-[10px] font-medium text-[#2E7D4B]">&#9650; 5% dari Oktober</div>
                </div>
            </div>

            {{-- Tabel Riwayat Pergerakan Barang --}}
            <div class="mt-6">
                <div class="text-[10px] font-semibold tracking-wider text-[#6E645B] uppercase">
                    RIWAYAT PERGERAKAN BARANG
                </div>

                <table class="mt-2.5 w-full border-collapse text-left text-[11px]">
                    <thead>
                        <tr
                            class="border-b border-[#EFE8DF] text-[9px] font-semibold tracking-wider text-[#9C9288] uppercase">
                            <th class="py-2 pr-2">BARANG</th>
                            <th class="px-2 py-2">TANGGAL</th>
                            <th class="px-2 py-2">JENIS</th>
                            <th class="py-2 pl-2 text-right">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6F1EA]">
                        @foreach ($movements as $row)
                            @php $isMasuk = $row['jenis'] === 'Masuk'; @endphp
                            <tr>
                                <td class="py-2.5 pr-2 font-medium text-[#231B15]">{{ $row['barang'] }}</td>
                                <td class="px-2 py-2.5 text-[#7C7269]">{{ $row['tanggal_label'] }}</td>
                                <td class="px-2 py-2.5">
                                    <span
                                        class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isMasuk ? 'bg-[#E8F5ED] text-[#2E7D4B]' : 'bg-[#FDECE8] text-[#C2412D]' }}">
                                        {{ $row['jenis'] }}
                                    </span>
                                </td>
                                <td
                                    class="py-2.5 pl-2 text-right font-semibold {{ $isMasuk ? 'text-[#2E7D4B]' : 'text-[#C2412D]' }}">
                                    {{ $row['jumlah_label'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3 border-t border-[#F4EFE8] pt-2.5 text-[10px] text-[#8C8278]">
                    Total: {{ $movements->count() }} transaksi &bull; Pergerakan masuk: +{{ $incomingQtyTotal }} item
                    &bull; Pergerakan keluar: -{{ $outgoingQtyTotal }} item
                </div>
            </div>

            {{-- Bagian Pengesahan & Footer --}}
            <div class="mt-8 flex items-end justify-between gap-4 pt-4">
                <div>
                    <div class="text-[10px] text-[#7C7269]">Dicetak oleh:</div>
                    <div class="mt-0.5 text-xs font-semibold text-[#231B15]">{{ $ownerName }}</div>
                    <div class="text-[10px] text-[#8C8278]">(Owner)</div>

                    <div id="owner-stamp" class="mt-3 inline-flex items-center gap-2">
                        <span class="font-brand text-lg italic text-[#384A7A]">Muhamad N.</span>
                        <span
                            class="rounded-full border border-[#5B73A8] px-2.5 py-0.5 text-[9px] font-semibold tracking-wider text-[#384A7A] uppercase">
                            TERVALIDASI
                        </span>
                    </div>
                </div>

                <div id="doc-footer" class="text-[10px] text-[#9C9288]">
                    Sistem Informasi SIBANG &mdash; TB Muhammad
                </div>
            </div>
        </article>
    </main>

    {{-- Modal Unduh Laporan --}}
    <div id="download-modal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/35 p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <h2 class="font-brand text-lg font-bold text-[#231B15]">Unduh Laporan</h2>
                <button type="button" onclick="toggleModal('download-modal', false)"
                    class="cursor-pointer text-sm text-[#8C8278]">&times;</button>
            </div>

            <div class="mt-4 space-y-2.5 text-xs">
                <label
                    class="flex cursor-pointer items-center justify-between rounded-xl border border-[#A85319]/40 bg-[#FCF8F3] p-3">
                    <span class="flex items-center gap-2.5 font-semibold text-[#231B15]">
                        <input type="radio" name="download_format" value="pdf" checked class="accent-[#A85319]">
                        Dokumen PDF (.pdf)
                    </span>
                    <span class="text-[11px] font-medium text-[#A85319]">Rekomendasi</span>
                </label>

                <label
                    class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#ECE4DA] p-3 text-[#231B15]">
                    <input type="radio" name="download_format" value="png" class="accent-[#A85319]">
                    Gambar Resolusi Tinggi (.png)
                </label>

                <label
                    class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#ECE4DA] p-3 text-[#231B15]">
                    <input type="radio" name="download_format" value="xlsx" class="accent-[#A85319]">
                    Data Mentah (.xlsx / Spreadsheet)
                </label>
            </div>

            <label
                class="mt-4 flex cursor-pointer items-center gap-2 border-t border-[#F1EAE1] pt-3.5 text-xs text-[#231B15]">
                <input id="include-stamp" type="checkbox" checked onchange="toggleStamp()"
                    class="rounded accent-[#A85319]">
                Sertakan tanda tangan &amp; stempel owner
            </label>

            <button type="button" onclick="triggerDownload()"
                class="mt-4 w-full cursor-pointer rounded-xl bg-[#A85319] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#8E4412]">
                Unduh Sekarang
            </button>
        </div>
    </div>

    {{-- Modal Pengaturan Kertas --}}
    <div id="paper-modal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/35 p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <h2 class="font-brand text-lg font-bold text-[#231B15]">Pengaturan Kertas</h2>

            <div class="mt-4 space-y-3.5 text-xs">
                <div>
                    <label class="block font-medium text-[#6E645B]">Ukuran Kertas</label>
                    <select id="paper-size"
                        class="mt-1 w-full rounded-xl border border-[#E3D9CD] bg-[#F7F4EF] px-3 py-2 text-xs text-[#231B15]">
                        <option value="A4">A4 (210 &times; 297 mm)</option>
                        <option value="Letter">Letter (216 &times; 279 mm)</option>
                        <option value="F4">F4 (215 &times; 330 mm)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-[#6E645B]">Orientasi</label>
                    <div class="mt-1 grid grid-cols-2 gap-2">
                        <button type="button" onclick="setOrientation('Potret')" id="btn-potret"
                            class="cursor-pointer rounded-xl border border-[#A85319] bg-[#FCF8F3] py-2 font-semibold text-[#A85319]">
                            Potret
                        </button>
                        <button type="button" onclick="setOrientation('Lanskap')" id="btn-lanskap"
                            class="cursor-pointer rounded-xl border border-[#E3D9CD] bg-white py-2 text-[#6E645B]">
                            Lanskap
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-[#6E645B]">Margin</label>
                    <select id="paper-margin"
                        class="mt-1 w-full rounded-xl border border-[#E3D9CD] bg-[#F7F4EF] px-3 py-2 text-xs text-[#231B15]">
                        <option value="20">Normal (20 mm)</option>
                        <option value="10">Sempit (10 mm)</option>
                        <option value="25">Lebar (25 mm)</option>
                    </select>
                </div>

                <label class="flex cursor-pointer items-center gap-2 pt-1 text-xs text-[#231B15]">
                    <input id="include-kop-footer" type="checkbox" checked class="rounded accent-[#A85319]">
                    Sertakan Kop &amp; Footer Laporan
                </label>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-2.5">
                <button type="button" onclick="applyPaperSettings()"
                    class="cursor-pointer rounded-xl bg-[#A85319] px-4 py-2 text-xs font-semibold text-white hover:bg-[#8E4412]">
                    Terapkan
                </button>
                <button type="button" onclick="toggleModal('paper-modal', false)"
                    class="cursor-pointer rounded-xl border border-[#E3D9CD] bg-white px-4 py-2 text-xs font-medium text-[#5C534B] hover:bg-[#F7F3EE]">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        let selectedOrientation = 'Potret';

        function toggleModal(id, show) {
            const el = document.getElementById(id);
            el.classList.toggle('hidden', !show);
            el.classList.toggle('flex', show);
        }

        function toggleStamp() {
            const checked = document.getElementById('include-stamp').checked;
            document.getElementById('owner-stamp').classList.toggle('hidden', !checked);
        }

        function setOrientation(ori) {
            selectedOrientation = ori;
            const potret = document.getElementById('btn-potret');
            const lanskap = document.getElementById('btn-lanskap');

            if (ori === 'Potret') {
                potret.className =
                    'cursor-pointer rounded-xl border border-[#A85319] bg-[#FCF8F3] py-2 font-semibold text-[#A85319]';
                lanskap.className = 'cursor-pointer rounded-xl border border-[#E3D9CD] bg-white py-2 text-[#6E645B]';
            } else {
                lanskap.className =
                    'cursor-pointer rounded-xl border border-[#A85319] bg-[#FCF8F3] py-2 font-semibold text-[#A85319]';
                potret.className = 'cursor-pointer rounded-xl border border-[#E3D9CD] bg-white py-2 text-[#6E645B]';
            }
        }

        function applyPaperSettings() {
            const size = document.getElementById('paper-size').value;
            const marginMm = document.getElementById('paper-margin').value;
            const showKopFooter = document.getElementById('include-kop-footer').checked;

            const sheet = document.getElementById('a4-sheet');
            sheet.style.maxWidth = selectedOrientation === 'Lanskap' ? '920px' : '720px';
            sheet.style.padding = Math.max(24, Number(marginMm) * 1.4) + 'px';

            document.getElementById('doc-kop').classList.toggle('hidden', !showKopFooter);
            document.getElementById('doc-footer').classList.toggle('hidden', !showKopFooter);
            document.getElementById('paper-toolbar-label').textContent =
                `Pengaturan Kertas (${size}, ${selectedOrientation})`;

            toggleModal('paper-modal', false);
        }

        function triggerDownload() {
            const format = document.querySelector('input[name="download_format"]:checked')?.value || 'pdf';
            toggleModal('download-modal', false);

            if (format === 'xlsx') {
                const rows = [
                    ['Barang', 'Tanggal', 'Jenis', 'Jumlah'],
                    @foreach ($movements as $row)
                        [@json($row['barang']), @json($row['tanggal_label']), @json($row['jenis']),
                            @json($row['jumlah_label'])
                        ],
                    @endforeach
                ];
                const csv = rows.map(r => r.map(v => '"' + String(v).replaceAll('"', '""') + '"').join(',')).join('\n');
                const blob = new Blob([csv], {
                    type: 'text/csv;charset=utf-8;'
                });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'laporan-sibang.csv';
                a.click();
                URL.revokeObjectURL(url);
                return;
            }

            window.print();
        }
    </script>
</body>

</html>
