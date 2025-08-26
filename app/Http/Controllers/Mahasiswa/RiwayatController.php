<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Konsultasi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class RiwayatController extends Controller
{

    public function riwayatKonsultasi()
    {
        $user = Auth::user();
        $konsultasis = Konsultasi::where('mahasiswa_id', $user->id)
            ->orderByDesc('waktu_kirim')
            ->get();

        return view('mahasiswa.riwayat-konsultasi', compact('konsultasis'));
    }

    public function riwayatKonsultasiDetail()
    {
        $user = auth()->user();
        $profile = $user->mahasiswaProfile;

        if (!$profile) {
            return response()->json(['data' => []]);
        }

        $konsultasis = $profile->konsultasi()
            ->orderByDesc('waktu_kirim')
            ->get()
            ->map(function ($item) {
                $waktuKirim = Carbon::parse($item->waktu_kirim);


                $bisaEdit = $item->status === 'menunggu' &&
                    $waktuKirim->diffInMinutes(now()) < 5;

                return [
                    'id' => $item->id,
                    'tanggal' => $waktuKirim->translatedFormat('d M Y'),
                    'jam' => $waktuKirim->format('H:i'),
                    'nim' => optional($item->mahasiswa)->nim,
                    'nama' => optional($item->mahasiswa)->nama,
                    'topik' => $item->topik,
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                    'status' => $item->status,
                    'jam_status' => optional($item->waktu_disetujui ?? $item->waktu_ditolak)?->format('H:i'),
                    'tanggapan' => $item->tanggapan, // Jika tanggapan kosong, tampilkan
                    'file' => $item->lampiran ? asset('storage/' . $item->lampiran) : null,
                    'type' => $item->lampiran ? $this->getFileType($item->lampiran) : null,
                    'is_replied' => $item->tanggapan !== null,
                    'editable' => $bisaEdit,
                    'updated_by_dosen' => $item->updated_by_dosen,
                ];
            });

        return response()->json(['data' => $konsultasis]);
    }

    protected function getFileType($path)
    {
        if (!$path) return null;

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return match ($ext) {
            'jpg', 'jpeg', 'png', 'webp' => 'image',
            'pdf' => 'pdf',
            'zip', 'rar', 'doc', 'docx', 'xlsx', 'xls' => $ext,
            default => 'other',
        };
    }


    public function edit($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        if ($konsultasi->mahasiswa->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit konsultasi ini.');
        }

        if ($konsultasi->status !== 'menunggu' || now()->diffInMinutes($konsultasi->waktu_kirim) >= 5) {
            abort(403, 'Konsultasi tidak dapat diedit karena status sudah berubah atau batas waktu edit telah habis.');
        }

        return view('mahasiswa.edit-konsultasi', compact('konsultasi'));
    }


    public function update(Request $request, $id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        if (!optional($konsultasi->mahasiswa)->user_id || $konsultasi->mahasiswa->user_id !== auth()->id()) {
            return response()->json(['message' => 'Anda tidak memiliki akses untuk mengedit konsultasi ini.'], 403);
        }


        if ($konsultasi->status !== 'menunggu' || now()->diffInMinutes($konsultasi->waktu_kirim) >= 5) {
            return response()->json(['message' => 'Konsultasi ini tidak dapat diedit karena status sudah berubah atau batas waktu edit telah habis.'], 403);
        }

        $request->validate([
            'topik' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lampiran_baru' => 'nullable|file|mimes:pdf,doc,docx,zip,rar,jpg,jpeg,png,webp|max:5120', // Menggunakan nama input 'lampiran_baru'
        ]);

        $dataChanged = (
            $konsultasi->topik !== $request->topik ||
            $konsultasi->judul !== $request->judul ||
            $konsultasi->deskripsi !== $request->deskripsi ||
            $request->hasFile('lampiran_baru')
        );

        if (!$dataChanged) {
            return response()->json(['message' => 'Tidak ada perubahan data yang dilakukan.'], 422); // HTTP 422 Unprocessable Entity
        }

        $konsultasi->topik = $request->topik;
        $konsultasi->judul = $request->judul;
        $konsultasi->deskripsi = $request->deskripsi;

        if ($request->hasFile('lampiran_baru')) {
            // Hapus lampiran lama jika ada
            if ($konsultasi->lampiran) {
                Storage::disk('public')->delete($konsultasi->lampiran);
            }
            $path = $request->file('lampiran_baru')->store('lampiran_konsultasi', 'public');
            $konsultasi->lampiran = $path;
        }

        $konsultasi->updated_by_mahasiswa = true;

        $konsultasi->status = 'menunggu';
        $konsultasi->tanggapan = null;
        $konsultasi->waktu_disetujui = null;
        $konsultasi->waktu_ditolak = null;
        $konsultasi->updated_at = now();


        $konsultasi->save();

            return response()->json(['message' => 'Konsultasi berhasil diperbarui!', 'konsultasi' => $konsultasi], 200);
    }
}
