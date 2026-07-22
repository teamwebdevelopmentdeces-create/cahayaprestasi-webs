<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Gallery;
use App\Models\Achievement;
use App\Models\SchoolInfo;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil hanya 3 berita terbaru yang sudah publish
        $posts = Post::with('category')
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        // Ambil galeri unggulan
        $galleries = Gallery::where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        // Ambil prestasi terbaru
        $achievements = Achievement::latest()
            ->take(4)
            ->get();

        // Ambil info sekolah
        $schoolInfo = SchoolInfo::first();

        return view('pages.home', compact('posts', 'galleries', 'achievements', 'schoolInfo'));
    }
}