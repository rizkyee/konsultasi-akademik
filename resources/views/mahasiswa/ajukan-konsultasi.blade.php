@extends('layouts.mahasiswa')

@section('mahasiswa-content')
    <section class="px-4 space-y-6">

        <div>
            <h1 class="text-xl font-bold text-purple-700">Ajukan Konsultasi</h1>
            <p class="text-sm text-gray-500">Isi form berikut untuk mengajukan konsultasi akademik ke dosen wali Anda.</p>
        </div>


        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                <strong>Ada kesalahan pada input:</strong>
                <ul class="mt-1 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <div class="bg-purple-50 px-6 py-4 flex items-center gap-2 rounded-t-xl">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12h6m-6 4h6m2 4H7a2 2 0 01-2-2V6a2 2 0 012-2h3l1 2h6a2 2 0 012 2v12a2 2 0 01-2 2z"/>
            </svg>
            <h2 class="text-purple-700 font-semibold">Form Ajukan Konsultasi</h2>
        </div>


        <form action="{{ route('mahasiswa.konsultasi.simpan') }}" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-b-xl shadow-md p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf


            <div class="md:col-span-2">
                <label for="topik" class="block font-medium text-gray-700 mb-1">Topik Konsultasi</label>
                <select id="topik" name="topik"
                        class="w-full border @error('topik') border-red-500 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-gray-700 focus:ring-[#FF6A00] focus:outline-none focus:ring-2">
                    <option disabled {{ old('topik') ? '' : 'selected' }}>Pilih Topik</option>
                    <option {{ old('topik') == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option {{ old('topik') == 'KRS' ? 'selected' : '' }}>KRS</option>
                    <option {{ old('topik') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                    <option {{ old('topik') == 'Keuangan' ? 'selected' : '' }}>Keuangan</option>
                    <option {{ old('topik') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('topik')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="md:col-span-2">
                <label for="judul" class="block font-medium text-gray-700 mb-1">Judul Konsultasi</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                       placeholder="Contoh: Pengajuan KRS Semester Genap"
                       class="w-full border @error('judul') border-red-500 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-gray-700 focus:ring-[#FF6A00] focus:outline-none focus:ring-2">
                @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="md:col-span-2">
                <label for="deskripsi" class="block font-medium text-gray-700 mb-1">Deskripsi Konsultasi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5"
                          placeholder="Jelaskan permasalahan akademik Anda secara lengkap..."
                          class="w-full border @error('deskripsi') border-red-500 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-gray-700 focus:ring-[#FF6A00] focus:outline-none focus:ring-2">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="md:col-span-2">
                <label for="lampiran" class="block font-medium text-gray-700 mb-1">Lampiran (opsional)</label>
                <input type="file" id="lampiran" name="lampiran"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:text-sm file:font-semibold
                          file:bg-[#FF6A00]/90 file:text-white hover:file:bg-orange-600 transition">
                <p class="text-xs text-gray-500 mt-1">Unggah file pendukung seperti screenshot atau PDF.</p>
                @error('lampiran')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="md:col-span-2 pt-2">
                <button type="submit"
                        class="bg-gradient-to-r from-purple-600 to-blue-500 hover:from-purple-700 hover:to-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow-lg transform hover:scale-105 transition duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 4v16l16-8L4 4z" />
                    </svg>
                    Kirim Konsultasi
                </button>
            </div>
        </form>


        @if(session('success'))
            <div
                x-data="{
            showSuccessModal: true,
            successMessage: @js(session('success'))
        }"
                x-init="$watch('showSuccessModal', value => {
            if (value) setTimeout(() => showSuccessModal = false, 3000);
        })"
            >
                <div x-show="showSuccessModal" x-cloak
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm transition-opacity duration-500">

                    <div class="bg-white rounded-xl shadow-xl p-6 w-96 text-center space-y-4 transform transition-all duration-500"
                         @click.outside="showSuccessModal = false">
                        <svg class="w-12 h-12 mx-auto text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <h2 class="text-xl font-semibold text-green-600">Sukses!</h2>
                        <p class="text-gray-600 text-sm" x-text="successMessage"></p>
                    </div>
                </div>
            </div>
        @endif


    </section>
@endsection
