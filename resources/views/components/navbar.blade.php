<nav
    class="sticky top-0 z-50 text-white shadow-lg backdrop-blur-lg"
    style="background: linear-gradient(to right, rgb(23, 55, 143), rgba(30, 64, 175, 0.85), rgb(23, 55, 143));">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

{{-- LOGO --}}
<a href="{{ route('home') }}" class="flex items-center space-x-3 relative z-[60]">
    <div class="w-10 h-10 rounded-full flex items-center justify-center overflow-hidden">
        <img src="{{ asset('images/logo-CPI.png') }}" alt="Logo CPI" class="w-10 h-10 object-contain">
    </div>
    <span class="font-bold text-lg hidden sm:block">Cahaya Prestasi Indonesia</span>
</a>

            {{-- MENU DESKTOP --}}
            <div class="hidden lg:flex items-center space-x-1 relative z-[60]">
                <a href="{{ route('home') }}"
                    class="px-4 py-2 rounded-xl hover:bg-white/10 transition duration-300 {{ request()->routeIs('home') ? 'bg-white/15 shadow-inner' : '' }}">
                    Beranda
                </a>

                {{-- PROFIL --}}
                <div class="relative group">
                    <a href="{{ route('profil.index') }}"
                        class="px-4 py-2 rounded-xl hover:bg-white/10 transition duration-300 flex items-center {{ request()->routeIs('profil.*') ? 'bg-white/15 shadow-inner' : '' }}">
                        Profil
                        <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </a>

                    <div
                        class="absolute left-0 top-full mt-2 w-56 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl py-2 z-[9999] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 border border-blue-100">
                        <a href="{{ route('profil.sejarah') }}"
                            class="block px-5 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition rounded-xl mx-2">
                            Sejarah
                        </a>
                        <a href="{{ route('profil.visi-misi') }}"
                            class="block px-5 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition rounded-xl mx-2">
                            Visi & Misi
                        </a>
                        <a href="{{ route('profil.struktur-organisasi') }}"
                            class="block px-5 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition rounded-xl mx-2">
                            Struktur Organisasi
                        </a>
                    </div>
                </div>

                {{-- EVENT --}}
                <div class="relative group">
                    <a href="{{ route('program.index') }}"
                        class="px-4 py-2 rounded-xl hover:bg-white/10 transition duration-300 flex items-center {{ request()->routeIs('program.*') ? 'bg-white/15 shadow-inner' : '' }}">
                        Event
                        <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </a>

                    <div
                        class="absolute left-0 top-full mt-2 w-56 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl py-2 z-[9999] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 border border-blue-100">
                        <a href="{{ route('program.event-nasional') }}"
                            class="block px-5 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition rounded-xl mx-2">
                            Event Nasional
                        </a>
                        <a href="{{ route('program.event-internasional') }}"
                            class="block px-5 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition rounded-xl mx-2">
                            Event Internasional
                        </a>
                    </div>
                </div>

                <a href="{{ route('galeri') }}"
                    class="px-4 py-2 rounded-xl hover:bg-white/10 transition duration-300 {{ request()->routeIs('galeri') ? 'bg-white/15 shadow-inner' : '' }}">
                    Galeri
                </a>

                <a href="{{ route('berita.index') }}"
                    class="px-4 py-2 rounded-xl hover:bg-white/10 transition duration-300 {{ request()->routeIs('berita.*') ? 'bg-white/15 shadow-inner' : '' }}">
                    Berita
                </a>

                <a href="{{ route('kontak') }}"
                    class="px-4 py-2 rounded-xl hover:bg-white/10 transition duration-300 {{ request()->routeIs('kontak') ? 'bg-white/15 shadow-inner' : '' }}">
                    Kontak
                </a>
            </div>

            {{-- MOBILE BUTTON --}}
            <button id="mobile-menu-button"
                class="lg:hidden p-2 rounded-xl hover:bg-white/10 focus:outline-none relative z-[60] transition">
                <svg id="menu-open-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg id="menu-close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div id="mobile-menu"
        class="lg:hidden hidden"
        style="background: linear-gradient(to bottom, rgba(30,58,138,0.96), rgba(30,64,175,0.96), rgba(49,46,129,0.96));">
        <div class="px-4 py-4 space-y-2">

            <a href="{{ route('home') }}"
                class="block px-4 py-3 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('home') ? 'bg-white/10' : '' }}">
                Beranda
            </a>

            {{-- MOBILE PROFIL --}}
            <div>
                <button
                    class="mobile-dropdown-toggle w-full flex justify-between items-center px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    <span>Profil</span>
                    <svg class="mobile-dropdown-icon w-4 h-4 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div class="mobile-dropdown-content pl-4 space-y-1 hidden">
                    <a href="{{ route('profil.sejarah') }}"
                        class="block px-4 py-2 rounded-xl hover:bg-white/10 text-sm transition">
                        Sejarah
                    </a>
                    <a href="{{ route('profil.visi-misi') }}"
                        class="block px-4 py-2 rounded-xl hover:bg-white/10 text-sm transition">
                        Visi & Misi
                    </a>
                    <a href="{{ route('profil.struktur-organisasi') }}"
                        class="block px-4 py-2 rounded-xl hover:bg-white/10 text-sm transition">
                        Struktur Organisasi
                    </a>
                </div>
            </div>

            {{-- MOBILE EVENT & PRESTASI --}}
            <div>
                <button
                    class="mobile-dropdown-toggle w-full flex justify-between items-center px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    <span>Event </span>
                    <svg class="mobile-dropdown-icon w-4 h-4 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div class="mobile-dropdown-content pl-4 space-y-1 hidden">
                    <a href="{{ route('program.event-nasional') }}"
                        class="block px-4 py-2 rounded-xl hover:bg-white/10 text-sm transition">
                        Event Nasional
                    </a>
                    <a href="{{ route('program.event-internasional') }}"
                        class="block px-4 py-2 rounded-xl hover:bg-white/10 text-sm transition">
                        Event Internasional
                    </a>
                </div>
            </div>

            <a href="{{ route('galeri') }}"
                class="block px-4 py-3 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('galeri') ? 'bg-white/10' : '' }}">
                Galeri
            </a>

            <a href="{{ route('berita.index') }}"
                class="block px-4 py-3 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('berita.*') ? 'bg-white/10' : '' }}">
                Berita
            </a>

            <a href="{{ route('kontak') }}"
                class="block px-4 py-3 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('kontak') ? 'bg-white/10' : '' }}">
                Kontak
            </a>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // MOBILE MENU TOGGLE
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                openIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        }

        // MOBILE DROPDOWN
        document.querySelectorAll('.mobile-dropdown-toggle').forEach(function(button) {
            button.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('.mobile-dropdown-icon');

                if (content) content.classList.toggle('hidden');
                if (icon) icon.classList.toggle('rotate-180');
            });
        });
    });
</script>