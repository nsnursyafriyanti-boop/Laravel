<x-layout title="Tentang Kami">

    {{-- Intro --}}
    <div class="text-center max-w-2xl mx-auto mb-14">
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Tentang PustakaKita</h1>
        <p class="text-gray-500">
            PustakaKita hadir sebagai perpustakaan digital yang memudahkan siapa saja untuk membaca,
            belajar, dan berkembang tanpa batasan ruang dan waktu.
        </p>
    </div>

    {{-- Visi & Misi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Visi</h2>
            <p class="text-sm text-gray-500">
                Menjadi perpustakaan digital terdepan yang mencerdaskan dan menginspirasi masyarakat Indonesia melalui
                akses literasi yang mudah dan merata.
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Misi</h2>
            <ul class="text-sm text-gray-500 space-y-1.5 list-disc list-inside">
                <li>Menyediakan koleksi buku digital yang lengkap dan berkualitas</li>
                <li>Memberikan kemudahan akses baca bagi seluruh lapisan masyarakat</li>
                <li>Membangun budaya membaca melalui teknologi</li>
                <li>Berkolaborasi dengan penulis dan penerbit lokal</li>
            </ul>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-16">
        @foreach ([['label' => 'Tahun Berdiri', 'value' => '2018'], ['label' => 'Anggota Terdaftar', 'value' => '8.300+'], ['label' => 'Koleksi Buku', 'value' => '12.500+'], ['label' => 'Mitra Penerbit', 'value' => '65+']] as $stat)
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-indigo-700">{{ $stat['value'] }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Tim --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Tim Kami</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
            @foreach ([['nama' => 'Dian Pratiwi', 'jabatan' => 'Kepala Perpustakaan'], ['nama' => 'Rizky Ramadhan', 'jabatan' => 'Koordinator Koleksi'], ['nama' => 'Siti Nurhaliza', 'jabatan' => 'Pustakawan Digital'], ['nama' => 'Andi Saputra', 'jabatan' => 'Tim Teknologi']] as $anggota)
                <div class="bg-white rounded-xl shadow-sm p-6 text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center mx-auto mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 text-sm">{{ $anggota['nama'] }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $anggota['jabatan'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

</x-layout>
