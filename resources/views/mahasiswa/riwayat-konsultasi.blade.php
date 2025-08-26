@extends('layouts.mahasiswa')

@section('mahasiswa-content')
    <section class="px-4 "
             x-data="{
    fullDetailModalOpen: false,
    editFormModalOpen: false,
    previewOpen: false,
    showSuccessModal: false,
    successMessage: '',
    showErrorModal: false,
    errorMessage: '',

    fileUrl: '',
    fileType: '',

    selected: {
        id: null,
        tanggal: '',
        jam: '',
        nim: '',
        nama: '',
        topik: '',
        judul: '',
        deskripsi: '',
        status: '',
        jam_status: '',
        tanggapan: '',
        file: '',
        type: '',
        is_replied: false,
        editable: false,
        updated_by_dosen: false
    },

    // Form edit
    editData: {
        id: null,
        topik: '',
        judul: '',
        deskripsi: '',
        lampiran: ''
    },
    originalEditData: {
        topik: '',
        judul: '',
        deskripsi: '',
        lampiran: ''
    },
    newAttachmentSelected: false,
    editAction: '',

    // Filter & Pagination
    search: '',
    filter: '',
    items: [],
    currentPage: 1,
    itemsPerPage: 10,

    init() {
        this.fetchConsultationData();
            setInterval(() => this.fetchConsultationData(), 60000); // auto refresh tiap 60 detik
    },

    fetchConsultationData() {
        fetch('{{ route('mahasiswa.konsultasi.detail') }}')
            .then(res => {
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(data => {
                this.items = Array.isArray(data.data) ? data.data : [];
                this.currentPage = 1;
            })
            .catch(error => {
                console.error(error);
                this.errorMessage = 'Gagal memuat data konsultasi.';
                this.showErrorModal = true;
                this.items = [];
            });
    },

get filteredItems() {
    return this.items.filter(i => {
        const matchStatus =
            this.filter === '' ||
            i.status === this.filter ||
(this.filter === 'diedit_dosen' && (i.updated_by_dosen === true || i.updated_by_dosen == 1))

        const matchSearch =
            this.search === '' ||
            i.topik.toLowerCase().includes(this.search.toLowerCase()) ||
            i.judul.toLowerCase().includes(this.search.toLowerCase());

        return matchStatus && matchSearch;
    });
},


    get paginatedItems() {
        const start = (this.currentPage - 1) * this.itemsPerPage;
        const end = start + this.itemsPerPage;
        return this.filteredItems.slice(start, end);
    },

    get totalPages() {
        return Math.ceil(this.filteredItems.length / this.itemsPerPage);
    },

    showFullDetailModal(item) {
        this.fullDetailModalOpen = true;
        this.selected = { ...item };
        this.fileUrl = item.file || '';
        this.fileType = item.type || '';
    },

    openEditFormModal(item) {
        if (!item.editable) {
            this.errorMessage = 'Konsultasi tidak dapat diedit.';
            this.showErrorModal = true;
            return;
        }

        this.editFormModalOpen = true;
        this.editData = {
            id: item.id,
            topik: item.topik,
            judul: item.judul,
            deskripsi: item.deskripsi,
            lampiran: item.file
        };
        this.originalEditData = { ...this.editData };
        this.newAttachmentSelected = false;
        this.editAction = `/mahasiswa/konsultasi/${item.id}`;
    },

    handleNewAttachmentChange(event) {
        this.newAttachmentSelected = event.target.files.length > 0;
    },

    openGlobalPreviewModal(file, type) {
        this.fileUrl = file;
        const ext = type.toLowerCase();
        if (ext.includes('image')) this.fileType = 'image';
        else if (ext.includes('pdf')) this.fileType = 'pdf';
        else if (['zip','rar','doc','docx','xls','xlsx'].includes(ext)) this.fileType = ext;
        else this.fileType = 'other';
        this.previewOpen = true;
    },

    closeGlobalPreviewModal() {
        this.previewOpen = false;
    },

    async submitEditForm(event) {
        event.preventDefault();

        const textUnchanged =
            this.editData.topik === this.originalEditData.topik &&
            this.editData.judul === this.originalEditData.judul &&
            this.editData.deskripsi.trim() === this.originalEditData.deskripsi.trim();

        const fileInput = event.target.querySelector('input[type=file]');
        const fileChanged = fileInput && fileInput.files.length > 0;

        if (textUnchanged && !fileChanged) {
            this.errorMessage = 'Tidak ada perubahan data.';
            this.showErrorModal = true;
            return;
        }

        const formData = new FormData(event.target);

        try {
            const response = await fetch(this.editAction, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menyimpan data.');
            }

            this.successMessage = result.message || 'Data berhasil disimpan!';
            this.showSuccessModal = true;
            this.editFormModalOpen = false;

            this.search = '';
            this.filter = '';
            this.currentPage = 1;
            this.fetchConsultationData();

            setTimeout(() => {
                this.showSuccessModal = false;
            }, 2500);

        } catch (error) {
            console.error(error);
            this.errorMessage = error.message || 'Terjadi kesalahan saat menyimpan.';
            this.showErrorModal = true;
        }
    }
}"
    >

        <div>
            <h1 class="text-xl font-bold text-purple-700">Riwayat Konsultasi</h1>
            <p class="text-sm text-gray-500">Kelola informasi dan pantau riwayat konsultasi akademik Anda.</p>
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
                <button @click="filter = 'diedit_dosen'"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === 'diedit_dosen' ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-800 hover:bg-indigo-200'">
                    Diedit Dosen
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
                       placeholder="Cari (topik, judul)..."
                       class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-300 placeholder-gray-400 text-sm text-gray-800"/>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-x-auto mt-4">
            <div class="bg-purple-50 px-6 py-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <div>
                    <h2 class="text-purple-700 font-semibold">Riwayat Konsultasi</h2>
                    <p class="text-sm text-gray-500">Kelola informasi dan pantau riwayat konsultasi akademik Anda.</p>
                </div>
            </div>

            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-6 py-3">NO</th>
                    <th class="px-6 py-3">Tanggal Kirim</th>
                    <th class="px-6 py-3">Topik</th>
                    <th class="px-6 py-3">Judul Topik</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Jam Status</th>
                    <th class="px-6 py-3">Tanggapan</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-200">
                <template x-if="paginatedItems.length > 0">
                    <template x-for="(item, index) in paginatedItems" :key="item.id || `item-${index}`">
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3" x-text="(currentPage - 1) * itemsPerPage + index + 1"></td>
                            <td class="px-6 py-3" x-text="`${item.tanggal} ${item.jam}`"></td>
                            <td class="px-6 py-3" x-text="item.topik"></td>
                            <td class="px-6 py-3 whitespace-normal">
                                <span x-text="item.judul"></span>

                                <template x-if="item.updated_by_dosen">
                                    <span class="ml-2 px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700">Diedit Dosen</span>
                                </template>
                            </td>

                            <td class="px-6 py-3">
                            <span class="px-2 py-1 text-xs rounded-full capitalize"
                                  :class="{
                                    'bg-yellow-100 text-yellow-800': item.status === 'menunggu',
                                    'bg-green-100 text-green-800': item.status === 'disetujui',
                                    'bg-red-100 text-red-800': item.status === 'ditolak'
                                  }"
                                  x-text="item.status">
                            </span>
                            </td>
                            <td class="px-6 py-3" x-text="item.jam_status"></td>
                            <td class="px-6 py-3" x-text="item.tanggapan"></td>

                            <td class="px-6 py-3">
                                <div class="flex flex-col items-start space-y-1">
                                    <!-- Tombol Detail -->
                                    <button @click.prevent="showFullDetailModal(item)"
                                            class="inline-flex items-center gap-1 text-green-600 hover:text-green-800 hover:underline text-xs">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                        </svg>
                                        Detail
                                    </button>

                                    <!-- Tombol Edit atau Status -->
                                    <template x-if="item.editable">
                                        <button @click.prevent="openEditFormModal(item)"
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 hover:underline text-xs">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-4.586-9.414a2 2 0 112.828 2.828L11 15l-4 1 1-4 7.414-7.414z"/>
                                            </svg>
                                            Edit
                                        </button>
                                    </template>
                                    <template x-if="!item.editable">
                                        <span class="text-gray-400 text-xs italic">Waktu edit habis</span>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </template>
                </template>
                <template x-if="paginatedItems.length === 0">
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada riwayat konsultasi.</td>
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


        <div x-show="editFormModalOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto min-h-screen">
            <div @click.outside="editFormModalOpen = false"
                 class="bg-white rounded-xl p-6 max-w-full sm:max-w-xl w-full relative shadow-xl my-auto">
                <button @click="editFormModalOpen = false"
                        class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition">✕
                </button>
                <h2 class="text-xl font-semibold text-purple-700 mb-4">Edit Konsultasi</h2>
                <form @submit.prevent="submitEditForm" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT') {{-- Penting untuk HTTP PUT request --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Topik</label>
                        <select name="topik" x-model="editData.topik"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded text-gray-800
                        focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                            <option value="Umum">Umum</option>
                            <option value="KRS">KRS</option>
                            <option value="Akademik">Akademik</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Lainnya">Lainnya</option>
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
                            <a :href="editData.lampiran"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-purple-600 hover:underline text-sm">
                                Lihat Lampiran Sebelumnya
                            </a>
                        </template>
                        <template x-if="!editData.lampiran">
                            <p class="text-gray-500 text-sm mt-1">Tidak ada lampiran sebelumnya</p>
                        </template>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lampiran Baru (Opsional)</label>
                        <input type="file" name="lampiran_baru" x-ref="lampiranBaru" @change="handleNewAttachmentChange"
                               class="w-full mt-1 px-4 py-2 border border-gray-300 rounded text-gray-800
                       focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti lampiran.</p>
                        <p class="text-xs text-gray-500 mt-1">Ukuran Maks: 5MB. Format: PDF, DOCX, ZIP, RAR, JPG, PNG,
                            WEBP.</p>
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


        <div x-show="fullDetailModalOpen" x-cloak
             class="fixed inset-0 z-[70] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto min-h-screen">
            <div @click.outside="fullDetailModalOpen = false"
                 class="bg-white rounded-xl p-6 max-w-2xl w-full relative shadow-xl my-auto">
                <button @click="fullDetailModalOpen = false"
                        class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition text-xl">✕
                </button>
                <h3 class="text-lg font-bold text-purple-700 mb-4 border-b pb-2">Detail Konsultasi</h3>

                <div class="space-y-4 text-gray-700">
                    <p><strong>Tanggal/Jam Kirim:</strong> <span x-text="`${selected.tanggal} ${selected.jam}`"></span>
                    </p>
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
                        <template x-if="selected.tanggapan && selected.tanggapan !== '-'">
                            <p x-text="selected.tanggapan" class="whitespace-pre-wrap"></p>
                        </template>
                        <template x-if="!selected.tanggapan || selected.tanggapan === '-'">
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
                <p class="text-gray-600 text-sm" x-text="successMessage"></p>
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
