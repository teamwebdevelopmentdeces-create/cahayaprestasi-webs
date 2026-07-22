@extends('layouts.app')

@section('title', 'Beranda - Cahaya Prestasi Indonesia')
@section('meta_description', 'Cahaya Prestasi Indonesia - Membangun Generasi yang berkualitas, berkomitmen mencetak generasi unggul, cerdas, dan berkarakter.')

@section('content') 

    {{-- ================= HERO FULLSCREEN PREMIUM ================= --}}
    <section class="relative w-full min-h-screen overflow-hidden">

        {{-- Background Slider (TIDAK BOLEH MENUTUP KLIK) --}}
        <div id="hero-slider" class="absolute inset-0 z-0 pointer-events-none">
            <div class="hero-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
                <img src="{{ asset('assets/images/slider/Foto-1.png') }}" alt="Slider 1"
                    class="w-full h-full object-cover">
            </div>
            <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                <img src="{{ asset('assets/images/slider/Foto-2.png') }}" alt="Slider 2"
                    class="w-full h-full object-cover">
            </div>
            <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                <img src="{{ asset('assets/images/slider/Foto-3.png') }}" alt="Slider 3"
                    class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Overlay (JANGAN TANGKAP KLIK) --}}
        <div class="absolute inset-0 bg-blue/30 z-10 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/30 via-black-800/50 to-blue900/50 z-10 pointer-events-none"></div>

        {{-- Ornamen Blur (JANGAN TANGKAP KLIK) --}}
        <div class="absolute inset-0 z-10 pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-yellow-400/10 rounded-full blur-3xl"></div>
        </div>

        {{-- CONTENT HERO --}}
        <div class="relative z-40 min-h-screen flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-4xl mx-auto text-center pt-28 md:pt-32 pb-32 md:pb-40">

                    <br>
                    <br>
                    <br><br>
                    <br>

                
                    <br>
                    <br>

                    {{-- TOMBOL PREMIUM CENTER (GRADASI KUNING + BIRU) --}}
                    <div class="relative z-[999] mt-10 flex flex-col sm:flex-row gap-4 justify-center items-center pointer-events-auto">

                        {{-- Tombol Kenali Kami --}}
                        <a href="{{ route('profil.index') }}"
                            class="group relative z-[1000] inline-flex items-center justify-center gap-3 px-8 py-4
                                   bg-blue-600
                                   text-white font-bold rounded-2xl
                                   shadow-[0_12px_35px_rgba(37,99,235,0.35)]
                                   border border-white/20
                                   hover:shadow-[0_18px_45px_rgba(251,191,36,0.35)]
                                   hover:-translate-y-1 hover:scale-[1.02]
                                   transition-all duration-300 cursor-pointer overflow-hidden select-none">

                            <span class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>

                            <svg class="relative z-10 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z">
                                </path>
                            </svg>

                            <span class="relative z-10">Kenali Kami</span>

                            <svg class="relative z-10 w-5 h-5 transform transition-transform duration-300 group-hover:translate-x-1"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6">
                                </path>
                            </svg>
                        </a>

                        {{-- Tombol Hubungi Kami --}}
                        <a href="{{ route('kontak') }}"
                            class="group relative z-[1000] inline-flex items-center justify-center gap-3 px-8 py-4
                                   bg-blue-600
                                   text-white font-semibold rounded-2xl
                                   shadow-[0_12px_35px_rgba(251,191,36,0.25)]
                                   border border-white/20
                                   hover:shadow-[0_18px_45px_rgba(37,99,235,0.35)]
                                   hover:-translate-y-1 hover:scale-[1.02]
                                   transition-all duration-300 cursor-pointer overflow-hidden select-none">

                            <span class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>

                            <svg class="relative z-10 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V8a2 2 0 00-2-2H3a2 2 0 00-2 2v6a2 2 0 002 2z">
                                </path>
                            </svg>

                            <span class="relative z-10">Hubungi Kami</span>

                            <svg class="relative z-10 w-5 h-5 transform transition-transform duration-300 group-hover:translate-x-1"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Slider (HARUS BISA DIKLIK) --}}
        <button id="prevSlide"
            type="button"
            class="hidden md:flex absolute left-5 top-1/2 -translate-y-1/2 z-[999] w-14 h-14 items-center justify-center rounded-full bg-white/15 backdrop-blur-md hover:bg-white/25 transition border border-white/20 shadow-lg cursor-pointer">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>

        <button id="nextSlide"
            type="button"
            class="hidden md:flex absolute right-5 top-1/2 -translate-y-1/2 z-[999] w-14 h-14 items-center justify-center rounded-full bg-white/15 backdrop-blur-md hover:bg-white/25 transition border border-white/20 shadow-lg cursor-pointer">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        {{-- Dot Slider (HARUS BISA DIKLIK) --}}
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-[999] flex space-x-3">
            <button type="button" class="slider-dot w-3.5 h-3.5 rounded-full bg-white cursor-pointer" data-slide="0"></button>
            <button type="button" class="slider-dot w-3.5 h-3.5 rounded-full bg-white/50 cursor-pointer" data-slide="1"></button>
            <button type="button" class="slider-dot w-3.5 h-3.5 rounded-full bg-white/50 cursor-pointer" data-slide="2"></button>
        </div>

        {{-- Wave bawah (JANGAN TANGKAP KLIK) --}}
        <div class="absolute bottom-0 left-0 right-0 z-20 pointer-events-none">
            <svg viewBox="0 0 1440 160" class="w-full h-auto">
                <path fill="#ffffff"
                    d="M0,96L80,101.3C160,107,320,117,480,112C640,107,800,85,960,74.7C1120,64,1280,64,1360,69.3L1440,75L1440,160L1360,160C1280,160,1120,160,960,160C800,160,640,160,480,160C320,160,160,160,80,160L0,160Z">
                </path>
            </svg>
        </div>
    </section>

    {{-- ================= STATISTIK MELAYANG ================= --}}
    <section class="relative -mt-20 z-30 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800">0</h3>
                        <p class="text-gray-600">Event Terselenggara</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800">0</h3>
                        <p class="text-gray-600">Peserta</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800">0</h3>
                        <p class="text-gray-600">Instansi Mitra</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800">0</h3>
                        <p class="text-gray-600">Berdiri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= KEUNGGULAN ================= --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">LAYANAN KAMI</span>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mt-2">Tempat Semangat Juang Jadi Prestasi Nyata</h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Cahaya Prestasi Indonesia menghadirkan berbagai program kompetisi, pelatihan, dan pembinaan untuk mendukung pencapaian prestasi terbaik putra-putri di bidang olahraga.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="group p-8 bg-gray-50 rounded-3xl hover:bg-blue-600 transition-all duration-300 hover:shadow-xl">
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-white mb-3">Arena Kompetisi</h3>
                    <p class="text-gray-600 group-hover:text-blue-100">
                        Bertanding di level daerah hingga nasional, uji nyali dan kemampuan yang sesungguhnya.
                    </p>
                </div>

                <div class="group p-8 bg-gray-50 rounded-3xl hover:bg-blue-600 transition-all duration-300 hover:shadow-xl">
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-white mb-3">Camp Pelatihan</h3>
                    <p class="text-gray-600 group-hover:text-blue-100">
                        Berlatih bersama pelatih berpengalaman, dibentuk lewat praktik-bukan sekedar teori.
                    </p>
                </div>

                <div class="group p-8 bg-gray-50 rounded-3xl hover:bg-blue-600 transition-all duration-300 hover:shadow-xl">
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-white mb-3">Jalan Menuju Juara</h3>
                    <p class="text-gray-600 group-hover:text-blue-100">
                        Terus didampingi hingga prestasi bukan lagi kejutan, tapi target yang tercapai.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= BERITA ================= --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Berita Terkini</span>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mt-2">Informasi & Pengumuman</h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts as $post)
                    <article class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition group">
                        @if($post->featured_image)
                            <div class="h-56 overflow-hidden">
                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                        @else
                            <div class="h-56 bg-gradient-to-br from-blue-400 to-blue-700"></div>
                        @endif

                        <div class="p-6">
                            <span class="text-xs text-blue-600 font-semibold uppercase">
                                {{ $post->category->name ?? 'Berita' }}
                            </span>

                            <h3 class="text-lg font-bold text-gray-800 mt-2 group-hover:text-blue-600 transition">
                                {{ $post->title }}
                            </h3>

                            <p class="text-gray-600 mt-2 text-sm line-clamp-3">
                                {{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 100) }}
                            </p>

                            <div class="flex items-center justify-between mt-4 pt-4 border-t">
                                <span class="text-xs text-gray-500">
                                    {{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}
                                </span>
                                <a href="{{ route('berita.show', $post->slug) }}"
                                    class="text-blue-600 text-sm font-semibold hover:text-blue-700">
                                    Selengkapnya →
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">Belum ada berita tersedia.</p>
                    </div>
                @endforelse
            </div>

            @if(isset($posts) && count($posts) > 0)
                <div class="text-center mt-12">
                    <a href="{{ route('berita.index') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                        Lihat Semua Berita
                    </a>
                </div>
            @endif
        </div>
    </section>

{{-- ================= CTA ================= --}}
<section
    class="py-20 text-white relative overflow-hidden"
    style="background: linear-gradient(to right, rgba(23, 55, 143), rgba(30, 64, 175, 0.85), rgba(23, 55, 143));">

    {{-- efek glow transparan biar lebih hidup --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-5xl font-bold mb-4 drop-shadow-lg">
            Siap Bergabung Bersama Kami?
        </h2>

        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
            Berikan peluang prestasi terbaik di bidang olahraga untuk putra-putri Anda. Daftarkan sekarang dan jadilah bagian dari Cahaya Prestasi Indonesia.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('kontak') }}"
                class="px-8 py-4 bg-yellow-400 text-blue-900 font-semibold rounded-xl hover:bg-yellow-300 transition duration-300 shadow-lg hover:-translate-y-1">
                Daftar Sekarang
            </a>

            <a href="{{ route('profil.index') }}"
                class="px-8 py-4 bg-white/15 backdrop-blur-md text-white font-semibold rounded-xl hover:bg-white/25 transition duration-300 border border-white/20 shadow-lg hover:-translate-y-1">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</section>

    {{-- ================= SCRIPT SLIDER ================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');

            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    if (i === index) {
                        slide.classList.remove('opacity-0');
                        slide.classList.add('opacity-100');
                    } else {
                        slide.classList.remove('opacity-100');
                        slide.classList.add('opacity-0');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.classList.remove('bg-white/50');
                        dot.classList.add('bg-white');
                    } else {
                        dot.classList.remove('bg-white');
                        dot.classList.add('bg-white/50');
                    }
                });

                currentSlide = index;
            }

            function nextSlide() {
                let next = currentSlide + 1;
                if (next >= slides.length) next = 0;
                showSlide(next);
            }

            function prevSlide() {
                let prev = currentSlide - 1;
                if (prev < 0) prev = slides.length - 1;
                showSlide(prev);
            }

            function startAutoSlide() {
                slideInterval = setInterval(() => {
                    nextSlide();
                }, 5000);
            }

            function resetAutoSlide() {
                clearInterval(slideInterval);
                startAutoSlide();
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    nextSlide();
                    resetAutoSlide();
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    prevSlide();
                    resetAutoSlide();
                });
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', function(e) {
                    e.preventDefault();
                    showSlide(index);
                    resetAutoSlide();
                });
            });

            showSlide(0);
            startAutoSlide();
        });
    </script>

@endsection