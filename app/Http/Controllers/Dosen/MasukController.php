<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MasukController extends Controller
{
    public function masukKonsultasi()
    {
        $user = Auth::user();

        if ($user->role !== 'dosen') {
            abort(403, 'Akses ditolak. Anda bukan dosen.');
        }

        $dosenId = $user->id;

        Konsultasi::where('dosen_id', $dosenId)
            ->where('is_seen_by_dosen', false)
            ->update(['is_seen_by_dosen' => true]);

        $konsultasi = Konsultasi::with(['mahasiswa.user'])
            ->where('dosen_id', $dosenId)
            ->where(function ($query) {
                $query->where('status', 'menunggu')
                ->orWhere(function ($query) {
                    $query->where('status', '!=', 'menunggu')
                    ->whereNull('waktu_dibalas')
                    ->orWhere('waktu_dibalas', '>', Carbon::now()->subHours(60));
                });
            })
            ->latest()
            ->get();

        $formattedKonsultasi = $konsultasi->map(function ($item) {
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
                'is_replied' => $item->status !== 'menunggu',
                'waktu_dibalas' => $item->waktu_dibalas,
                'editable' => $item->waktu_dibalas ? Carbon::parse($item->waktu_dibalas)->diffInMinutes(now()) <= 60 : false,
            ];
        });

        return view('dosen.masuk-konsultasi', compact('formattedKonsultasi'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $konsultasi = \App\Models\Konsultasi::findOrFail($id);
        $oldTanggapan = $konsultasi->tanggapan;
        $konsultasi->tanggapan = $request->tanggapan;
        $konsultasi->status = $request->status;
        $konsultasi->waktu_dibalas = now();

        if ($request->status === 'disetujui') {
            $konsultasi->waktu_disetujui = now();
        } elseif ($request->status === 'ditolak') {
            $konsultasi->waktu_ditolak = now();
        }
        $konsultasi->updated_by_mahasiswa = false;



        if ($oldTanggapan !== null && $oldTanggapan !== $request->tanggapan) {
            $konsultasi->updated_by_dosen = true;
        } else if ($oldTanggapan === null && $request->tanggapan !== null) {
            $konsultasi->updated_by_dosen = false;
        }

        $konsultasi->save();

        return redirect()->back()->with('success', 'Tanggapan berhasil dikirim.');
    }

    public function tanggapi(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);

        $konsultasi->tanggapan = $request->tanggapan;
        $konsultasi->status = $request->status;
        $konsultasi->waktu_dibalas = now();

        $konsultasi->updated_by_dosen = false;

        if ($request->status === 'disetujui') {
            $konsultasi->waktu_disetujui = now();
            $konsultasi->waktu_ditolak = null;
        } elseif ($request->status === 'ditolak') {
            $konsultasi->waktu_ditolak = now();
            $konsultasi->waktu_disetujui = null;
        }

        $konsultasi->updated_by_mahasiswa = false;

        $konsultasi->save();

        return response()->json(['message' => 'Berhasil menyimpan tanggapan.']);
    }

}
