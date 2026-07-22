@extends('layouts.app')

@section('title', 'Visi & Misi - Cahaya Prestasi Indonesia')
@section('meta_description', 'Visi dan Misi Cahaya Prestasi Indonesia dalam mencetak generasi unggul dan berkarakter.')

@section('content')
    {{-- ================= HEADER VISI MISI DENGAN SLIDER ================= --}}
    <section class="relative overflow-hidden text-white">
        <div class="relative w-full min-h-[360px] md:min-h-[440px]">

            {{-- SLIDER KHUSUS HALAMAN VISI MISI --}}
            <div id="visi-slider" class="absolute inset-0 z-0">
                <div class="visi-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-1.png') }}" alt="Slider 1"
                        class="w-full h-full object-cover">
                </div>

                <div class="visi-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('assets/images/slider/Foto-2.png') }}" alt="Slider 2"
                        class="w-full h-full object-cover">
                </div>

                <div class="visi-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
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
                        <a href="{{ route('profil.index') }}" class="text-blue-200 hover:text-white transition"></a>
                        <span class="mx-2">/</span>
                        <span></span>
                    </nav>

                    <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg"></h1>

                    <p class="text-xl text-blue-100 drop-shadow-md">
                        <br><br><br><br><br><br><br>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= SECTION VISI & MISI (RAPI DAN SEJAJAR) ================= --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- JUDUL SECTION --}}
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900">Visi & Misi</h2>
                <p class="text-gray-600 mt-3">Arah dan tujuan Cahaya Prestasi Indonesia dalam membentuk generasi unggul</p>
            </div>

            {{-- GRID 2 KOLOM AGAR VISI & MISI SEJAJAR --}}
            <div class="grid lg:grid-cols-2 gap-8 items-stretch">

                {{-- CARD VISI --}}
                <div
                    class="group relative overflow-hidden rounded-2xl p-8 md:p-10 text-white transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-2xl cursor-pointer h-full flex flex-col"
                    style="background: linear-gradient(to right, rgba(30,58,138,0.88), rgba(30, 64, 175, 0.8), rgba(49,46,129,0.88));">

                    {{-- efek glow transparan biar lebih hidup --}}
                    <div class="absolute inset-0 pointer-events-none">
                        <div class="absolute top-0 left-0 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 right-0 w-52 h-52 bg-blue-300/10 rounded-full blur-3xl"></div>
                    </div>

                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mb-6 transform transition-transform duration-500 group-hover:scale-110">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                        </div>

                        <h2 class="text-3xl font-bold mb-6">Visi</h2>
                    </div>

                    <div class="relative z-10 flex-1 flex items-center">
<p class="text-lg md:text-xl leading-relaxed text-blue-100">
    "Menjadi wadah terdepan dalam pembinaan prestasi di bidang olahraga yang melahirkan
    generasi juara yang
    <span class="text-yellow-300 font-semibold">UNGGUL</span>,
    <span class="text-yellow-300 font-semibold">BERINTEGRITAS</span>, dan
    <span class="text-yellow-300 font-semibold">BERJIWA SPORTIF</span>,
    demi kejayaan prestasi Indonesia."
</p>
                    </div>
                </div>

                {{-- CARD MISI --}}
                <div
                    class="group rounded-2xl p-8 md:p-10 border border-gray-100 transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-2xl cursor-pointer h-full flex flex-col"
                    style="background: linear-gradient(to right, rgba(255, 189, 9, 0.95), rgba(255, 189, 9, 0.6), rgba(255, 189, 9, 0.95));">
                    <div
                        class="w-16 h-16 bg-white/50 rounded-full flex items-center justify-center mb-6 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></path>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Misi</h2>

                    <ol class="space-y-4 flex-1">
<li class="flex gap-4 items-start">
    <span
        class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">1</span>
    <p class="text-gray-600">Menyelenggarakan kompetisi dan event olahraga yang berkualitas, adil, dan kompetitif di berbagai tingkatan.</p>
</li>
<li class="flex gap-4 items-start">
    <span
        class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">2</span>
    <p class="text-gray-600">Memberikan pelatihan dan pembinaan yang terstruktur untuk mengasah kemampuan teknis dan mental bertanding peserta.</p>
