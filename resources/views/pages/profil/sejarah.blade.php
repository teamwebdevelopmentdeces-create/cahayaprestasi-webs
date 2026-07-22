@extends('layouts.app')

@section('title', 'Sejarah - Cahaya prestasi Indonesia')
@section('meta_description', 'Sejarah perjalanan Cahaya Prestasi Indonesia dari awal berdiri hingga sekarang.')

@section('content')
    {{-- ================= HEADER SEJARAH DENGAN SLIDER ================= --}}
    <section class="relative overflow-hidden text-white">
        <div class="relative w-full min-h-[360px] md:min-h-[440px]">

            {{-- SLIDER KHUSUS HALAMAN SEJARAH --}}
            <div id="sejarah-slider" class="absolute inset-0 z-0">
                <div class="sejarah-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-1.png') }}" alt="Slider 1"
                        class="w-full h-full object-cover">
                </div>

                <div class="sejarah-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-2.png') }}" alt="Slider 2"
                        class="w-full h-full object-cover">
                </div>

                <div class="sejarah-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-3.png') }}" alt="Slider 3"
                        class="w-full h-full object-cover">
                </div>
            </div>

            {{-- OVERLAY BIRU TRANSPARAN --}}
            <div class="absolute inset-0 z-10"
                style="background: linear-gradient(to right, rgba(30,58,138,0.72), rgba(30,64,175,0.60), rgba(49,46,129,0.72));">
            </div>

            {{-- KONTEN --}}
            <div class="relative z-20 flex items-center min-h-[360px] md:min-h-[440px]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <nav class="text-sm mb-4">
                        <a href="{{ route('profil.index') }}" class="text-blue-200 hover:text-white transition">

                        </a>
                        <span class="mx-2">/</span>
                        <span></span>
                    </nav>

                    <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">
                      
                    </h1>

                    <p class="text-xl text-blue-100 drop-shadow-md">
                       <br>
                       <br>                       <br>
                       <br>                       <br>
                       <br>                       <br>

                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CONTENT ================= --}}
    
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none">
                
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">
                        Sejarah Cahaya Prestasi Indonesia
                    </h1>
                <p class="text-gray-600 leading-relaxed mb-6">
                   Sekolah Smart didirikan pada tahun 2020 sebagai wujud nyata komitmen pemerintah dalam menghadirkan layanan pendidikan dasar yang berkualitas bagi masyarakat di wilayah Kecamatan Smart, Kabupaten Smart. Pendirian sekolah ini dilatarbelakangi oleh semakin meningkatnya kebutuhan masyarakat terhadap akses pendidikan yang memadai, sehingga kehadirannya diharapkan mampu menjadi sarana pembelajaran yang mendukung tumbuh kembang generasi penerus bangsa.
                </p>

                <h3 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Awal Mula (2020-2025)</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                   Pada masa awal operasionalnya, Sekolah Smart memulai kegiatan belajar mengajar dengan 9 ruang kelas dan jumlah peserta didik sekitar 90 orang. Kondisi bangunan sekolah saat itu masih tergolong sederhana, dengan sebagian dinding menggunakan konstruksi semi permanen. Meski sarana dan prasarana masih terbatas, antusiasme belajar para siswa serta dedikasi tinggi dari para guru menjadi fondasi penting dalam perjalanan awal perkembangan sekolah ini.
                </p>

                <h3 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Masa Perkembangan (2020-2023)</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Sejak memasuki tahun 2020, Sekolah Smart menunjukkan perkembangan yang cukup pesat dan signifikan. Pembaruan infrastruktur mulai dilakukan melalui renovasi gedung sekolah menjadi bangunan permanen, disertai penambahan sejumlah ruang kelas baru untuk menunjang kegiatan belajar mengajar. Pada periode ini pula, Sekolah Smart mulai menorehkan berbagai prestasi membanggakan, baik di tingkat kecamatan maupun kabupaten.
                </p>

                <h3 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Era Modern (2023-Sekarang)</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Di tengah perkembangan era modern, Sekolah Smart terus melakukan pembenahan dan berkomitmen meningkatkan mutu pendidikan secara berkelanjutan. Saat ini, sekolah telah didukung oleh berbagai fasilitas yang lebih modern, seperti laboratorium komputer, perpustakaan, serta ruang multimedia guna menunjang proses pembelajaran yang lebih efektif dan inovatif. Selain itu, kurikulum yang diterapkan senantiasa disesuaikan dengan perkembangan zaman agar tetap relevan dengan kebutuhan peserta didik di masa kini.
                </p>
            </div>

            {{-- TIMELINE --}}
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Tonggak Sejarah</h3>
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-24 text-right">
                            <span class="text-blue-600 font-bold">2010</span>
                        </div>
                        <div class="w-px bg-blue-200"></div>
                        <div class="flex-1 pb-6">
                            <div class="w-3 h-3 bg-blue-600 rounded-full -ml-[7px] mb-2"></div>
                            <h4 class="font-semibold text-gray-800">Pendirian Sekolah</h4>
                            <p class="text-gray-600 text-sm">Sekolah Smart resmi didirikan dengan 9 ruang kelas.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-24 text-right">
                            <span class="text-blue-600 font-bold">2015</span>
                        </div>
                        <div class="w-px bg-blue-200"></div>
                        <div class="flex-1 pb-6">
                            <div class="w-3 h-3 bg-blue-600 rounded-full -ml-[7px] mb-2"></div>
                            <h4 class="font-semibold text-gray-800">Renovasi Gedung</h4>
                            <p class="text-gray-600 text-sm">Pembangunan gedung permanen dan penambahan fasilitas.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-24 text-right">
                            <span class="text-blue-600 font-bold">2015</span>
                        </div>
                        <div class="w-px bg-blue-200"></div>
                        <div class="flex-1 pb-6">
                            <div class="w-3 h-3 bg-blue-600 rounded-full -ml-[7px] mb-2"></div>
                            <h4 class="font-semibold text-gray-800">Akreditasi Pertama</h4>
                            <p class="text-gray-600 text-sm">Meraih akreditasi B Sekolah Smart.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-24 text-right">
                            <span class="text-blue-600 font-bold">2017</span>
                        </div>
                        <div class="w-px bg-blue-200"></div>
                        <div class="flex-1 pb-6">
                            <div class="w-3 h-3 bg-blue-600 rounded-full -ml-[7px] mb-2"></div>
                            <h4 class="font-semibold text-gray-800">Akreditasi A</h4>
                            <p class="text-gray-600 text-sm">Berhasil meningkatkan akreditasi menjadi A (Unggul).</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-24 text-right">
                            <span class="text-blue-600 font-bold">2020</span>
                        </div>
                        <div class="w-px bg-blue-200"></div>
                        <div class="flex-1">
                            <div class="w-3 h-3 bg-blue-600 rounded-full -ml-[7px] mb-2"></div>
                            <h4 class="font-semibold text-gray-800">Implementasi Kurikulum Merdeka</h4>
                            <p class="text-gray-600 text-sm">Menerapkan Kurikulum Merdeka sebagai sekolah penggerak.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SCRIPT SLIDER KHUSUS SEJARAH --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.sejarah-slide');
            let current = 0;

            if (slides.length > 1) {
                setInterval(() => {
                    slides[current].classList.remove('opacity-100');
                    slides[current].classList.add('opacity-0');

                    current = (current + 1) % slides.length;

                    slides[current].classList.remove('opacity-0');
                    slides[current].classList.add('opacity-100');
                }, 4000);
            }
        });
    </script>
@endsection