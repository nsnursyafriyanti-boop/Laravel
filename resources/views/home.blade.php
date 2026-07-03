<x-layout title="Beranda">

    {{-- Statistik --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-12">
        @foreach ([['label' => 'Koleksi Buku', 'value' => '12.500+'], ['label' => 'Anggota Aktif', 'value' => '8.300+'], ['label' => 'Kategori', 'value' => '48'], ['label' => 'Buku Dipinjam / Bulan', 'value' => '3.200+']] as $stat)
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-indigo-700">{{ $stat['value'] }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Kategori Populer --}}
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Kategori Populer</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach ([
        ['nama' => 'Fiksi', 'icon' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
        ['nama' => 'Sains', 'icon' => 'M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5'],
        ['nama' => 'Sejarah', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        [
            'nama' => 'Teknologi',
            'icon' =>
                'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28z',
        ],
        ['nama' => 'Ekonomi', 'icon' => 'M2.25 18L9 11.25l4.306 4.306a11.95 11.95 0 015.814-5.518l2.74-1.22m0 0l-5.94-2.281m5.94 2.28l-2.28 5.941'],
        ['nama' => 'Anak & Remaja', 'icon' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z'],
    ] as $kategori)
                <div class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md transition cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto text-indigo-600 mb-2" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $kategori['icon'] }}" />
                    </svg>
                    <p class="text-sm font-medium text-gray-700">{{ $kategori['nama'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Buku Pilihan --}}
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Buku Pilihan Minggu Ini</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ([['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'kategori' => 'Pengembangan Diri', 'warna' => 'from-amber-400 to-orange-500'], ['judul' => 'Laut Bercerita', 'penulis' => 'Leila S. Chudori', 'kategori' => 'Fiksi', 'warna' => 'from-sky-400 to-blue-500'], ['judul' => 'Sapiens', 'penulis' => 'Yuval Noah Harari', 'kategori' => 'Sains', 'warna' => 'from-emerald-400 to-teal-500'], ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Sejarah', 'warna' => 'from-rose-400 to-pink-500']] as $buku)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                    <div class="h-40 bg-gradient-to-br {{ $buku['warna'] }} flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white/90" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <div class="p-4">
                        <span class="text-xs text-indigo-600 font-medium">{{ $buku['kategori'] }}</span>
                        <h3 class="font-semibold text-gray-800 mt-1">{{ $buku['judul'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $buku['penulis'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</x-layout>