</li>
<li class="flex gap-4 items-start">
    <span
        class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">3</span>
    <p class="text-gray-600">Menanamkan nilai sportivitas, disiplin, dan semangat pantang menyerah dalam setiap program pembinaan.</p>
</li>
<li class="flex gap-4 items-start">
    <span
        class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">4</span>
    <p class="text-gray-600">Mendorong tumbuhnya budaya berprestasi dan daya saing yang sehat di kalangan peserta.</p>
</li>
<li class="flex gap-4 items-start">
    <span
        class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">5</span>
    <p class="text-gray-600">Menjalin kerja sama yang berkelanjutan dengan sekolah, orang tua, dan mitra dalam mendukung pembinaan prestasi.</p>
</li>
<li class="flex gap-4 items-start">
    <span
        class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">6</span>
    <p class="text-gray-600">Menjadi wadah yang mendukung pengembangan atlet muda menuju panggung kompetisi yang lebih tinggi.</p>
</li>
                    </ol>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= TUJUAN Cahaya Prestasi Indonesia ================= --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Tujuan Cahaya Prestasi Indonesia</h2>
                <p class="text-gray-600 mt-2">Target yang ingin kami capai dalam setiap program pembinaan</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- CARD 1 --}}
                <div
                    class="group bg-white p-6 rounded-xl shadow-sm transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div
                        class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Peserta Berprestasi</h3>
                    <p class="text-gray-600 text-sm">Melahirkan peserta yang unggul secara teknis maupun mental bertanding.</p>
                </div>

                {{-- CARD 2 --}}
                <div
                    class="group bg-white p-6 rounded-xl shadow-sm transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div
                        class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Karakter Mulia</h3>
                    <p class="text-gray-600 text-sm">Membentuk peserta yang menjunjung tinggi sportivitas dan disiplin dalam berkompetisi.</p>
                </div>

                {{-- CARD 3 --}}
                <div
                    class="group bg-white p-6 rounded-xl shadow-sm transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div
                        class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.05 4.575a1.575 1.575 0 1 0-3.15 0v3m3.15-3v-1.5a1.575 1.575 0 0 1 3.15 0v1.5m-3.15 0 .075 5.925m3.075.75V4.575m0 0a1.575 1.575 0 0 1 3.15 0V15M6.9 7.575a1.575 1.575 0 1 0-3.15 0v8.175a6.75 6.75 0 0 0 6.75 6.75h2.018a5.25 5.25 0 0 0 3.712-1.538l1.732-1.732a5.25 5.25 0 0 0 1.538-3.712l.003-2.024a.668.668 0 0 1 .198-.471 1.575 1.575 0 1 0-2.228-2.228 3.818 3.818 0 0 0-1.12 2.687M6.9 7.575V12m6.27 4.318A4.49 4.49 0 0 1 16.35 15m.002 0h-.002" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Budaya Sportivitas</h3>
                    <p class="text-gray-600 text-sm">Membudayakan sikap sportif dan saling menghormati dalam setiap pertandingan.</p>
                </div>

                {{-- CARD 4 --}}
                <div
                    class="group bg-white p-6 rounded-xl shadow-sm transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div
                        class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Prestasi Gemilang</h3>
                    <p class="text-gray-600 text-sm">Meraih prestasi terbaik di berbagai ajang kompetisi daerah hingga nasional.</p>
                </div>

                {{-- CARD 5 --}}
                <div
                    class="group bg-white p-6 rounded-xl shadow-sm transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div
                        class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Pembinaan Berkelanjutan</h3>
                    <p class="text-gray-600 text-sm">Mendampingi peserta secara berkesinambungan, bukan hanya menjelang pertandingan.</p>
                </div>

                {{-- CARD 6 --}}
                <div
                    class="group bg-white p-6 rounded-xl shadow-sm transform transition-all duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div
                        class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4 transform transition-transform duration-500 group-hover:scale-110">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Kemitraan Harmonis</h3>
                    <p class="text-gray-600 text-sm">Menjalin hubungan baik dengan sekolah, orang tua, dan mitra dalam mendukung setiap peserta.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- SCRIPT SLIDER KHUSUS VISI MISI --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.visi-slide');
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