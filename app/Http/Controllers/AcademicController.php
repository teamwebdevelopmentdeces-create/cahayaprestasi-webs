<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\SchoolInfo;

class AcademicController extends Controller
{
    public function index()
    {
        $schoolInfo = SchoolInfo::first();

        return view('pages.akademik.index', compact('schoolInfo'));
    }

    public function kurikulum()
    {
        $schoolInfo = SchoolInfo::first();

        return view('pages.akademik.kurikulum', compact('schoolInfo'));
    }

    public function ekstrakurikuler()
    {
        $schoolInfo = SchoolInfo::first();

        // Ambil semua data ekstrakurikuler dari admin, urut terbaru dulu
        $extracurriculars = Extracurricular::latest()->get();

        return view('pages.akademik.ekstrakurikuler', compact('schoolInfo', 'extracurriculars'));
    }
}