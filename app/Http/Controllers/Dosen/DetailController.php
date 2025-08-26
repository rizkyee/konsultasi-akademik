<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DetailController extends Controller
{

    public function detailKonsultasi()
    {
        $user = Auth::user();

        // Pastikan pengguna adalah dosen
        if ($user->role !== 'dosen') {
            abort(403, 'Akses ditolak. Anda bukan dosen.');
        }

        $dosenId = $user->id;

        $konsultasi = Konsultasi::with(['mahasiswa.user'])
            ->where('dosen_id', $dosenId)
            ->latest()
            ->get();

        $formattedKonsultasi = $konsultasi->map(function ($item) {
            $isReplied = $item->status !== 'menunggu';
            $editable = $item->waktu_dibalas ? Carbon::parse($item->waktu_dibalas)->diffInMinutes(now()) <= 60 : false;

            return [
                'id' => $item->id,
                'tanggal' => Carbon::parse($item->waktu_kirim)->format('d M Y'),
                'jam' => Carbon::parse($item->waktu_kirim)->format('H:i'),
                'nim' => optional($item->mahasiswa)->nim ?? '-',
                'nama' => optional(optional($item->mahasiswa)->user)->name ?? '-',
                'topik' => $item->topik,
                'judul' => $item->judul,
                'status' => $item->status,
                'deskripsi' => $item->deskripsi,
                'file' => $item->lampiran ? asset('storage/' . $item->lampiran) : null,
                'type' => $item->lampiran ? (in_array(pathinfo($item->lampiran, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']) ? 'image' : pathinfo($item->lampiran, PATHINFO_EXTENSION)) : null,
                'updated_by_mahasiswa' => (bool) $item->updated_by_mahasiswa,
                'tanggapan' => $item->tanggapan ?? '',
                'is_replied' => $isReplied,
                'waktu_dibalas' => $item->waktu_dibalas,
                'editable' => $editable,
            ];
        });

        return view('dosen.detail-konsultasi', compact('formattedKonsultasi'));
    }


    public function update(Request $request, $id)
    {
        // Validasi input dari request
        $request->validate([
            'tanggapan' => 'required|string',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);


        $konsultasi->tanggapan = $request->tanggapan;
        $konsultasi->status = $request->status;

        $konsultasi->updated_by_mahasiswa = false;

        // Perbarui waktu disetujui/ditolak berdasarkan status baru
        if ($request->status === 'disetujui') {
            $konsultasi->waktu_disetujui = now();
            $konsultasi->waktu_ditolak = null;
        } elseif ($request->status === 'ditolak') {
            $konsultasi->waktu_ditolak = now();
            $konsultasi->waktu_disetujui = null;
        } else {
            $konsultasi->waktu_disetujui = null;
            $konsultasi->waktu_ditolak = null;
        }

        $konsultasi->save();

        return response()->json(['message' => 'Tanggapan berhasil disimpan.']);
    }
}
