@extends('layouts.dosen')

@section('dosen-content')
    <script>
        const konsultasiItems = @json($formattedKonsultasi);
    </script>

    <section class="px-4 "
             x-data="{
                    replyEditModalOpen: false,
                    fullDetailModalOpen: false,
                    previewOpen: false,
                    showSuccessModal: false,
                    showErrorModal: false,
                    errorMessage: '',

                    fileUrl: '',
                    fileType: '',

                    selected: {
                        id: null,
                        nama: '',
                        nim: '',
                        deskripsi: '',
                        file: '',
                        type: '',
                        status: '',
                        tanggapan: '',
                        judul: '',
                        topik: '',
                        is_replied: false,
                        editable: false
                    },
                    original: {
                        tanggapan: '',
                        status: '',
                    },
                    search: '',
                    filter: '',
                    items: konsultasiItems,

                    currentPage: 1,
                    itemsPerPage: 10,


                    showReplyEditModal(item) {
                        this.replyEditModalOpen = true;
                        this.selected = { ...item };
                        this.original = { // Simpan nilai asli tanggapan dan status untuk cek perubahan
                            tanggapan: item.tanggapan || '',
                            status: item.status || '',
                        };


                        if (item.file) {
                            this.fileUrl = item.file;
                            this.fileType = item.type;
                        } else {
                            this.fileUrl = '';
                            this.fileType = '';
                        }
                    },


                    showFullDetailModal(item) {
                        this.fullDetailModalOpen = true;
                        this.selected = { ...item };
                        if (item.file) {
                            this.fileUrl = item.file;
                            this.fileType = item.type;
                        } else {
                            this.fileUrl = '';
                            this.fileType = '';
                        }
                    },


        openTableAttachmentPreview(file, type) {
        this.fileUrl = file;
        this.fileType = type;
        this.previewOpen = true;
        },


        openGlobalPreviewModal() {
        this.previewOpen = true;
        },


        get filteredItems() {
        return this.items.filter((i) =>
        (this.filter === '' || i.status === this.filter ||
        (this.filter === 'updated_mahasiswa' && i.updated_by_mahasiswa)
        ) &&
        (this.search === '' ||
        i.topik.toLowerCase().includes(this.search.toLowerCase()) ||
        i.judul.toLowerCase().includes(this.search.toLowerCase()) ||
        i.nama.toLowerCase().includes(this.search.toLowerCase()) ||
        i.nim.toLowerCase().includes(this.search.toLowerCase()))
        );
        },


        get paginatedItems() {
        const startIndex = (this.currentPage - 1) * this.itemsPerPage;
        const endIndex = startIndex + this.itemsPerPage;
        return this.filteredItems.slice(startIndex, endIndex);
        },


        get totalPages() {
        return Math.ceil(this.filteredItems.length / this.itemsPerPage);
        },


        submitForm() {
        const tanggapanTrimmed = this.selected.tanggapan.trim();
        const statusTrimmed = this.selected.status.trim();

        if (!tanggapanTrimmed) {
        this.errorMessage = 'Balasan konsultasi tidak boleh kosong.';
        this.showErrorModal = true;
        return;
        }

        if (statusTrimmed === 'menunggu' && this.selected.is_replied) {
        this.errorMessage = 'Tidak dapat mengubah status menjadi Menunggu setelah konsultasi dibalas.';
        this.showErrorModal = true;
        return;
        }

        if (statusTrimmed === 'menunggu' && !this.selected.is_replied) {
        this.errorMessage = 'Silakan ubah status menjadi Disetujui atau Ditolak sebelum mengirim balasan konsultasi.';
        this.showErrorModal = true;
        return;
        }

        if (this.selected.is_replied &&
        tanggapanTrimmed === (this.original.tanggapan || '').trim() &&
        statusTrimmed === (this.original.status || '').trim()) {
        this.errorMessage = 'Tidak ada perubahan yang terdeteksi.';
        this.showErrorModal = true;
        return;
        }

        fetch(`/dosen/konsultasi/${this.selected.id}`, {
        method: 'POST',
        headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
        },
        body: JSON.stringify({
        tanggapan: tanggapanTrimmed,
        status: statusTrimmed,
        _method: 'PUT'
        })
        })
        .then(response => {
        if (!response.ok) {
        return response.json().then(err => { throw new Error(err.message || 'Gagal menyimpan tanggapan'); });
        }
        return response.json().catch(() => ({}));
        })
        .then(() => {
        this.showSuccessModal = true;
        this.replyEditModalOpen = false; // Tutup modal balasan/edit

        setTimeout(() => {
        this.showSuccessModal = false;
        window.location.reload();
        }, 2500);
        })
        .catch(error => {
        this.errorMessage = error.message || 'Terjadi kesalahan saat menyimpan.';
        this.showErrorModal = true;
        });
        }
        }">

        <div>
            <h1 class="text-xl font-bold text-purple-700">Detail Konsultasi</h1>
            <p class="text-sm text-gray-500">Lihat informasi lengkap dan tanggapan atas konsultasi yang diajukan
                mahasiswa.</p>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-2">
            <div class="flex gap-2 flex-wrap">
                <button @click="filter = ''"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === '' ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                    Semua
                </button>
                <button @click="filter = 'menunggu'"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === 'menunggu' ? 'bg-yellow-500 text-white' : 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200'">
                    Menunggu
                </button>
                <button @click="filter = 'disetujui'"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === 'disetujui' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-800 hover:bg-green-200'">
                    Disetujui
                </button>
                <button @click="filter = 'ditolak'"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === 'ditolak' ? 'bg-red-600 text-white' : 'bg-red-100 text-red-800 hover:bg-red-200'">
                    Ditolak
                </button>
                <button @click="filter = 'updated_mahasiswa'"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === 'updated_mahasiswa' ? 'bg-blue-600 text-white' : 'bg-blue-100 text-blue-800 hover:bg-blue-200'">
                    Diperbarui Mahasiswa
                </button>
            </div>

            <div class="relative w-full sm:w-72">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21 21l-4.35-4.35m0 0A7 7 0 103.5 10a7 7 0 0013.15 6.65z"/>
                        </svg>
                    </span>
                <input type="text"
                       x-model="search"
                       placeholder="Cari (topik, nama, nim, judul)..."
                       class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-300 placeholder-gray-400 text-sm text-gray-800"/>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-x-auto mt-4">
            <div class="bg-purple-50 px-6 py-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M20 13V5a2 2 0 00-2-2H6a2 2 0 00-2 2v8m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4m0 0l4 4m12-4l-4 4"/>
                </svg>
                <div>
                    <h2 class="text-purple-700 font-semibold">Riwayat Konsultasi</h2>
                    <p class="text-sm text-gray-500">
                        Ini adalah daftar lengkap semua konsultasi yang pernah Anda tangani.
                        Anda dapat mengedit balasan dalam waktu 60 menit setelah pengiriman.
                    </p>
                </div>
            </div>
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Tanggal Jam</th>
                    <th class="px-6 py-3">NIM</th>
                    <th class="px-6 py-3">Mahasiswa</th>
                    <th class="px-6 py-3">Topik</th>
                    <th class="px-6 py-3">Judul Topik</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-200">
                <template x-for="(item, index) in paginatedItems" :key="item.id">
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3" x-text="(currentPage - 1) * itemsPerPage + index + 1"></td>
                        <td class="px-6 py-3">
                            <span x-text="`${item.tanggal} ${item.jam}`"></span>
                        </td>
                        <td class="px-6 py-3" x-text="item.nim"></td>
                        <td class="px-6 py-3" x-text="item.nama"></td>
                        <td class="px-6 py-3">
                            <span x-text="item.topik"></span>
                        </td>
                        <td class="px-6 py-3 whitespace-normal">
                            <span x-text="item.judul"></span>
                            <template x-if="item.updated_by_mahasiswa">
                                <span class="ml-2 px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">Diperbarui Mahasiswa</span>
                            </template>
                        </td>
                        <td class="px-6 py-3">
                                <span class="px-2 py-1 text-xs rounded-full capitalize"
                                      :class="{
                                          'bg-yellow-100 text-yellow-800': item.status === 'menunggu',
                                          'bg-green-100 text-green-800': item.status === 'disetujui',
                                          'bg-red-100 text-red-800': item.status === 'ditolak'
                                      }"
                                      x-text="item.status"></span>
                        </td>

                        <td class="px-6 py-3 flex flex-col space-y-1">
                            <button @click.prevent="showFullDetailModal(item)"
                                    class="inline-flex items-center gap-1 text-green-600 hover:text-green-800 hover:underline text-xs"> {{-- Warna tombol Detail diubah menjadi hijau --}}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                Detail
                            </button>
                            <template x-if="item.is_replied && item.editable">
                                <button @click.prevent="showReplyEditModal(item)"
                                        class="inline-flex items-center gap-1 text-blue-600 hover:underline text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-4.586-9.414a2 2 0 112.828 2.828L11 15l-4 1 1-4 7.414-7.414z"/>
                                    </svg>
                                    Edit
                                </button>
                            </template>

                            <template x-if="!item.is_replied">
                                <button @click.prevent="showReplyEditModal(item)"
                                        class="inline-flex items-center gap-1 text-purple-600 hover:underline text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15.172 7l-6.586 6.586a2 2 0 002.828 2.828L18 10.828"/>
                                    </svg>
                                    Balas
                                </button>
                            </template>
                            <template x-if="item.is_replied && !item.editable">
                                <span class="text-gray-400 text-xs italic">Waktu Edit Habis</span>
                            </template>
                        </td>
                    </tr>
                </template>
                <template x-if="filteredItems.length === 0">
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada konsultasi yang sesuai.
                        </td>
                    </tr>
                </template>
                </tbody>
            </table>
        </div>

        <div x-show="totalPages > 1" class="flex justify-center items-center gap-4 mt-4 py-2">
            <button @click="currentPage = Math.max(1, currentPage - 1)" :disabled="currentPage === 1"
                    class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                Sebelumnya
            </button>
            <span class="text-sm text-gray-700">Halaman <span x-text="currentPage"></span> dari <span
                    x-text="totalPages"></span></span>
            <button @click="currentPage = Math.min(totalPages, currentPage + 1)" :disabled="currentPage === totalPages"
                    class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                Berikutnya
            </button>
        </div>


        <div x-show="replyEditModalOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto min-h-screen"> {{-- Menambahkan min-h-screen --}}
            <div @click.outside="replyEditModalOpen = false; previewOpen = false;"
                 class="bg-white rounded-2xl p-6 max-w-xl w-full relative shadow-xl space-y-5 my-auto">
                <button @click="replyEditModalOpen = false; previewOpen = false;"
                        class="absolute top-2 right-2 text-gray-400 hover:text-red-500 transition text-xl">✕
                </button>

                <div class="flex items-center gap-2 border-b pb-3">
                    <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <h2 class="text-lg font-bold text-purple-700"
                        x-text="selected.is_replied ? 'Edit Konsultasi' : 'Balas Konsultasi'"></h2>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <p><span class="font-semibold text-gray-800">Nama:</span> <span x-text="selected.nama"></span></p>
                    <p><span class="font-semibold text-gray-800">NIM:</span> <span x-text="selected.nim"></span></p>
                </div>
                <div class="bg-purple-50 border-l-4 border-purple-500 p-4 rounded">
                    <p class="text-sm text-gray-700" x-text="selected.deskripsi"></p>
                </div>

                {{-- Bagian Lampiran di dalam Modal Balasan/Edit Konsultasi --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Lampiran</h3>
                    <template x-if="fileUrl">
                        <a :href="fileUrl"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-purple-600 hover:underline inline-flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.814a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.102 1.101m-1.721 2.802a.75.75 0 00-.036 1.053l.926.925a.75.75 0 001.06-.036l.925-.926a.75.75 0 00-.036-1.06l-.926-.925a.75.75 0 00-1.059.036z"></path>
                            </svg>
                            Lihat File Lampiran
                        </a>
                        <button @click="openGlobalPreviewModal()"
                                class="ml-2 text-gray-500 hover:text-purple-700 text-xs px-2 py-1 rounded-full bg-gray-100">
                            Pratinjau
                        </button>
                    </template>
                    <template x-if="!fileUrl">
                        <p class="text-gray-500 text-sm"> Tidak ada lampiran </p>
                    </template>
                </div>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label for="tanggapan" class="block text-sm font-semibold text-gray-700 mb-1">Balas
                            Konsultasi</label>
                        <textarea x-model="selected.tanggapan" id="tanggapan" name="tanggapan" rows="3"
                                  class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF6A00]"
                                  placeholder="Tulis tanggapan Anda..."
                                  :readonly="selected.is_replied && !selected.editable"></textarea>
                        <template x-if="selected.is_replied && !selected.editable">
                            <p class="text-xs text-gray-500 mt-1">Anda tidak dapat mengedit balasan ini karena sudah
                                melewati batas waktu edit.</p>
                        </template>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-1">Ubah Status</label>
                        <select x-model="selected.status" id="status" name="status"
                                class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-[#FF6A00]"
                                :disabled="selected.is_replied && !selected.editable">
                            <option value="menunggu">Menunggu</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                        <template x-if="selected.is_replied && !selected.editable">
                            <p class="text-xs text-gray-500 mt-1">Anda tidak dapat mengubah status ini karena sudah
                                melewati batas waktu edit.</p>
                        </template>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="bg-purple-600 text-white px-5 py-2 rounded-full hover:bg-purple-700 transition font-semibold"
                                x-text="selected.is_replied ? 'Edit Balasan' : 'Kirim Balasan'"
                                :disabled="selected.is_replied && !selected.editable">
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <div x-show="fullDetailModalOpen" x-cloak
             class="fixed inset-0 z-[70] flex items-center justify-center bg-black/75 backdrop-blur-sm p-4 overflow-y-auto min-h-screen"> {{-- Menambahkan min-h-screen --}}
            <div @click.outside="fullDetailModalOpen = false"
                 class="bg-white rounded-xl p-6 max-w-2xl w-full relative shadow-xl my-auto">
                <button @click="fullDetailModalOpen = false"
                        class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition text-xl">✕
                </button>
                <h3 class="text-lg font-bold text-purple-700 mb-4 border-b pb-2">Detail Konsultasi</h3>

                <div class="space-y-4 text-gray-700">
                    <p><strong>Tanggal/Jam:</strong> <span x-text="`${selected.tanggal} ${selected.jam}`"></span></p>
                    <p><strong>Mahasiswa:</strong> <span x-text="selected.nama"></span> (<span
                            x-text="selected.nim"></span>)</p>
                    <p><strong>Topik:</strong> <span x-text="selected.topik"></span></p>
                    <p><strong>Judul Topik:</strong> <span x-text="selected.judul"></span></p>
                    <p><strong>Status:</strong>
                        <span class="px-2 py-1 text-xs rounded-full capitalize"
                              :class="{
                                      'bg-yellow-100 text-yellow-800': selected.status === 'menunggu',
                                      'bg-green-100 text-green-800': selected.status === 'disetujui',
                                      'bg-red-100 text-red-800': selected.status === 'ditolak'
                                  }"
                              x-text="selected.status"></span>
                        <template x-if="selected.updated_by_mahasiswa">
                            <span class="ml-2 px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">Diperbarui Mahasiswa</span>
                        </template>
                        <template x-if="selected.updated_by_dosen">
                            <span
                                class="ml-2 px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700">Diedit Dosen</span>
                        </template>
                    </p>
                    <p><strong>Deskripsi:</strong></p>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 max-h-48 overflow-y-auto">
                        <p x-text="selected.deskripsi" class="whitespace-pre-wrap"></p>
                    </div>

                    <p><strong>Tanggapan Dosen:</strong></p>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 max-h-48 overflow-y-auto">
                        <template x-if="selected.tanggapan">
                            <p x-text="selected.tanggapan" class="whitespace-pre-wrap"></p>
                        </template>
                        <template x-if="!selected.tanggapan">
                            <p class="text-gray-500 italic">Belum ada tanggapan.</p>
                        </template>
                    </div>

                    <div>
                        <h4 class="text-base font-semibold text-gray-700 mb-2">Lampiran:</h4>
                        <template x-if="fileUrl">
                            <a :href="fileUrl"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-purple-600 hover:underline inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.814a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.102 1.101m-1.721 2.802a.75.75 0 00-.036 1.053l.926.925a.75.75 0 001.06-.036l.925-.926a.75.75 0 00-.036-1.06l-.926-.925a.75.75 0 00-1.059.036z"></path>
                                </svg>
                                Lihat File Lampiran
                            </a>
                            <button @click="openGlobalPreviewModal()"
                                    class="ml-2 text-gray-500 hover:text-purple-700 text-xs px-2 py-1 rounded-full bg-gray-100">
                                Pratinjau
                            </button>
                        </template>
                        <template x-if="!fileUrl">
                            <p class="text-gray-500 text-sm"> Tidak ada lampiran </p>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showSuccessModal" x-cloak
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-500"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-init="$watch('showSuccessModal', value => {
         if (value) setTimeout(() => showSuccessModal = false, 3000);
     })"
             class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm transition-opacity duration-500">

            <div
                class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4 transform transition-all duration-500"
                @click.outside="showSuccessModal = false">
                <svg class="w-12 h-12 mx-auto text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <h2 class="text-xl font-semibold text-green-600">Sukses!</h2>
                <p class="text-gray-600 text-sm" x-text="selected.is_replied ? 'Edit berhasil disimpan!' : 'Konsultasi berhasil dibalas!'"></p>
            </div>
        </div>




        <div x-show="showErrorModal" x-cloak
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-500"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-init="$watch('showErrorModal', value => {
         if (value) setTimeout(() => showErrorModal = false, 3000);
     })"
             class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm transition-opacity duration-500">
            <div
                class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4 transform transition-all duration-500"
                @click.outside="showErrorModal = false">
                <svg class="w-12 h-12 mx-auto text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-red-600">Gagal!</h2>
                <p class="text-gray-600 text-sm" x-text="errorMessage"></p>
            </div>
        </div>

    </section>
@endsection
