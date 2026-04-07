<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aspirasi | Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen p-4 md:p-8 font-sans text-slate-900">

        <!--/**
        * ini adalah halaman untuk mengedit data aspirasi yang sudah dibuat sebelumnya. Halaman ini hanya dapat diakses oleh pengguna dengan peran selain admin. 
        Halaman ini menampilkan formulir yang sudah terisi dengan data aspirasi yang ingin diedit, seperti kategori aspirasi, lokasi kejadian, isi aspirasi, dan foto lampiran (jika ada). 
        Pengguna dapat mengubah data tersebut sesuai kebutuhan dan menyimpan perubahan dengan menekan tombol "Simpan Perubahan".-->
        <!-- Jika pengguna dengan peran admin mencoba mengakses halaman ini, mereka akan melihat pesan bahwa halaman ini khusus untuk siswa dan admin hanya dapat mengelola data melalui Dashboard. -->

    <div class="max-w-3xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <div class="inline-block px-2.5 py-1 mb-2 rounded-lg bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider"> Edit</div>
                <h1 class="text-2xl font-bold text-slate-800">Ubah Data Aspirasi</h1>
                <p class="text-sm text-slate-500">ID Laporan: <span class="font-mono text-slate-700 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $aspirasi->id_pelaporan }}</span></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('aspirasi.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    Kembali
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('aspirasi.update', $aspirasi->id_pelaporan) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIS Anda</label>
                            <input 
                                type="text" value="{{ $aspirasi->nis }}" readonly
                                class="w-full px-4 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-500 text-sm cursor-not-allowed"
                            >
                        </div>

                        <div>
                            <label for="id_kategori" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Aspirasi</label>
                            <select 
                                id="id_kategori" name="id_kategori" required
                                class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all text-sm bg-white"
                            >
                                <option value="" disabled>Pilih Kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ (old('id_kategori') ?? $aspirasi->id_kategori) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="lokasi" class="block text-sm font-semibold text-slate-700 mb-1.5">Lokasi Kejadian / Objek</label>
                        <input 
                            type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $aspirasi->lokasi) }}" required
                            placeholder="Contoh: Kantin, Ruang Kelas, atau Lapangan"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all text-sm"
                        >
                    </div>

                    <div>
                        <label for="ket" class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Aspirasi</label>
                        <textarea 
                            id="ket" name="ket" rows="5" required
                            placeholder="Tuliskan detail aspirasi Anda di sini..."
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all text-sm"
                        >{{ old('ket', $aspirasi->ket) }}</textarea>
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Foto Lampiran (Opsional)</label>
                        @if($aspirasi->foto)
                            <div class="mb-3 text-sm text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200">
                                <span class="block mb-2 font-medium">Foto saat ini:</span>
                                <img src="{{ asset('storage/' . $aspirasi->foto) }}" alt="Current Foto" class="h-20 w-auto rounded border border-slate-200">
                                <p class="text-xs text-slate-400 mt-2">Pilih file baru jika ingin mengganti. Jika tidak ada file baru yang dipilih, foto yang lama tetap dipertahankan.</p>
                            </div>
                        @else
                            <p class="text-xs text-slate-500 mb-2 italic">Belum ada foto yang dilampirkan pada laporan ini.</p>
                        @endif
                        
                        <input 
                            type="file" id="foto" name="foto" accept="image/*"
                            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all text-sm bg-white file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100"
                        >
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                        <button type="submit" class="px-8 py-2.5 bg-amber-500 text-white text-sm font-bold rounded-xl hover:bg-amber-600 transition-colors shadow-sm">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('aspirasi.index') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <footer class="mt-12 text-center text-xs text-slate-400">
            &copy; 2026 Sistem Aspirasi Siswa
        </footer>
    </div>
</body>
</html>