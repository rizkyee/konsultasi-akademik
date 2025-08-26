@extends('layouts.dosen')

@section('dosen-content')
    <section class="px-4 space-y-6 mx-auto" x-data="{ open: false, fileUrl: '', fileType: '' }">
        <!-- Judul Halaman -->
        <div>
            <h1 class="text-xl font-bold text-purple-700">Dashboard Dosen Wali</h1>
            <p class="text-sm text-gray-500">Pantau aktivitas bimbingan dan statistik mahasiswa yang Anda bimbing.</p>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Menunggu -->
            <div class="bg-indigo-100 border-l-4 border-indigo-500 p-4 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-indigo-700 font-medium text-sm">Menunggu</h3>
                        <p class="text-2xl font-bold text-indigo-800 mt-1">{{ $pendingCount ?? 4 }}</p>
                        <p class="text-xs text-indigo-700 mt-1">Butuh tanggapan Anda</p>
                    </div>
                    <div class="p-2 rounded-full bg-indigo-200">
                        <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-5.75v-3.5a.75.75 0 00-1.5 0v3.5a.75.75 0 001.5 0zM10 5.75a.875.875 0 100 1.75.875.875 0 000-1.75z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Disetujui -->
            <div class="bg-emerald-100 border-l-4 border-emerald-500 p-4 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-emerald-700 font-medium text-sm">Disetujui</h3>
                        <p class="text-2xl font-bold text-emerald-800 mt-1">{{ $approvedCount ?? 7 }}</p>
                        <p class="text-xs text-emerald-700 mt-1">Sudah Anda setujui</p>
                    </div>
                    <div class="p-2 rounded-full bg-emerald-200">
                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Ditolak -->
            <div class="bg-rose-100 border-l-4 border-rose-500 p-4 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-rose-700 font-medium text-sm">Ditolak</h3>
                        <p class="text-2xl font-bold text-rose-800 mt-1">{{ $rejectedCount ?? 2 }}</p>
                        <p class="text-xs text-rose-700 mt-1">Konsultasi ditolak</p>
                    </div>
                    <div class="p-2 rounded-full bg-rose-200">
                        <svg class="w-6 h-6 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.536-10.95a1 1 0 00-1.414-1.414L10 8.586 7.879 6.464a1 1 0 00-1.414 1.414L8.586 10l-2.121 2.121a1 1 0 001.414 1.414L10 11.414l2.121 2.121a1 1 0 001.414-1.414L11.414 10l2.122-2.121z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 space-y-4">
            <h2 class="text-purple-700 font-semibold flex items-center gap-2 text-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M5.121 17.804A10.978 10.978 0 0112 15c2.486 0 4.772.893 6.879 2.382M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Profil Dosen
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600">Nama Lengkap:</p>
                    <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Email:</p>
                    <p class="font-semibold text-gray-800">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-purple-50 px-6 py-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9-4a4 4 0 11-8 0 4 4 0 018 0zm6 4a4 4 0 00-3-3.87" />
                </svg>
                <h2 class="text-purple-700 font-semibold">Daftar Mahasiswa Dibimbing</h2>
            </div>

            <div class="overflow-x-auto w-full">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Nama Mahasiswa</th>
                        <th class="px-4 py-3">Jurusan</th>
                        <th class="px-4 py-3">Jumlah Konsultasi</th>
                    </tr>
                    </thead>
                    <tbody class="text-gray-800 divide-y divide-gray-200">
                    @forelse ($mahasiswaBimbingan as $index => $mhs)
                        <tr>
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $mhs->nim }}</td>
                            <td class="px-4 py-3">{{ $mhs->user->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $mhs->jurusan }}</td>
                            <td class="px-4 py-3">{{ $mhs->konsultasi->count() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-center text-gray-500">Belum ada mahasiswa bimbingan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>


    </section>
@endsection
