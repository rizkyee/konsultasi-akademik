<?php
namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Storage;

class AjukanController extends Controller
{
    public function create()
    {
        // Ambil data dosen wali dari relasi mahasiswaProfile
        $dosen = Auth::user()->mahasiswaProfile->dosenWali;

        return view('mahasiswa.ajukan-konsultasi', compact('dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'topik' => 'required|string',
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'lampiran' => 'nullable|file|max:2048'
        ]);

        $lampiranPath = null;

        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('lampiran_konsultasi', 'public');
        }

        $user = Auth::user();

        Konsultasi::create([
            'mahasiswa_id' => $user->mahasiswaProfile->id, // ✅ ini yang benar
            'dosen_id' => $user->mahasiswaProfile->dosen_wali_id,
            'topik' => $request->topik,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'menunggu',
            'lampiran' => $lampiranPath,
            'waktu_kirim' => now(),
            'updated_by_dosen' => false,
        ]);

        return redirect()->route('mahasiswa.konsultasi.ajukan')
            ->with('success', 'Konsultasi berhasil diajukan!');
    }

    public function update(Request $request, $id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        if ($konsultasi->mahasiswa_id !== Auth::user()->mahasiswaProfile->id) {
            abort(403);
        }


        // Validasi input
        $validated = $request->validate([
            'topik' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lampiran' => 'nullable|file|mimes:zip,rar,pdf,doc,docx,jpg,jpeg,png|max:51200' // max 50MB
        ]);

        // Update data
        $konsultasi->topik = $validated['topik'];
        $konsultasi->judul = $validated['judul'];
        $konsultasi->deskripsi = $validated['deskripsi'];

        // Jika ada file lampiran baru
        if ($request->hasFile('lampiran')) {
            if ($konsultasi->lampiran) {
                Storage::delete('public/' . $konsultasi->lampiran);
            }

            $filePath = $request->file('lampiran')->store('lampiran-konsultasi', 'public');
            $konsultasi->lampiran = $filePath;
        }

        $konsultasi->updated_by_dosen = false;


        $konsultasi->save();

        return redirect()->back()->with('success', 'Konsultasi berhasil diperbarui.');
    }


}
