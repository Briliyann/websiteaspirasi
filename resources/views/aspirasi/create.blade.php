<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Aspirasi | Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen p-4 md:p-8 font-sans text-slate-900">

        <!--/**
        * ini adalah halaman untuk membuat aspirasi baru. Halaman ini hanya dapat diakses oleh pengguna dengan peran selain admin. 
        Halaman ini menampilkan formulir yang meminta pengguna untuk mengisi kategori aspirasi, lokasi kejadian, isi aspirasi, dan lampiran foto (opsional). 
        Setelah formulir disubmit, data akan dikirim ke route 'aspirasi.store' untuk diproses dan disimpan di database. 
        Jika pengguna dengan peran admin mencoba mengakses halaman ini, mereka akan melihat pesan bahwa halaman ini khusus untuk siswa dan admin hanya dapat mengelola data melalui Dashboard.
        */-->
    
        <div class="max-w-3xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Buat Aspirasi</h1>
                    <p class="text-sm text-slate-500">Sampaikan masukan atau keluhan Anda</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                        Kembali
                    </a>
                    <a href="{{ route('aspirasi.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                        Riwayat
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                            logout
                        </button>
                    </form>
                </div>
            </div>
    
            @if (session('status'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif
    
            @if ($errors->any())
                <

    <div class="max-w-3xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Buat Aspirasi</h1>
                <p class="text-sm text-slate-500">Sampaikan masukan atau keluhan Anda</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    Kembali
                </a>
                <a href="{{ route('aspirasi.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    Riwayat
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                        logout
                    </button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif


        @if (auth()->user()->role !== 'admin')
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIS Anda</label>
                        <input 
                            type="text" value="{{ auth()->user()->nis }}" readonly
                            class="w-full px-4 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-500 text-sm cursor-not-allowed"
                        >
                    </div>

                    <div>
                        <label for="id_kategori" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Aspirasi</label>
                        <select 
                            id="id_kategori" name="id_kategori" required
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm bg-white"
                        >
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('id_kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="lokasi" class="block text-sm font-semibold text-slate-700 mb-1.5">Lokasi Kejadian / Objek</label>
                        <input 
                            type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" required
                            placeholder="Contoh: Kantin, Ruang Kelas, atau Lapangan"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm"
                        >
                    </div>

                    <div>
                        <label for="ket" class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Aspirasi</label>
                        <textarea 
                            id="ket" name="ket" rows="5" required
                            placeholder="Tuliskan detail aspirasi Anda di sini..."
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm"
                        >{{ old('ket') }}</textarea>
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-semibold text-slate-700 mb-1.5">Lampirkan Foto (Opsional)</label>
                        <input 
                            type="file" id="foto" name="foto" accept="image/*"
                            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm bg-white file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100"
                        >
                        <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG, JPEG. Maksimal ukuran 2MB.</p>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full md:w-auto px-8 py-3 bg-slate-900 text-white font-semibold rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @else
        
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-8 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 text-blue-600 rounded-full mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="text-lg font-bold text-blue-900">Mode Administrator</h2>
            <p class="text-blue-700 text-sm mt-1">Halaman ini khusus untuk siswa. Admin hanya dapat mengelola data melalui Dashboard.</p>
        </div>
        @endif

        <footer class="mt-12 text-center text-xs text-slate-400">
            &copy; 2026 Sistem Aspirasi Siswa - UKK Project
        </footer>
    </div>

</body>
</html>