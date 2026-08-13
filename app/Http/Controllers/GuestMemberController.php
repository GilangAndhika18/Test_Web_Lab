<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class GuestMemberController extends Controller
{
    public function index()
    {
        // Mengambil member aktif beserta relasi jabatannya
        $members = Member::with('position')
            ->where('is_active', true)
            ->get();

        // Mengelompokkan berdasarkan level atau posisi jika relasi position tersedia
        $dosenList = $members->filter(function ($member) {
            return $member->position && strtolower($member->position->name) !== 'asisten';
        });

        $mahasiswaList = $members->filter(function ($member) {
            return $member->position && strtolower($member->position->name) === 'asisten';
        });

        // Jika tidak ada pembagian khusus, kirimkan semua member aktif
        return view('member', compact('members', 'dosenList', 'mahasiswaList'));
    }
}
