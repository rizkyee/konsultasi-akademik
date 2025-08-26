@extends('layouts.dosen')

@section('dosen-content')
    <script>
        // Pastikan $formattedKonsultasi ini berisi data konsultasi
        // dengan properti 'file' (URL penuh) dan 'type' (misal: 'image', 'pdf', 'zip')
        const konsultasiItems = @json($formattedKonsultasi);
    </script>

    <section x-data="{
        open: false, // Untuk modal detail konsultasi (balas)
        previewOpen: false, // Untuk modal pratinjau global yang muncul di atas modal detail
        showSuccessModal: false,
        showErrorModal: false,
        errorMessage: '',


        fileUrl: '', // Akan memegang URL lampiran untuk modal pratinjau
        fileType: '', // Akan memegang TIPE lampiran untuk modal pratinjau

        selected: {
            id: null,
            nama: '',
            nim: '',
            deskripsi: '',
            file: '', // Properti ini masih berguna untuk menyimpan URL file asli dari item
            type: '', // Properti ini masih berguna untuk menyimpan tipe file asli dari item
            status: '',
            tanggapan: '',
            judul: '',
            is_replied: false
        },
        search: '',
        filter: '',
        items: konsultasiItems,

        showDetail(item) {
            this.open = true; // Buka modal detail konsultasi (modal balas)
            this.selected = { ...item }; // Salin semua properti item ke selected
this.original = {
    tanggapan: item.tanggapan || '',
    status: item.status || '',
};

            // Siapkan data untuk modal pratinjau saat detail konsultasi dibuka
            if (item.file) {
                this.fileUrl = item.file; // Asumsi item.file sudah berupa URL lengkap dari controller
                this.fileType = item.type; // Asumsi item.type sudah berupa 'image', 'pdf', 'zip', dll.
            } else {
                this.fileUrl = '';
                this.fileType = '';
            }
        },

        openGlobalPreviewModal() {
            // Fungsi ini hanya perlu membuka modal pratinjau,
            // karena 'fileUrl' dan 'fileType' sudah diisi oleh showDetail()
            this.previewOpen = true;
        },

        get filteredItems() {
            return this.items.filter(i =>
                (this.filter === '' || (this.filter === 'updated' && i.updated)) &&
                (this.search === '' || i.topik.toLowerCase().includes(this.search.toLowerCase()) ||
                 i.judul.toLowerCase().includes(this.search.toLowerCase()) ||
                 i.nama.toLowerCase().includes(this.search.toLowerCase()) ||
                 i.nim.toLowerCase().includes(this.search.toLowerCase()))
            );
        },
