@extends('layouts.mahasiswa')

@section('mahasiswa-content')
    <section class="px-4 space-y-6 w-full" x-data="{ open: false, fileUrl: '', fileType: '' }">

        <div>
            <h1 class="text-xl font-bold text-purple-700">Dashboard Mahasiswa</h1>
            <p class="text-sm text-gray-500">Kelola informasi dan pantau riwayat konsultasi akademik Anda.</p>
        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-yellow-700 font-semibold text-sm">Konsultasi Menunggu</h3>
                        <p class="text-3xl font-bold text-yellow-800">{{ $menungguCount ?? 3 }}</p>
                    </div>
                    <div class="p-2 rounded-full bg-yellow-200">
                        <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-5.75v-3.5a.75.75 0 00-1.5 0v3.5a.75.75 0 001.5 0zM10 5.75a.875.875 0 100 1.75.875.875 0 000-1.75z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-green-700 font-semibold text-sm">Konsultasi Disetujui</h3>
                        <p class="text-3xl font-bold text-green-800">{{ $disetujuiCount ?? 5 }}</p>
                    </div>
                    <div class="p-2 rounded-full bg-green-200">
                        <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M16.707 5.293a1 1 0 010 1.414l-7.414 7.414a1 1 0 01-1.414 0L3.293 9.414a1 1 0 111.414-1.414L9 12.586l6.293-6.293a1 1 0 011.414 0z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-red-700 font-semibold text-sm">Konsultasi Ditolak</h3>
                        <p class="text-3xl font-bold text-red-800">{{ $ditolakCount ?? 1 }}</p>
                    </div>
                    <div class="p-2 rounded-full bg-red-200">
                        <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.517 11.591c.75 1.334-.213 3.01-1.742 3.01H3.482c-1.53 0-2.492-1.676-1.742-3.01L8.257 3.1zm2.743 10.9a1 1 0 10-2 0 1 1 0 002 0zm-.25-6.25a.75.75 0 10-1.5 0v3.5a.75.75 0 001.5 0v-3.5z"
                                  clip-rule="evenodd"/>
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
                Profil Mahasiswa
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600">Nama:</p>
                    <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600">NIM:</p>
                    <p class="font-semibold text-gray-800">{{ $profile->nim }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Jurusan / Prodi:</p>
                    <p class="font-semibold text-gray-800">{{ $profile->jurusan }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Dosen Wali:</p>
                    <p class="font-semibold text-gray-800">
                        {{ $profile->dosenWali?->name ?? 'Belum ditentukan' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-purple-50 px-6 py-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <div>
                    <h2 class="text-purple-700 font-semibold">Riwayat Konsultasi Terbaru</h2>
                    <p class="text-sm text-gray-500"> Anda dapat mengedit konsultasi yang telah dikirim ke Dosen Wali
                        dalam waktu 60 menit setelah pengiriman.
                    </p>
                </div>
            </div>
            <section x-data="{
        open: false,
        editOpen: false,
        fileUrl: '',
        notifOpen: false,
        notifMessage: '',
        fileType: '',
        editAction: '',
        previewText: '',
        successOpen: false,
        successMessage: '',
        editData: { topik: '', judul: '', deskripsi: '', lampiran: '' },
        originalData: { topik: '', judul: '', deskripsi: '', lampiran: '' },

async handleEditSubmit() {
    const isUnchanged =
        this.editData.topik === this.originalData.topik &&
        this.editData.judul === this.originalData.judul &&
        this.editData.deskripsi.trim() === this.originalData.deskripsi.trim();
        editAction: '',
        previewText: '',
        successOpen: false,
        successMessage: '',
        editData: { topik: '', judul: '', deskripsi: '', lampiran: '' },
        originalData: { topik: '', judul: '', deskripsi: '', lampiran: '' },

async handleEditSubmit() {
    const isUnchanged =
        this.editData.topik === this.originalData.topik &&
        this.editData.judul === this.originalData.judul &&
        this.editData.deskripsi.trim() === this.originalData.deskripsi.trim();

    if (isUnchanged) {
        this.notifMessage = 'Tidak ada perubahan pada data.';
        this.notifOpen = true;
        return;
    }

    if (isUnchanged) {
        this.notifMessage = 'Tidak ada perubahan pada data.';
        this.notifOpen = true;
        return;
    }

const formData = new FormData($refs.editForm);


    try {
        const response = await fetch(this.editAction, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
            'Accept': 'application/json',
            },
            body: formData
            });

            const result = await response.json();

            if (!response.ok) {
            this.notifMessage = result.message || 'Terjadi kesalahan.';
            this.notifOpen = true;
            return;
            }

            this.successMessage = result.message || 'Berhasil!';
            this.successOpen = true;
            this.editOpen = false;

            // Modal sukses otomatis hilang dalam 4 detik
            setTimeout(() => {
            this.successOpen = false;
            }, 4000);

            } catch (error) {
            this.notifMessage = 'Gagal mengirim data.';
            this.notifOpen = true;
            }
            }
    }">
                @if(session('success'))
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 4000)"
                        x-show="show"
                        x-transition
                        x-cloak
                        class="fixed inset-0 flex items-center justify-center bg-black/40 backdrop-blur-sm z-50"
                    >
                        <div class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4">
                            <svg class="w-12 h-12 mx-auto text-green-500" fill="none" stroke="currentColor"
                                 stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <h2 class="text-xl font-semibold text-green-600">Sukses!</h2>
                            <p class="text-gray-600 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 4000)"
                        x-show="show"
                        x-transition
                        x-cloak
                        class="fixed inset-0 flex items-center justify-center bg-black/40 backdrop-blur-sm z-50"
                    >
                        <div class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4">
                            <svg class="w-12 h-12 mx-auto text-red-500" fill="none" stroke="currentColor"
                                 stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <h2 class="text-xl font-semibold text-red-600">Gagal!</h2>
                            <p class="text-gray-600 text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <div class="overflow-x-auto w-full">
                    <table class="min-w-[640px] w-full text-sm text-left whitespace-nowrap">
                        <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Tanggal Jm</th>
                            <th class="px-6 py-3">Topik</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Jam Status</th>
                            <th class="px-6 py-3">Tanggapan</th>
                            <th class="px-6 py-3">Lampiran</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                        </thead>
                        <tbody class="text-gray-700 divide-y divide-gray-200">
                        @forelse ($konsultasis as $konsultasi)
                            @php
                                $ext = $konsultasi->lampiran ? strtolower(pathinfo($konsultasi->lampiran, PATHINFO_EXTENSION)) : '';
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp
                            <tr>
                                <td class="px-6 py-3">{{ $konsultasi->waktu_kirim->format('d M Y H:i') }}</td>
                                <td class="px-6 py-3">{{ $konsultasi->topik }}</td>
                                <td class="px-6 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{
                                            $konsultasi->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' :
                                            ($konsultasi->status === 'disetujui' ? 'bg-green-100 text-green-800' :
                                            'bg-red-100 text-red-800')
                                        }}">
                                            {{ ucfirst($konsultasi->status) }}
                                        </span>
                                </td>
                                <td class="px-6 py-3">
                                    {{ $konsultasi->waktu_disetujui?->format('H:i') ??
                                       $konsultasi->waktu_ditolak?->format('H:i') ?? '' }}
                                </td>
                                <td class="px-6 py-3 max-w-xs">
                                    <div class="flex flex-wrap items-center gap-1">
                                        @php
                                            $preview = $konsultasi->tanggapan ? Str::limit(strip_tags($konsultasi->tanggapan), 50, '...') : '';
                                        @endphp

                                        <span class="truncate"
                                              title="{{ $konsultasi->tanggapan }}">{{ $preview }}</span>

                                        @if ($konsultasi->updated_by_dosen)
                                            <span class="ml-2 px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700">Diedit Dosen</span>
                                        @endif


                                        @if (strlen(strip_tags($konsultasi->tanggapan)) > 50)
                                            <button
                                                @click.prevent="
                        open = true;
                        fileUrl = '';
                        fileType = '';
                        previewText = `{{ addslashes($konsultasi->tanggapan) }}`
                    "
                                                class="text-blue-600 hover:underline text-xs">Lihat Detail
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-3">
                                    @if ($konsultasi->lampiran)
                                        <button
                                            @click.prevent="
                open = true;
                fileUrl = '{{ asset('storage/' . $konsultasi->lampiran) }}';
                fileType = '{{ $isImage ? 'image' : ($ext === 'pdf' ? 'pdf' : 'zip') }}';
            "
                                            class="inline-flex items-center gap-1 text-blue-600 hover:underline text-sm"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.814a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.102 1.101m-1.721 2.802a.75.75 0 00-.036 1.053l.926.925a.75.75 0 001.06-.036l.925-.926a.75.75 0 00-.036-1.06l-.926-.925a.75.75 0 00-1.059.036z"/>
                                            </svg>
                                            Lihat
                                        </button>
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="px-6 py-3">
                                    @if ($konsultasi->bisa_edit)
                                        <button
                                            @click.prevent="
        editOpen = true;
        editAction = '{{ route('mahasiswa.konsultasi.update', $konsultasi->id) }}';
        editData = {
            topik: @js($konsultasi->topik),
            judul: @js($konsultasi->judul),
            deskripsi: @js($konsultasi->deskripsi),
            lampiran: @js($konsultasi->lampiran)
        };
        originalData = { ...editData };
    "
                                            class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 hover:underline text-xs">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-4.586-9.414a2 2 0 112.828 2.828L11 15l-4 1 1-4 7.414-7.414z"/>
                                            </svg>
                                            Edit
                                        </button>

                                    @else
                                        <span class="text-gray-400 text-sm italic">Waktu edit habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada riwayat konsultasi.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    <div x-show="editOpen" x-cloak
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
                        <div @click.outside="editOpen = false"
                             class="bg-white rounded-xl p-6 max-w-full sm:max-w-xl w-full relative shadow-xl">
                            <button @click="editOpen = false"
                                    class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition">✕
                            </button>
                            <h2 class="text-xl font-semibold text-purple-700 mb-4">Edit Konsultasi</h2>
                            <form x-ref="editForm" :action="editAction" method="POST" enctype="multipart/form-data"
                                  @submit.prevent="handleEditSubmit" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Topik</label>
                                    <select name="topik" x-model="editData.topik"
                                            class="w-full mt-1 px-4 py-2 border border-gray-300  rounded text-gray-800
                                   focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                                        <option>Umum</option>
                                        <option>KRS</option>
                                        <option>Akademik</option>
                                        <option>Keuangan</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Judul</label>
                                    <input type="text" name="judul" x-model="editData.judul"
                                           class="w-full mt-1 px-4 py-2 border border-gray-300 rounded text-gray-800
                                  focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                    <textarea name="deskripsi" rows="4" x-model="editData.deskripsi"
                                              class="w-full mt-1 px-4 py-2 border border-gray-300 rounded text-gray-800
                                     focus:outline-none focus:ring-2 focus:ring-[#FF6A00]"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lampiran Lama</label>
                                    <template x-if="editData.lampiran">
                                        <a :href="'/storage/' + editData.lampiran"
                                           target="_blank"
                                           class="text-purple-600 hover:underline text-sm">
                                            Lihat Lampiran Sebelumnya
                                        </a>
                                    </template>
                                    <template x-if="!editData.lampiran">
                                        <p class="text-gray-500 text-sm mt-1">Tidak ada lampiran sebelumnya</p>
                                    </template>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lampiran Baru
                                        (Opsional)</label>
                                    <input type="file" name="lampiran_baru"
                                           class="w-full mt-1 px-4 py-2 border border-gray-300 rounded text-gray-800
                      focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti
                                        lampiran.</p>
                                </div>
                                <div class="pt-4">
                                    <button type="submit"
                                            class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-full transition">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                    <div x-show="open" x-cloak
                         class="fixed inset-0 z-[60] flex items-center justify-center bg-black/75 backdrop-blur-sm p-4 overflow-y-auto min-h-screen">
                        <div @click.outside="open = false"
                             class="bg-white rounded-xl p-6 max-w-full sm:max-w-lg w-full relative shadow-xl my-auto">
                            <button @click="open = false"
                                    class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition">
                                ✕
                            </button>
                            <h3 class="text-lg font-bold text-purple-700 mb-4">Pratinjau Lampiran</h3>

                            <template x-if="fileUrl && fileType === 'image'">
                                <img :src="fileUrl" alt="Preview" class="w-full h-auto rounded shadow"/>
                            </template>

                            <template x-if="fileUrl && fileType === 'pdf'">
                                <iframe :src="fileUrl" class="w-full h-96 border rounded"></iframe>
                            </template>

                            <template x-if="fileUrl && ['zip', 'doc', 'docx', 'rar', 'xlsx', 'xls'].includes(fileType)">
                                <div class="text-center space-y-2">
                                    <svg class="mx-auto w-12 h-12 text-purple-500" fill="none" stroke="currentColor"
                                         stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4 16V4a2 2 0 012-2h6l6 6v8a2 2 0 01-2 2H6a2 2 0 01-2-2z"/>
                                    </svg>
                                    <p class="text-gray-700 font-semibold">File <span x-text="fileType.toUpperCase()"></span> tidak dapat dipreview.</p>
                                    <a :href="fileUrl" download
                                       class="bg-purple-600 text-white px-4 py-2 rounded-full hover:bg-purple-700 transition">
                                        Download File
                                    </a>
                                </div>
                            </template>

                            <template x-if="!fileUrl">
                                <p class="text-gray-500 text-sm">Tidak ada lampiran.</p>
                            </template>
                        </div>
                    </div>

                <div x-show="open && previewText" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
                    <div @click.outside="open = false"
                         class="bg-white rounded-xl p-6 max-w-full sm:max-w-xl w-full relative shadow-xl">
                        <button @click="open = false"
                                class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition">✕
                        </button>
                        <h2 class="text-lg font-bold text-purple-700 mb-2">Detail Tanggapan</h2>
                        <p x-text="previewText" class="break-words whitespace-pre-wrap text-gray-800"></p>
                    </div>
                </div>


                {{-- Modal Error --}}
                    <div x-show="notifOpen" x-cloak
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-500"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         x-init="$watch('notifOpen', value => {
         if (value) setTimeout(() => notifOpen = false, 3000);
     })"
                     class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm transition-opacity duration-500">
                    <div
                        class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4 transform transition-all duration-500"
                        @click.outside="notifOpen = false">
                        <svg class="w-12 h-12 mx-auto text-red-500" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="text-xl font-semibold text-red-600">Gagal!</h2>
                        <p class="text-gray-600 text-sm" x-text="notifMessage"></p>
                    </div>
                </div>


                <div x-show="successOpen"
                     x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">

                    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"
                         x-transition:enter="transition-opacity ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition-opacity ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"></div>

                    <div class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4 relative z-10"
                         x-transition:enter="transition ease-out duration-300 transform"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-200 transform"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95">
                        <svg class="w-12 h-12 mx-auto text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <h2 class="text-xl font-semibold text-green-600">Sukses!</h2>
                        <p class="text-gray-600 text-sm" x-text="successMessage"></p>
                    </div>
                </div>


            </section>

@endsection
