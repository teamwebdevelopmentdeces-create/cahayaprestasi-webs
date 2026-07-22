@extends('layouts.app')

@section('title', 'Struktur Organisasi - Cahaya Prestasi Indonesia')
@section('meta_description', 'Struktur organisasi CPI.')

@section('content')
    {{-- ================= HEADER STRUKTUR ORGANISASI DENGAN SLIDER ================= --}}
    <section class="relative overflow-hidden text-white">
        <div class="relative w-full min-h-[360px] md:min-h-[440px]">

            {{-- SLIDER KHUSUS HALAMAN STRUKTUR ORGANISASI --}}
            <div id="struktur-slider" class="absolute inset-0 z-0">
                <div class="struktur-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-1.png') }}" alt="Slider 1"
                        class="w-full h-full object-cover">
                </div>

                <div class="struktur-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-2.png') }}" alt="Slider 2"
                        class="w-full h-full object-cover">
                </div>

                <div class="struktur-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-3.png') }}" alt="Slider 3"
                        class="w-full h-full object-cover">
                </div>
            </div>

            {{-- OVERLAY GELAP AGAR TEKS TERLIHAT --}}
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

    {{-- PIMPINAN SEKOLAH --}}
    <section class="py-16 bg-white">
                            <center><h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">Struktur Organisasi</h1></center>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Pimpinan</h2>
            </div>

            <div class="flex justify-center mb-16">
                @if(isset($principal) && $principal)
                    <div class="text-center max-w-sm">
                        @if($principal->photo)
                            <img src="{{ Storage::url($principal->photo) }}"
                                 alt="{{ $principal->name }}"
                                 class="w-40 h-40 rounded-full mx-auto mb-4 object-cover shadow-xl border-4 border-white"
                                 onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">

                            <div class="w-40 h-40 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mx-auto mb-4 items-center justify-center shadow-xl hidden">
                                <svg class="w-20 h-20 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @else
                            <div class="w-40 h-40 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center shadow-xl">
                                <svg class="w-20 h-20 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif

                        <h3 class="text-xl font-bold text-gray-800">{{ $principal->name }}</h3>
                        <p class="text-blue-600 font-semibold">{{ $principal->position }}</p>
                        <p class="text-gray-500 text-sm mt-1">NIP. {{ $principal->nip ?? '-' }}</p>

                        @if($principal->email)
                            <p class="text-gray-500 text-sm mt-1">{{ $principal->email }}</p>
                        @endif
                    </div>
                @else
                    <div class="text-center text-gray-500">
                        <p>Belum ada data pimpinan.</p>
                    </div>
                @endif
            </div>

            <div class="border-t-2 border-blue-200 my-8"></div>

            {{-- GURU & STAFF --}}
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold text-gray-800">Staff</h2>
                <p class="text-gray-600">Data otomatis dari halaman admin</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($teachers as $teacher)
                    <div class="text-center p-4 bg-gray-50 rounded-xl hover:shadow-md transition duration-300">
                        @if($teacher->photo)
                            <img src="{{ Storage::url($teacher->photo) }}"
                                 alt="{{ $teacher->name }}"
                                 class="w-24 h-24 rounded-full mx-auto mb-3 object-cover border-2 border-white shadow"
                                 onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">

                            <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-full mx-auto mb-3 items-center justify-center hidden">
                                <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @else
                            <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-full mx-auto mb-3 flex items-center justify-center">
                                <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif

                        <h4 class="font-semibold text-gray-800">{{ $teacher->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $teacher->position }}</p>

                        @if($teacher->nip)
                            <p class="text-xs text-gray-500 mt-1">NIP. {{ $teacher->nip }}</p>
                        @endif

                        @if($teacher->email)
                            <p class="text-xs text-gray-400 mt-1 break-all">{{ $teacher->email }}</p>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">Belum ada data staff</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- SCRIPT SLIDER KHUSUS STRUKTUR ORGANISASI --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.struktur-slide');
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