
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dasbor') - SIBANG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-brand { font-family: 'Newsreader', serif; }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-[#F7F3EE] text-[#231B15]">

    @php
        $navItems = [
            ['label' => 'Dasbor', 'route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'grid'],
            ['label' => 'Data Barang', 'route' => 'items.index', 'pattern' => 'items.*', 'icon' => 'box'],
            ['label' => 'Barang Masuk', 'route' => 'stock-in.index', 'pattern' => 'stock-in.*', 'icon' => 'download'],
            ['label' => 'Penjualan', 'route' => 'sales.index', 'pattern' => 'sales.*', 'icon' => 'cart'],
            ['label' => 'Laporan', 'route' => 'reports.index', 'pattern' => 'reports.*', 'icon' => 'doc'],
        ];
    @endphp

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="relative flex w-60 shrink-0 flex-col justify-between overflow-hidden bg-[#231B15] px-4 py-6 text-[#F7F3EE]">

            <div class="pointer-events-none absolute -bottom-24 -left-20 h-72 w-72 rounded-full bg-[#4A2E19]/75"></div>
            <div class="pointer-events-none absolute bottom-12 -left-12 h-44 w-44 rounded-full border border-[#7A4B28]/45"></div>

            <div class="relative z-10">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="mb-7 block rounded-xl bg-white px-3 py-2.5 shadow-sm">
                    <img
                        src="{{ asset('images/sibang-logo.png') }}"
                        alt="Logo SIBANG"
                        class="h-10 w-full object-contain"
                    >
                </a>

                {{-- Navigasi --}}
                <nav class="space-y-1.5" aria-label="Navigasi Utama">

                    @foreach ($navItems as $item)
                        @php
                            $isActive = request()->routeIs($item['pattern']);

                            $href = \Illuminate\Support\Facades\Route::has($item['route'])
                                ? route($item['route'])
                                : '#';
                        @endphp

                        <a
                            href="{{ $href }}"
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition
                            {{ $isActive
                                ? 'bg-[#A85319] text-white shadow-sm'
                                : 'text-[#DDD3C9] hover:bg-white/10 hover:text-white' }}"
                        >

                            @if ($item['icon'] === 'grid')
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="3" width="5.5" height="5.5" rx="1.2"/>
                                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1.2"/>
                                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1.2"/>
                                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1.2"/>
                                </svg>

                            @elseif ($item['icon'] === 'box')
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M10 2.5L16.5 6.2V13.8L10 17.5L3.5 13.8V6.2L10 2.5Z"/>
                                    <path d="M3.5 6.2L10 10L16.5 6.2M10 10V17.5"/>
                                </svg>

                            @elseif ($item['icon'] === 'download')
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M10 3.5V12.5M10 12.5L6.5 9M10 12.5L13.5 9" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4 15.5H16" stroke-linecap="round"/>
                                </svg>

                            @elseif ($item['icon'] === 'cart')
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M3 4H5L7.2 12.5H15.5L17.5 6.5H6.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="8" cy="16" r="1.2" fill="currentColor"/>
                                    <circle cx="15" cy="16" r="1.2" fill="currentColor"/>
                                </svg>

                            @else
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M5.5 2.5H12L15.5 6V17.5H5.5V2.5Z"/>
                                    <path d="M12 2.5V6H15.5M8 10H13M8 13.5H11.5" stroke-linecap="round"/>
                                </svg>
                            @endif

                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                </nav>
            </div>

            {{-- Profil Pengguna --}}
            <div class="relative z-10 pt-8">

                <div class="mb-2.5 h-14 w-14 overflow-hidden rounded-xl bg-[#102447] shadow-sm">
                    <img
                        src="{{ asset('images/TB_Muhammad_latar_gelap.png') }}"
                        alt="Logo TB Muhammad"
                        class="h-full w-full object-cover"
                    >
                </div>

                <div class="text-sm font-semibold leading-snug text-[#F7F3EE]">
                    {{ auth()->user()->name ?? 'Muhamad Nurjaman' }}
                </div>

                <div class="text-xs text-[#A89E95]">
                    {{ ucfirst(auth()->user()->role ?? 'Owner') }}
                </div>

            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="flex-1 overflow-x-hidden px-6 py-7 lg:px-10 lg:py-8">
            @yield('content')
        </div>

    </div>

    @stack('scripts')

</body>
</html>
