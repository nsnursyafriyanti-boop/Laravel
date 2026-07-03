@props(['title' => 'Beranda'])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - PustakaKita</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 min-h-screen flex flex-col antialiased">

    @unless (Request::is('login'))
        {{-- Top Bar --}}
        <div class="bg-slate-900 text-slate-300 text-xs sm:text-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        (0761) 123-456
                    </span>
                    <span class="hidden sm:flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        info@pustakakita.id
                    </span>
                </div>
                <div class="hidden sm:block">
                    Senin - Sabtu, 08.00 - 20.00 WIB
                </div>
            </div>
        </div>

        <x-navbar />

        {{-- Hero Banner (hanya di halaman utama) --}}
        @if (Request::is('/'))
            <div class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-indigo-500 text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Selamat Datang di PustakaKita</h1>
                    <p class="text-indigo-100 text-base sm:text-lg max-w-2xl mx-auto">
                        Temukan ribuan koleksi buku digital, pinjam kapan saja, baca di mana saja.
                    </p>
                </div>
            </div>
        @endif
    @endunless

    <main class="flex-1 w-full {{ Request::is('login') ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10' }}">
        {{ $slot }}
    </main>

    @unless (Request::is('login'))
        {{-- Footer --}}
        <footer class="bg-slate-900 text-slate-300 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                        PustakaKita
                    </div>
                    <p class="text-sm text-slate-400">Perpustakaan digital untuk semua kalangan, kapan saja dan di mana
                        saja.</p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-3">Tautan</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-3">Layanan</h3>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>Peminjaman Buku Digital</li>
                        <li>Baca di Aplikasi</li>
                        <li>Reservasi Buku Fisik</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-3">Alamat</h3>
                    <p class="text-sm text-slate-400">Jl. Perpustakaan No. 1, Pekanbaru, Riau</p>
                </div>
            </div>
            <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} PustakaKita. Seluruh hak cipta dilindungi.
            </div>
        </footer>
    @endunless

</body>

</html>
