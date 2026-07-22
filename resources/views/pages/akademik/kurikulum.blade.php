@extends('layouts.app')

@section('title', 'Event Nasional - Cahaya Prestasi Indonesia')
@section('meta_description', 'Event Nasional - Cahaya Prestasi Indonesia.')

@section('content')
    {{-- ================= HEADER EVENT DENGAN SLIDER ================= --}}
    <section class="relative overflow-hidden text-white">
        <div class="relative w-full min-h-[380px] md:min-h-[460px]">

            {{-- SLIDER KHUSUS HALAMAN EVENT --}}
            <div id="kurikulum-slider" class="absolute inset-0 z-0">
                <div class="kurikulum-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-1.png') }}" alt="Slider 1"
                        class="w-full h-full object-cover object-center">
                </div>

                <div class="kurikulum-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-2.png') }}" alt="Slider 2"
                        class="w-full h-full object-cover object-center">
                </div>

                <div class="kurikulum-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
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

    {{-- SECTION EVENT --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h1 class="text-4xl md:text-5xl font-bold mb-2 drop-shadow-lg">
                    KOMPETISI NASIONAL
                    </h1>
            <div class="grid lg:grid-cols-2 gap-12 items-stretch">
                <div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider"></span>
    <h2 class="text-3xl md:text-2xl font-bold text-blue-600 mt-2 mb-5">
    Panggung Kompetisi untuk Generasi Juara
    </h2>
<p class="text-gray-600 leading-relaxed mb-4">
    Kompetisi Nasional Cahaya Prestasi Indonesia menjadikan wadah bagi putra-putri dari berbagai daerah untuk menunjukkan kemampuan, sportivitas, dan semangat juang melalui berbagai cabang olahraga serta kompetisi prestasi.
</p>
<p class="text-gray-600 leading-relaxed mb-4">
    Melalui penyelenggaraan event yang profesional dan berkualitas, peserta memperoleh pengalaman bertanding, memperluas relasi, serta mempersiapkan diri menuju kompetisi tingkat nasional maupun internasional.
</p>
</div>
<div class="rounded-2xl p-8 flex items-center justify-center min-h-[320px] relative overflow-hidden shadow-2xl"
    style="background: linear-gradient(to right, rgba(30,58,138,0.88), rgba(30,64,175,0.80), rgba(49,46,129,0.88));">

    {{-- efek glow transparan biar lebih hidup --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 text-center">
        {{-- LOGO CPI --}}
        <div class="w-20 h-20 rounded-2x1 mx-auto mb-4 flex items-center justify-center overflow-hidden">
            <img src="{{ asset('images/Logo-CPI.png') }}" alt="Logo CPI"
                class="w-24 h-24 object-contain">
        </div>

        <h3 class="text-2xl md:text-3xl font-bold text-white drop-shadow-lg">Kompetisi Nasional CPI</h3>
        <p class="text-yellow-300 text-lg mt-2"> Cetak Prestasi hingga Kancah Nasional</p>
    </div>
</div>
            </div>
        </div>
    </section>

    {{-- STRUKTUR EVENT --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">kategori Kompetisi</h2>
                <p class="text-gray-600 mt-2">Berbagai cabang olahraga yang dipertandingkan dalam Event Nasional Cahaya Prestasi Indonesia.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Taekwondo</h3>
                    <p class="text-gray-600 text-sm">Mengembangkan disiplin, teknik, dan sportivitas melalui pertandingan resmi.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7.21 15 2.66 7.14a2 2 0 0 1 .13-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.14a2 2 0 0 1 .14 2.2L16.79 15"/><path d="M11 12 5.12 2.2"/><path d="m13 12 5.88-9.8"/><path d="M8 7h8"/><circle cx="12" cy="17" r="5"/><path d="M12 18v-2h-.5"/>
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Bulu Tangkis</h3>
                    <p class="text-gray-600 text-sm">Kompetisi tunggal dan ganda untuk berbagai kelompok usia.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                         d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 7l4.76 3.45l-1.76 5.55h-6l-1.76 -5.55l4.76 -3.45" /><path d="M12 7v-4m3 13l2.5 3m-.74 -8.55l3.74 -1.45m-11.44 7.05l-2.56 2.95m.74 -8.55l-3.74 -1.45" />
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Futsal</h3>
                    <p class="text-gray-600 text-sm">Mengasah kerja sama tim, strategi, dan kemampuan bermain.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M5.65 5.65l12.7 12.7" /><path d="M5.65 18.35l12.7 -12.7" /><path d="M12 3a9 9 0 0 0 9 9" /><path d="M3 12a9 9 0 0 1 9 9" />
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Basket</h3>
                    <p class="text-gray-600 text-sm">Kompetisi bola basket dengan sistem pertandingan yang sportif.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 7a16 16 20 0 1 10.98 4.362"/><path d="M12 12a13 13 0 0 1-8.66 5"/><path d="M16.83 13.634a16 16 0 0 1-9.267 7.328"/><path d="M20.66 17A13 13 0 0 0 12 12a13 13 0 0 1 0-10"/><path d="M8.17 15.366a16 16 0 0 1-1.713-11.69"/><circle cx="12" cy="12" r="10"/>
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Voli</h3>
                    <p class="text-gray-600 text-sm">Mengembangkan kekompakan dan kemampuan teknik bermain.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.007 5a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M4 17l5 1l.75 -1.5" /><path d="M15 21v-4l-4 -3l1 -6" /><path d="M7 12v-3l5 -1l3 3l3 1" />                            
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Atletik</h3>
                    <p class="text-gray-600 text-sm">Lari, lompat, dan lempar sebagai ajang menguji kemampuan fisik.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                         d="M6 21v-2a4 4 0 0 1 4 -4h2" /><path d="M22 16c0 4 -2.5 6 -3.5 6s-3.5 -2 -3.5 -6c1 0 2.5 -.5 3.5 -1.5c1 1 2.5 1.5 3.5 1.5" /><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2"> Pencak Silat</h3>
                    <p class="text-gray-600 text-sm">Melestarikan budaya Indonesia melalui kompetisi bela diri.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 9a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M6 11l4 -2l3.5 3l-1.5 2" /><path d="M3 16.75a2.4 2.4 0 0 0 1 .25a2.4 2.4 0 0 0 2 -1a2.4 2.4 0 0 1 2 -1a2.4 2.4 0 0 1 2 1a2.4 2.4 0 0 0 2 1a2.4 2.4 0 0 0 2 -1a2.4 2.4 0 0 1 2 -1a2.4 2.4 0 0 1 2 1a2.4 2.4 0 0 0 2 1a2.4 2.4 0 0 0 1 -.25" />
                        </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Renang</h3>
                    <p class="text-gray-600 text-sm">Kompetisi renang untuk berbagai nomor pertandingan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SCRIPT SLIDER KHUSUS EVENT NASIONAL --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.kurikulum-slide');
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