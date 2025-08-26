<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;


class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $profile = $user->mahasiswaProfile;

        if (!$profile) {
            return redirect()->route('mahasiswa.profile.create')->with('error', 'Profil mahasiswa Anda belum lengkap. Silakan lengkapi profil.');
        }

        $konsultasis = Konsultasi::where('mahasiswa_id', $profile->id)
            ->where('waktu_kirim', '>=', now()->subMinutes(10))
            ->orderByDesc('waktu_kirim')
            ->get()
            ->map(function ($item) {
                $item->bisa_edit = Carbon::parse($item->waktu_kirim)->diffInMinutes(now()) < 5 && $item->status === 'menunggu';

                return $item;
            });
        $menungguCount = Konsultasi::where('mahasiswa_id', $profile->id)
            ->where('status', 'menunggu')
            ->count();

        $disetujuiCount = Konsultasi::where('mahasiswa_id', $profile->id)
            ->where('status', 'disetujui')
            ->count();

        $ditolakCount = Konsultasi::where('mahasiswa_id', $profile->id)
            ->where('status', 'ditolak')
            ->count();

        return view('mahasiswa.dashboard', compact(
            'user',
            'profile',
            'konsultasis',
            'menungguCount',
            'disetujuiCount',
            'ditolakCount'
        ));

    }
}
