<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Aspirasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-900 font-sans">

   <!-- /**
     * ini adalah halaman dashboard yang ditampilkan setelah pengguna berhasil login. Halaman ini menyambut pengguna dengan pesan selamat datang dan menampilkan beberapa statistik terkait aspirasi yang telah dibuat, seperti total aspirasi, jumlah aspirasi yang menunggu diproses, sedang diproses, dan sudah selesai. 
       Dashboard ini juga menyediakan tombol untuk membuat aspirasi baru (hanya untuk pengguna biasa) dan melihat riwayat aspirasi. 
       Selain itu, terdapat navigasi di bagian atas yang menampilkan nama pengguna dan peran mereka, serta tombol untuk logout. 
     */-->

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="bg-slate-900 text-white p-1.5 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight">AspirasiSiswa</span>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-slate-500">{{ Auth::user()->role }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700 transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>


    <!--/**
     * ini adalah bagian utama dari halaman dashboard yang menampilkan statistik terkait aspirasi yang telah dibuat. 
       Bagian ini terdiri dari beberapa kartu yang menampilkan total aspirasi, jumlah aspirasi yang menunggu diproses, sedang diproses, dan sudah selesai. 
       Setiap kartu memiliki ikon yang sesuai dengan statusnya, serta warna yang berbeda untuk memberikan informasi visual yang jelas kepada pengguna tentang status aspirasi mereka.   
     */-->

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-sm font-medium text-slate-500">Selamat datang kembali,</p>
                <h1 class="text-3xl font-bold text-slate-900">Dashboard Anda</h1>
            </div>
            
            <div class="flex gap-3">
                @if (auth()->user()->role !== 'admin')
                <a href="{{ route('aspirasi.create') }}" class="inline-flex items-center px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-800 transition-all shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Buat Aspirasi
                </a>
                @endif
                <a href="{{ route('aspirasi.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-50 transition-all shadow-sm">
                    Riwayat
                </a>
            </div>
        </div>

      <!--  /**
     * ini adalah bagian yang menampilkan statistik berdasarkan kategori aspirasi. 
       Bagian ini menampilkan jumlah aspirasi untuk setiap kategori yang ada, memberikan gambaran kepada pengguna tentang jenis aspirasi yang paling sering diajukan. 
       Setiap kategori ditampilkan dalam sebuah kartu dengan nama kategori dan jumlah aspirasi yang terkait dengan kategori tersebut.
     */-->

        

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Aspirasi</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-3xl font-bold text-slate-900">{{ $totalAspirasi }}</h3>
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Menunggu</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-3xl font-bold text-rose-600">{{ $jumlahMenunggu }}</h3>
                    <div class="p-2 bg-rose-50 text-rose-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dalam Proses</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-3xl font-bold text-amber-600">{{ $jumlahProses }}</h3>
                    <div class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Selesai</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-3xl font-bold text-emerald-600">{{ $jumlahSelesai }}</h3>
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Berdasarkan Kategori</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($aspirasiPerKategori as $kat)
                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-700">{{ $kat['nama_kategori'] }}</span>
                    <span class="px-2.5 py-1 text-xs font-bold bg-slate-100 text-slate-600 rounded-lg">{{ $kat['count'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-slate-900 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-xl shadow-slate-200">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-slate-800 rounded-full opacity-50"></div>
            
            <div class="relative z-10">
                <h2 class="text-2xl font-bold mb-4">Halo, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-slate-400 max-w-xl leading-relaxed">
                    Terima kasih telah berpartisipasi dalam meningkatkan kualitas sekolah. Suara Anda sangat berarti bagi kami. Gunakan tombol di atas untuk melihat riwayat atau membuat laporan baru.
                </p>
                <div class="mt-8 flex items-center gap-4 text-sm font-medium">
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-auto py-8 text-center text-slate-400 text-xs">
        &copy; 2026 Sistem Aspirasi Siswa 
    </footer>
</body>
</html>