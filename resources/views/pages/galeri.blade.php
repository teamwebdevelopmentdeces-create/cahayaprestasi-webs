@extends('layouts.app')

@section('title', 'Galeri Foto')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Judul -->
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8 text-center">Galeri Foto</h1>
        
        <!-- Filter Kategori -->
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <a href="{{ route('galeri') }}"
               class="px-5 py-2 rounded-full text-sm font-medium transition duration-300 {{ !request('category') ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100 shadow-sm' }}">
                Semua
            </a>

            @foreach($categories ?? [] as $category)
                <a href="{{ route('galeri', ['category' => $category->id]) }}"
                   class="px-5 py-2 rounded-full text-sm font-medium transition duration-300 {{ request('category') == $category->id ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100 shadow-sm' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
        
        <!-- Grid Galeri -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($galleries ?? [] as $gallery)
                <div 
                    class="gallery-item relative group cursor-pointer overflow-hidden rounded-xl bg-white shadow-md hover:shadow-xl transition duration-300"
                    data-image="{{ Storage::url($gallery->image) }}"
                    data-title="{{ $gallery->title }}"
                >
                    <!-- Wrapper Gambar -->
                    <div class="relative w-full h-48 bg-gray-200 overflow-hidden">
                        <img 
                            src="{{ Storage::url($gallery->image) }}" 
                            alt="{{ $gallery->title }}" 
                            class="w-full h-full object-cover transition duration-300 group-hover:scale-110"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Tidak+Tersedia';"
                        >

                        <!-- Overlay ringan, tidak bikin hitam -->
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition duration-300 z-10"></div>

                        <!-- Judul saat hover -->
                        <div class="absolute inset-0 z-20 flex items-center justify-center px-3">
                            <span class="text-white opacity-0 group-hover:opacity-100 transition duration-300 text-center text-sm md:text-base font-semibold">
                                {{ $gallery->title }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <p class="text-gray-500 text-lg">Belum ada foto di galeri</p>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if(isset($galleries) && method_exists($galleries, 'hasPages') && $galleries->hasPages())
            <div class="mt-10">
                {{ $galleries->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal -->
<div id="galleryModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4">
    <button id="closeGalleryModalBtn" class="absolute top-4 right-5 text-white text-5xl leading-none hover:text-gray-300 transition">
        &times;
    </button>

    <div class="max-w-5xl w-full max-h-[90vh] flex flex-col items-center" id="galleryModalContent">
        <img 
            id="galleryModalImage" 
            src="" 
            alt="" 
            class="max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl"
        >
        <p id="galleryModalTitle" class="text-white text-center mt-4 text-lg md:text-xl font-medium"></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('galleryModal');
    const modalImage = document.getElementById('galleryModalImage');
    const modalTitle = document.getElementById('galleryModalTitle');
    const closeBtn = document.getElementById('closeGalleryModalBtn');
    const modalContent = document.getElementById('galleryModalContent');
    const galleryItems = document.querySelectorAll('.gallery-item');

    function openGalleryModal(src, title) {
        modalImage.src = src;
        modalImage.alt = title;
        modalTitle.textContent = title;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeGalleryModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modalImage.src = '';
        modalImage.alt = '';
        modalTitle.textContent = '';
        document.body.style.overflow = 'auto';
    }

    galleryItems.forEach(item => {
        item.addEventListener('click', function () {
            const image = this.getAttribute('data-image');
            const title = this.getAttribute('data-title');
            openGalleryModal(image, title);
        });
    });

    closeBtn.addEventListener('click', closeGalleryModal);

    modal.addEventListener('click', function () {
        closeGalleryModal();
    });

    modalContent.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeGalleryModal();
        }
    });
});
</script>
@endsection