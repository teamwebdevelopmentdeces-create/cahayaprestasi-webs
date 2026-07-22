<?php

namespace App\Http\Controllers;

use App\Models\SchoolInfo;
use App\Models\Teacher;

class ProfileController extends Controller
{
    public function index()
    {
        $schoolInfo = SchoolInfo::first();

        return view('pages.profil.index', compact('schoolInfo'));
    }

    public function sejarah()
    {
        $schoolInfo = SchoolInfo::first();

        return view('pages.profil.sejarah', compact('schoolInfo'));
    }

    public function visiMisi()
    {
        $schoolInfo = SchoolInfo::first();

        return view('pages.profil.visi-misi', compact('schoolInfo'));
    }

    public function strukturOrganisasi()
    {
        $schoolInfo = SchoolInfo::first();

        // Ambil semua data guru/staff, urut berdasarkan nama (AMAN, tanpa sort_order)
        $allTeachers = Teacher::orderBy('name', 'asc')->get();

        // Cari kepala sekolah berdasarkan jabatan
        $principal = Teacher::where('position', 'like', '%kepala sekolah%')->first();

        // Jika tidak ada kepala sekolah, ambil data pertama sebagai fallback
        if (!$principal && $allTeachers->count() > 0) {
            $principal = $allTeachers->first();
        }

        // Ambil guru/staff selain kepala sekolah
        $teachers = Teacher::when($principal, function ($query) use ($principal) {
                return $query->where('id', '!=', $principal->id);
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('pages.profil.struktur-organisasi', compact('schoolInfo', 'principal', 'teachers'));
    }
}