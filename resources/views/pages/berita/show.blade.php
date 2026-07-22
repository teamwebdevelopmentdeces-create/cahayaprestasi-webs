@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Konten Utama -->
            <div class="lg:col-span-2">
                <article class="bg-white rounded-lg shadow-md overflow-hidden">
                    
                    <!-- Gambar Utama -->
                    @if($post->featured_image)
                    <div class="w-full">
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-64 md:h-96 object-cover">
                    </div>
                    @endif

                    <!-- Isi Artikel -->
                    <div class="p-6 md:p-8">
                        <!-- Meta -->
                        <div class="flex flex-wrap items-center text-sm text-gray-500 mb-4 gap-2">
                            <span>
                                {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                            </span>

                            @if($post->category)
                                <span>•</span>
                                <a href="{{ route('berita.category', $post->category->slug) }}" class="text-blue-600 hover:underline">
                                    {{ $post->category->name }}
                                </a>
                            @endif

                            @if(isset($post->user) && $post->user)
                                <span>•</span>
                                <span>Oleh {{ $post->user->name }}</span>
                            @endif

                            @if(isset($post->views))
                                <span>•</span>
                                <span>{{ $post->views }}x dilihat</span>
                            @endif
                        </div>

                        <!-- Judul -->
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                            {{ $post->title }}
                        </h1>

                        <!-- Excerpt -->
                        @if($post->excerpt)
                        <div class="mb-6">
                            <p class="text-lg text-gray-600 italic border-l-4 border-blue-500 pl-4">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                        @endif

                        <!-- Konten -->
                        <div class="prose prose-lg max-w-none text-gray-800 leading-relaxed">
                            {!! $post->content !!}
                        </div>

                        <!-- Tombol Kembali -->
                        <div class="mt-10">
                            <a href="{{ url()->previous() }}" 
                               class="inline-flex items-center px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                ← Kembali
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Berita Terkait -->
                @if(isset($relatedPosts) && $relatedPosts->count() > 0)
                <div class="mt-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Berita Terkait</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($relatedPosts as $relatedPost)
                        <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            @if($relatedPost->featured_image)
                            <img src="{{ Storage::url($relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}" class="w-full h-48 object-cover">
                            @endif

                            <div class="p-5">
                                <div class="text-sm text-gray-500 mb-2">
                                    {{ $relatedPost->published_at ? $relatedPost->published_at->format('d M Y') : $relatedPost->created_at->format('d M Y') }}
                                </div>

                                <h3 class="text-lg font-semibold text-gray-800 mb-3 hover:text-blue-600">
                                    <a href="{{ route('berita.show', $relatedPost->slug) }}">
                                        {{ $relatedPost->title }}
                                    </a>
                                </h3>

                                <p class="text-sm text-gray-600 mb-4">
                                    {{ $relatedPost->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($relatedPost->content), 100) }}
                                </p>

                                <a href="{{ route('berita.show', $relatedPost->slug) }}" class="text-blue-600 hover:underline text-sm font-medium">
                                    Baca Selengkapnya →
                                </a>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Kategori -->
                @if(isset($post->category) && $post->category)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Kategori</h3>
                    <a href="{{ route('berita.category', $post->category->slug) }}" 
                       class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
                        {{ $post->category->name }}
                    </a>
                </div>
                @endif

                <!-- Info Artikel -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Info Artikel</h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li>
                            <span class="font-medium text-gray-800">Tanggal:</span><br>
                            {{ $post->published_at ? $post->published_at->format('d M Y H:i') : $post->created_at->format('d M Y H:i') }}
                        </li>

                        @if(isset($post->user) && $post->user)
                        <li>
                            <span class="font-medium text-gray-800">Penulis:</span><br>
                            {{ $post->user->name }}
                        </li>
                        @endif

                        @if(isset($post->views))
                        <li>
                            <span class="font-medium text-gray-800">Dilihat:</span><br>
                            {{ $post->views }} kali
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection