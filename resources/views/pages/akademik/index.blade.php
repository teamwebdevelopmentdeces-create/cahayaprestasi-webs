@extends('layouts.app')

@section('title', 'Event & Prestasi - Cahaya Prestasi Indonesia')
@section('meta_description', 'Informasi Event - Event Nasional Dan Event Internasional.')

@section('content')
    <section class="bg-gradient-to-r from-blue-700 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Event</h1>
                <p class="text-xl text-blue-100">Event dan Kompetisi</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Program Unggulan</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-6">Kompetisi, pelatihan, dan pembinaan prestasi untuk generasi juara</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Cahaya Prestasi Indonesia menghadirkan rangkaian event dan kompetisi
                        berkualitas dengan standar penyelenggaraan profesional. Kami mendukung
                        pengembangan setiap peserta melalui program kompetisi yang terstruktur,
                        adil, dan kompetitif.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Kompetisi Berstandar Nasional</h4>
                                <p class="text-gray-600 text-sm">Diselenggarakan dengan sistem penilaian dan wasit yang adil serta transparan.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Pembinaan Berkelanjutan</h4>
                                <p class="text-gray-600 text-sm">Pendampingan peserta tidak berhenti setelah hari pertandingan usai.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Jaringan Mitra Luas</h4>
                                <p class="text-gray-600 text-sm">Bekerja sama dengan sekolah dan instansi di berbagai daerah.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-6 rounded-2xl text-center">
                        <div class="text-4xl font-bold text-blue-600 mb-2">0</div>
                        <p class="text-gray-600 text-sm"> Event Terselenggara</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-2xl text-center">
                        <div class="text-4xl font-bold text-green-600 mb-2">0</div>
                        <p class="text-gray-600 text-sm"> Peserta Terlibat</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-2xl text-center">
                        <div class="text-4xl font-bold text-yellow-600 mb-2">0</div>
                        <p class="text-gray-600 text-sm">Cabang Kompetisi</p>
                    </div>
                    <div class="bg-purple-50 p-6 rounded-2xl text-center">
                        <div class="text-4xl font-bold text-purple-600 mb-2">0</div>
                        <p class="text-gray-600 text-sm">Provinsi Terjangkau</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Jelajahi Program Kami</h2>
                <p class="text-gray-600 mt-2">Pilih informasi yang ingin Anda ketahui</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <a href="{{ route('program.event-nasional') }}"
                    class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-lg transition">
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-full mb-6 flex items-center justify-center group-hover:bg-blue-600 transition">
                        <svg class="w-8 h-8 text-blue-600 group-hover:text-white transition" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Event Nasional</h3>
                    <p class="text-gray-600 mb-4">Rangkaian kompetisi dan turnamen berskala nasional untuk mengasah prestasi terbaik peserta.</p>
                    <span class="text-blue-600 font-semibold group-hover:text-blue-700">Pelajari Lebih Lanjut →</span>
                </a>

                <a href="{{ route('program.event-internasional') }}"
                    class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-lg transition">
                    <div
                        class="w-16 h-16 bg-green-100 rounded-full mb-6 flex items-center justify-center group-hover:bg-green-600 transition">
                        <svg class="w-8 h-8 text-green-600 group-hover:text-white transition" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.073.438c.08.474.49.821.97.821.846 0 1.598.542 1.865 1.345l.215.643m5.276-3.67a9.012 9.012 0 0 1-5.276 3.67m0 0a9 9 0 0 1-10.275-4.835M15.75 9c0 .896-.393 1.7-1.016 2.25" />
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Event Internasional</h3>
                    <p class="text-gray-600 mb-4">Kesempatan bertanding dan berprestasi di kancah internasional bersama CPI.</p>
                    <span class="text-green-600 font-semibold group-hover:text-green-700">Pelajari Lebih Lanjut →</span>
                </a>
            </div>
        </div>
    </section>
@endsection
