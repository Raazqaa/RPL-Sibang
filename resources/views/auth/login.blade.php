<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIBANG (TB Muhammad)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-brand { font-family: 'Newsreader', serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F7F3EE] text-[#231B15]">
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-2">
        {{-- Panel Kiri: Identitas SIBANG & Mitra --}}
        <section class="relative flex flex-col justify-between overflow-hidden bg-[#231B15] px-8 py-10 text-[#F7F3EE] lg:px-14 lg:py-12">
            {{-- Dekorasi Lingkaran --}}
            <div class="pointer-events-none absolute -top-24 right-8 h-80 w-80 rounded-full bg-[#5C3A21]/70"></div>
            <div class="pointer-events-none absolute bottom-16 right-16 h-44 w-44 rounded-full bg-[#3D2717]/80"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 h-72 w-72 rounded-full border border-[#8A5A36]/40"></div>

            <header class="relative z-10">
                <span class="font-brand text-2xl font-bold tracking-wide text-[#F7F3EE]">SIBANG</span>
            </header>

            <div class="relative z-10 my-12 max-w-lg">
                <h1 class="font-brand text-4xl leading-tight font-semibold text-[#F7F3EE] sm:text-5xl">
                    Stok tertata, toko lebih tenang.
                </h1>
                <p class="mt-4 text-base leading-relaxed text-[#D8CFC6]">
                    Sistem informasi persediaan dan administrasi toko bangunan.
                </p>

                {{-- Ilustrasi Material Bangunan (Helm Proyek, Bata, Kaleng Cat) --}}
                <div class="mt-10 flex items-end gap-5">
                    <svg class="h-24 w-auto" viewBox="0 0 180 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <ellipse cx="90" cy="91" rx="82" ry="4" fill="#140F0C" />
                        {{-- Bata --}}
                        <rect x="12" y="64" width="44" height="18" rx="3" fill="#FFFFFF" />
                        <rect x="62" y="64" width="44" height="18" rx="3" fill="#E9CBB2" />
                        <rect x="34" y="45" width="46" height="18" rx="3" fill="#E9CBB2" />
                        <rect x="86" y="45" width="46" height="18" rx="3" fill="#FFFFFF" />
                        {{-- Helm Proyek --}}
                        <path d="M36 45C36 27 46 17 58 17C70 17 80 27 80 45H36Z" fill="#E6B34C" />
                        <rect x="55" y="13" width="6" height="7" rx="2" fill="#CFA03E" />
                        <rect x="32" y="42" width="52" height="5" rx="2.5" fill="#E6B34C" />
                    </svg>

                    <svg class="h-24 w-auto" viewBox="0 0 72 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <ellipse cx="36" cy="91" rx="28" ry="4" fill="#140F0C" />
                        {{-- Gagang Kaleng --}}
                        <path d="M20 26V18C20 12 27 8 36 8C45 8 52 12 52 18V26" stroke="#F7F3EE" stroke-width="3.5" stroke-linecap="round" />
                        {{-- Badan Kaleng Cat --}}
                        <rect x="16" y="25" width="40" height="58" rx="6" fill="#FFFFFF" />
                        <rect x="16" y="44" width="40" height="18" fill="#6E3B16" />
                        <path d="M24 25V47C24 50 26 52 28 52C30 52 31 50 31 47V39" stroke="#B85D19" stroke-width="3.5" stroke-linecap="round" />
                    </svg>
                </div>
            </div>

            <footer class="relative z-10 text-xs text-[#A89E95]">
                TB Muhammad &middot; Citeureup, Bogor
            </footer>
        </section>

        {{-- Panel Kanan: Form Login --}}
        <main class="relative flex items-center justify-center overflow-hidden bg-[#F7F3EE] px-6 py-12">
            <div class="pointer-events-none absolute -top-24 left-12 h-64 w-64 rounded-full bg-[#ECE3D8]"></div>
            <div class="pointer-events-none absolute -right-24 -bottom-24 h-80 w-80 rounded-full bg-[#ECE3D8]"></div>

            <div class="relative z-10 w-full max-w-md rounded-2xl bg-[#FFFDFB] p-8 shadow-[0_20px_50px_rgba(35,27,21,0.08)] sm:p-10">
                <div class="mb-5 inline-flex h-10 w-10 items-center justify-center rounded-lg bg-[#A85319] font-brand text-xl font-bold text-white">
                    S
                </div>

                <h2 class="font-brand text-3xl font-bold text-[#231B15]">Masuk</h2>
                <p class="mt-1.5 text-sm text-[#786E65]">Gunakan akun Owner atau Karyawan.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="username" class="block text-xs font-medium text-[#5C534B]">
                            Username
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            placeholder="nurjaman"
                            required
                            autofocus
                            autocomplete="username"
                            class="mt-1.5 w-full rounded-xl border border-[#E6DFD5] bg-[#F6F3EE] px-4 py-3 text-sm text-[#231B15] placeholder-[#9E948A] transition focus:border-[#A85319] focus:bg-white focus:ring-2 focus:ring-[#A85319]/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-medium text-[#5C534B]">
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="••••••••••"
                            required
                            autocomplete="current-password"
                            class="mt-1.5 w-full rounded-xl border border-[#E6DFD5] bg-[#F6F3EE] px-4 py-3 text-sm text-[#231B15] placeholder-[#9E948A] transition focus:border-[#A85319] focus:bg-white focus:ring-2 focus:ring-[#A85319]/20 focus:outline-none"
                        >
                    </div>

                    <button
                        type="submit"
                        class="mt-2 w-full cursor-pointer rounded-xl bg-[#A85319] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#8E4412] focus:ring-2 focus:ring-[#A85319]/40 focus:outline-none"
                    >
                        Masuk
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>