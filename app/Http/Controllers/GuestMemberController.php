<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class GuestMemberController extends Controller
{
    public function index()
    {
        // Mengambil member aktif beserta relasi jabatannya, diurutkan berdasarkan level jabatan
        $members = Member::with('position')
            ->where('is_active', true)
            ->whereHas('position', function ($query) {
                // Mengurutkan berdasarkan level pada tabel positions
                $query->orderBy('level', 'asc');
            })
            ->get();

        // Mengelompokkan Dosen / Peneliti Utama (Posisi bukan 'asisten')
        $dosenList = $members->filter(function ($member) {
            return $member->position && strtolower($member->position->name) !== 'asisten';
        });

        // Mengelompokkan Mahasiswa / Asisten (Posisi 'asisten')
        $mahasiswaList = $members->filter(function ($member) {
            return $member->position && strtolower($member->position->name) === 'asisten';
        });

        // Filter lanjutan untuk Mahasiswa berdasarkan research_type
        $mahasiswaSkripsi = $mahasiswaList->where('research_type', 'skripsi');
        $mahasiswaHibah   = $mahasiswaList->where('research_type', 'hibah_dosen');
        $mahasiswaMandiri = $mahasiswaList->where('research_type', 'mandiri');

        return view('member', compact(
            'members', 
            'dosenList', 
            'mahasiswaList',
            'mahasiswaSkripsi',
            'mahasiswaHibah',
            'mahasiswaMandiri'
        ));
    }
}