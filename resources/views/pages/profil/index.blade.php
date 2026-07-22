@extends('layouts.app')

@section('title', 'Profil CPI - Cahaya Prestasi Indonesia')
@section('meta_description', 'Profil lengkap CPI- Sejarah, Visi Misi, dan Struktur Organisasi.')

@section('content')
    {{-- ================= HERO / HEADER DENGAN SLIDER ================= --}}
    <section class="relative overflow-hidden">
        {{-- Background Slider --}}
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

        {{-- Overlay Gelap + Gradasi --}}
        <div class="absolute inset-0 z-10"
            style="background: linear-gradient(to right, rgba(30,58,138,0.75), rgba(30,64,175,0.55), rgba(49,46,129,0.75));">
        </div>

        {{-- Glow transparan --}}
        <div class="absolute inset-0 z-10 pointer-events-none">
            <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl"></div>
        </div>

        {{-- KONTEN HERO --}}
        <div class="relative z-20 flex items-center min-h-[360px] md:min-h-[440px]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">
                    <br>
                    <br>
                    <br>
                    <br>
                    </br>
                    </h1>
                    <p class="text-xl text-blue-100 drop-shadow-md max-w-2xl mx-auto">
                
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= TENTANG CPI ================= --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-6">Cahaya Prestasi Indonesia</h2>

                    <p class="text-gray-600 leading-relaxed mb-4">
                        Cahaya Prestasi Indonesia (CPI) adalah penyelenggara event, kompetisi, dan program
                        pembinaan prestasi yang berkomitmen mencetak generasi juara yang cerdas dan
                        berkarakter, sejak [Tahun Berdiri].
                    </p>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Dengan pengalaman menyelenggarakan berbagai kompetisi dan program pelatihan,
                        CPI telah membina ribuan peserta untuk meraih prestasi terbaik di bidangnya.
                        Kami bangga menjadi bagian dari perjalanan setiap juara.
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <h4 class="font-bold text-blue-700">Tahun Berdiri</h4>
                            <p class="text-gray-600">[Tahun-Berdiri]</p>
                        </div>

                        <div class="p-4 bg-blue-50 rounded-lg">
                            <h4 class="font-bold text-blue-700">Mitra Kerja Sama</h4>
                            <p class="text-gray-600">[Jumlah]+ Sekolah & Instansi</p>
                        </div>

                        <div class="p-4 bg-blue-50 rounded-lg">
                            <h4 class="font-bold text-blue-700">Bidang Kegiatan</h4>
                            <p class="text-gray-600">Kompetisi, Pelatihan & Pembinaan Olahraga</p>
                        </div>

                        <div class="p-4 bg-blue-50 rounded-lg">
                            <h4 class="font-bold text-blue-700">Skala Kegiatan</h4>
                            <p class="text-gray-600">Regional hingga Nasional</p>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN LOGO SEKOLAH --}}
                <div class="relative">
                    <div
                        class="w-full h-96 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center overflow-hidden shadow-lg">
                        <div class="text-center">
                            <div
                                class="w-40 h-40 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden">
                                <img src="{{ url('images/logo-CPI.png') }}" alt="Logo Cahaya Prestasi Indonesia"
                                    class="w-full h-full object-contain">
                            </div>

                            <p class="text-2xl font-bold text-blue-800">Cahaya Prestasi Indonesia</p>
                            <p class="text-blue-600">Est. [Tahun-Bediri]</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= MENU PROFIL ================= --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Jelajahi Profil Kami</h2>
                <p class="text-gray-600 mt-2">Pilih informasi yang ingin Anda ketahui</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <a href="{{ route('profil.sejarah') }}"
                    class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-lg transition duration-300 text-center hover:-translate-y-1">
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-full mx-auto mb-4 flex items-center justify-center group-hover:bg-blue-600 transition">
                        <svg class="w-8 h-8 text-blue-600 group-hover:text-white transition" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sejarah</h3>
                    <p class="text-gray-600">Perjalanan panjang Cahaya Prestasi Indonesia dari awal berdiri hingga sekarang.</p>
                </a>

                <a href="{{ route('profil.visi-misi') }}"
                    class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-lg transition duration-300 text-center hover:-translate-y-1">
                    <div
                        class="w-16 h-16 bg-green-100 rounded-full mx-auto mb-4 flex items-center justify-center group-hover:bg-green-600 transition">
                        <svg class="w-8 h-8 text-green-600 group-hover:text-white transition" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Visi & Misi</h3>
                    <p class="text-gray-600">Tujuan dan langkah kami dalam mencetak generasi juara yang berprestasi.</p>
                </a>

                <a href="{{ route('profil.struktur-organisasi') }}"
                    class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-lg transition duration-300 text-center hover:-translate-y-1">
                    <div
                        class="w-16 h-16 bg-purple-100 rounded-full mx-auto mb-4 flex items-center justify-center group-hover:bg-purple-600 transition">
                        <svg class="w-8 h-8 text-purple-600 group-hover:text-white transition" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Struktur Organisasi</h3>
                    <p class="text-gray-600">Tujuan dan langkah kami dalam mencetak generasi juara yang berprestasi.</p>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= SCRIPT SLIDER ================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('#hero-slider .hero-slide');
            let currentSlide = 0;

            if (slides.length > 0) {
                setInterval(() => {
                    slides[currentSlide].classList.remove('opacity-100');
                    slides[currentSlide].classList.add('opacity-0');

                    currentSlide = (currentSlide + 1) % slides.length;

                    slides[currentSlide].classList.remove('opacity-0');
                    slides[currentSlide].classList.add('opacity-100');
                }, 4000);
            }
        });
    </script>
@endsection