<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Konsultasi;


class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $mahasiswaBimbingan = $user->mahasiswaBimbingan()->with('user', 'konsultasi')->get();

        $pendingCount = Konsultasi::where('dosen_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        $approvedCount = Konsultasi::where('dosen_id', $user->id)
            ->where('status', 'disetujui')
            ->count();

        $rejectedCount = Konsultasi::where('dosen_id', $user->id)
            ->where('status', 'ditolak')
            ->count();

        return view('dosen.dashboard', compact(
            'user',
            'mahasiswaBimbingan',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

}