submitForm() {
    const tanggapanTrimmed = this.selected.tanggapan.trim();
    const statusTrimmed = this.selected.status.trim();

    if (!tanggapanTrimmed) {
        this.errorMessage = 'Input tidak boleh kosong.';
        this.showErrorModal = true;
        return;
    }

if (statusTrimmed === 'menunggu') {
    if (this.selected.is_replied) {
        this.errorMessage = 'Tidak dapat mengubah status menjadi Menunggu setelah konsultasi dibalas.';
    } else {
        this.errorMessage = 'Silakan ubah status menjadi Disetujui atau Ditolak sebelum mengirim balasan konsultasi.';
    }
    this.showErrorModal = true;
    return;
}


    // Cek apakah dalam mode edit dan tidak ada perubahan sama sekali
    if (this.selected.is_replied &&
        tanggapanTrimmed === (this.original.tanggapan || '').trim() &&
        statusTrimmed === (this.original.status || '').trim()) {
        this.errorMessage = 'Tidak ada perubahan pada data.';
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
        if (!response.ok) throw new Error('Gagal menyimpan tanggapan');
        return response.json().catch(() => ({}));
    })
    .then(() => {
this.showSuccessModal = true;
this.open = false;

setTimeout(() => {
    this.showSuccessModal = false;
    window.location.reload();
}, 2500);

    })
    .catch(() => {
        this.errorMessage = 'Terjadi kesalahan saat menyimpan.';
        this.showErrorModal = true;
    });
}
}">

        <div>
            <h1 class="text-xl font-bold text-purple-700">Konsultasi Masuk</h1>
            <p class="text-sm text-gray-500">Daftar konsultasi terbaru yang diajukan oleh mahasiswa untuk ditinjau.</p>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-2">
            <div class="flex gap-2 flex-wrap">
                <button @click="filter = ''"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === '' ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                    Semua
                </button>
                <button @click="filter = 'updated'"
                        class="px-4 py-1 rounded-full text-sm font-medium"
                        :class="filter === 'updated' ? 'bg-blue-600 text-white' : 'bg-blue-100 text-blue-800 hover:bg-blue-200'">
                    Diperbarui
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
                    <h2 class="text-purple-700 font-semibold">Konsultasi Masuk</h2>
                    <p class="text-sm text-gray-500"> Anda dapat mengedit Balasan konsultasi yang telah anda kirim ke
                        Mahasiswa
                        dalam waktu 60 menit setelah pengiriman.
                    </p>
                </div>
            </div>

            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                <tr>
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
                <template x-for="item in filteredItems" :key="item.id">
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3">
                            <span x-text="`${item.tanggal} ${item.jam}`"></span>
                        </td>
                        <td class="px-6 py-3" x-text="item.nim"></td>
                        <td class="px-6 py-3" x-text="item.nama"></td>
                        <td class="px-6 py-3">
                            <span x-text="item.topik"></span>
                            <template x-if="item.updated">
                            </template>
                        </td>
                        <td class="px-6 py-3">
                            <span x-text="item.judul"></span>
                            <template x-if="item.updated">
                                <span
                                    class="ml-2 px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">Diperbarui</span>
                            </template>
                        </td>
                        <td class="px-6 py-3">
                            <span
                                class="px-2 py-1 text-xs rounded-full capitalize"
                                :class="{
                                    'bg-yellow-100 text-yellow-800': item.status === 'menunggu',
                                    'bg-green-100 text-green-800': item.status === 'disetujui',
                                    'bg-red-100 text-red-800': item.status === 'ditolak'
                                }"
                                x-text="item.status">
                            </span>
                        </td>

                        <td class="px-6 py-3">
                            <template x-if="item.is_replied && item.editable">
                                <button @click.prevent="showDetail(item)"
                                        class="inline-flex items-center gap-1 text-blue-600 hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M11 5h4M7 5h.01M17 5a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h10z"/>
                                    </svg>
                                    Edit
                                </button>
                            </template>

                            <template x-if="item.is_replied && !item.editable">
                                <span class="text-gray-400 text-xs italic">Sudah dibalas (waktu edit habis)</span>
                            </template>

                            <template x-if="!item.is_replied">
                                <button @click.prevent="showDetail(item)"
                                        class="inline-flex items-center gap-1 text-purple-600 hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15.172 7l-6.586 6.586a2 2 0 002.828 2.828L18 10.828"/>
                                    </svg>
                                    Balas
                                </button>
                            </template>
                        </td>
                    </tr>
                </template>
                <template x-if="filteredItems.length === 0">
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada konsultasi masuk.</td>
                    </tr>
                </template>
                </tbody>
            </table>
        </div>

        {{-- Modal Detail Konsultasi (Balas Dosen) --}}
        <div x-show="open" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur">
            <div @click.outside="open = false; previewOpen = false;"
                 class="bg-white rounded-2xl p-6 max-w-xl w-full relative shadow-xl space-y-5">
                <button @click="open = false; previewOpen = false;"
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

                {{-- Bagian Lampiran di Modal Detail Konsultasi --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Lampiran</h3>
                    <template x-if="fileUrl"> {{-- Menggunakan fileUrl global yang disiapkan showDetail() --}}
                        <a :href="fileUrl"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-purple-600 hover:underline">
                            Lihat File Lampiran
                        </a>

                    </template>
                    <template x-if="!fileUrl"> {{-- Jika tidak ada fileUrl --}}
                        <p class="text-gray-500 text-sm"> Tidak ada lampiran </p>
                    </template>
                </div>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Balas Konsultasi</label>
                        <textarea x-model="selected.tanggapan" name="tanggapan" rows="3"
                                  class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 bg-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:outline-none"
                                  placeholder="Tulis tanggapan Anda..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Ubah Status</label>
                        <select x-model="selected.status" name="status"
                                class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 bg-white focus:ring-2 focus:ring-purple-500 focus:outline-none">
                            <option value="menunggu">Menunggu</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="bg-purple-600 text-white px-5 py-2 rounded-full hover:bg-purple-700 transition font-semibold"
                                x-text="selected.is_replied ? 'Edit Data' : 'Balas Konsultasi'">
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Pratinjau Lampiran (GLOBAL UNTUK DOSEN) --}}
        {{-- Modal ini akan menampilkan pratinjau gambar atau PDF, atau opsi download untuk file lain --}}
        <div x-show="previewOpen" x-cloak
             class="fixed inset-0 z-[60] flex items-center justify-center bg-black/75 backdrop-blur-sm p-4">
            <div @click.outside="previewOpen = false"
                 class="bg-white rounded-xl p-6 max-w-full sm:max-w-lg w-full relative shadow-xl">
                <button @click="previewOpen = false"
                        class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition">
                    ✕
                </button>
                <h3 class="text-lg font-bold text-purple-700 mb-4">Pratinjau Lampiran</h3>
                {{-- Menggunakan fileUrl dan fileType global yang telah diatur --}}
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
                        <p class="text-gray-700 font-semibold">File <span x-text="fileType.toUpperCase()"></span> tidak
                            dapat dipreview.</p>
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

        <!-- Modal Sukses -->
        <!-- Modal Sukses Balas / Edit (Tanpa Tombol OK, full Tailwind + Alpine) -->
        <div
            x-show="showSuccessModal"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 transition-opacity duration-300"
            @keydown.escape.window="showSuccessModal = false"
        >
            <div
                class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4 transform transition-all duration-300 scale-95"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
            >
                <svg class="w-12 h-12 mx-auto text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <h2 class="text-xl font-semibold text-green-600">Sukses!</h2>
                <p class="text-gray-600 text-sm" x-text="selected.is_replied ? 'Edit berhasil disimpan!' : 'Konsultasi berhasil dibalas!'"></p>
            </div>
        </div>

        <!-- Modal Error -->
        <div x-show="showErrorModal" x-cloak class="fixed inset-0 flex items-center justify-center z-[999] bg-black/50">
            <div class="bg-white rounded-xl shadow-xl p-6 w-80 text-center">
                <h3 class="text-red-600 font-bold text-lg">Gagal!</h3>
                <p class="text-gray-600 text-sm mt-2" x-text="errorMessage"></p>
                <button @click="showErrorModal = false"
                        class="mt-4 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                    Tutup
                </button>
            </div>
        </div>

    </section>
@endsection
