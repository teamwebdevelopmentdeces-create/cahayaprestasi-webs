@extends('layouts.app')

@section('title', 'Event Internasional - Cahaya Prestasi Indonesia')
@section('meta_description', 'Event Internasional - Cahaya Prestasi Indonesia')

@section('content')
    {{-- ================= HEADER EVENT INTERNASIONAL DENGAN SLIDER (SAMA SEPERTI EVENT NASIONAL) ================= --}}
    <section class="relative overflow-hidden text-white">
        <div class="relative w-full min-h-[420px] md:min-h-[500px]">

            {{-- SLIDER --}}
            <div id="ekstrakurikuler-slider" class="absolute inset-0 z-0">
                <div class="ekstrakurikuler-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-1.png') }}" alt="Slider 1"
                        class="w-full h-full object-cover object-center">
                </div>

                <div class="ekstrakurikuler-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-2.png') }}" alt="Slider 2"
                        class="w-full h-full object-cover object-center">
                </div>

                <div class="ekstrakurikuler-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-3.png') }}" alt="Slider 3"
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            {{-- OVERLAY GELAP AGAR TEKS TERLIHAT --}}
            <div class="absolute inset-0 z-10"
                style="background: linear-gradient(to right, rgba(30,58,138,0.72), rgba(30,64,175,0.58), rgba(49,46,129,0.72));">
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

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">KANCAH GLOBAL</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2"> Event Internasional</h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    CPI membuka kesempatan bertanding di ajang internasional bagi peserta terbaik.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($extracurriculars as $extra)
                    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition group">
                        
                        {{-- Gambar --}}
                        @if($extra->image)
                            <div class="h-48 overflow-hidden">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($extra->image) }}"
                                     alt="{{ $extra->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                        @else
                            <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <svg class="w-20 h-20 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14-7H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2z">
                                    </path>
                                </svg>
                            </div>
                        @endif

                        <div class="p-6">
                            {{-- Badge --}}
                            <span class="text-xs font-semibold text-blue-600 uppercase">Event Internasional</span>

                            {{-- Nama --}}
                            <h3 class="text-xl font-bold text-gray-800 mt-2 mb-3">{{ $extra->name }}</h3>

                            {{-- Deskripsi --}}
                            <p class="text-gray-600 text-sm mb-4">
                                {{ $extra->description ? \Illuminate\Support\Str::limit($extra->description, 120) : 'Event Internasional untuk memberikan putra-putri terbaik untuk berprestasi ditingkat global.' }}
                            </p>

                            {{-- Pembina --}}
                            @if($extra->coach)
                                <div class="flex items-center text-sm text-gray-500 mb-2">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                    Penanggung Jawab: {{ $extra->coach }}
                                </div>
                            @endif

                            {{-- Jadwal --}}
                            @if($extra->schedule)
                                <div class="flex items-center text-sm text-gray-500">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    {{ $extra->schedule }}
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-gray-50 rounded-2xl p-10 border border-dashed border-gray-300">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14-7H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2z">
                                </path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Event Internasional Saat Ini</h3>
                            <p class="text-gray-500">Silakan tambahkan data Event Internasional dari halaman admin.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

{{-- ================= CTA EVENT INTERNASIONAL ================= --}}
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
            Tertarik Mengikuti Event Internasional?
        </h2>

        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
         Bergabunglah bersama Cahaya Prestasi Indonesia dan ikuti berbagai program pembinaan untuk mempersiapkan diri menghadapi kompetisi hingga event olahraga tingkat internasional.
        </p>

        <a href="{{ route('kontak') }}"
            class="inline-flex items-center px-8 py-4 bg-yellow-400 text-blue-900 font-semibold rounded-xl hover:bg-yellow-300 transition duration-300 shadow-lg hover:-translate-y-1">
            Hubungi Kami untuk Info Lebih Lanjut
        </a>
    </div>
</section>

    {{-- SCRIPT SLIDER KHUSUS EVENT INTERNASIONAL --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.ekstrakurikuler-slide');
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