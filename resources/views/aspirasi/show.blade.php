<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen p-4 md:p-8 font-sans text-slate-900">

    <!--/**
     * ini adalah halaman untuk menampilkan detail dari sebuah aspirasi yang telah dibuat. 
       Halaman ini menampilkan informasi lengkap tentang aspirasi, termasuk kategori, lokasi kejadian, isi aspirasi, lampiran foto (jika ada), serta status dan tanggapan dari pihak sekolah. 
       Halaman ini juga menyediakan opsi bagi admin untuk memperbarui status aspirasi dan memberikan tanggapan jika diperlukan. 
       Pengguna biasa dapat melihat detail aspirasi mereka sendiri, sementara admin dapat melihat detail semua aspirasi yang masuk.
     */-->

    <div class="max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('aspirasi.index') }}" class="p-2 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-slate-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Detail Aspirasi, oleh nis: {{ $aspirasi->nis }}</h1>
                <p class="text-sm text-slate-500">Dikirim pada {{ $aspirasi->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif


        <!--/**
     * ini adalah bagian utama dari halaman show.blade.php yang menampilkan detail lengkap dari sebuah aspirasi. 
       Bagian ini terdiri dari dua kolom utama: kolom kiri yang menampilkan informasi aspirasi seperti kategori, lokasi kejadian, isi aspirasi, dan lampiran foto, serta kolom kanan yang menampilkan status saat ini dari aspirasi dan panel pemrosesan untuk admin jika status aspirasi belum selesai. 
       Kolom kiri memberikan gambaran lengkap tentang aspirasi yang diajukan, sementara kolom kanan memberikan informasi tentang status pemrosesan aspirasi dan memungkinkan admin untuk memperbarui status serta memberikan tanggapan jika diperlukan.
     */-->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Informasi Aspirasi -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-4">Informasi Laporan</h2>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Kategori</p>
                                <p class="text-sm font-medium text-slate-900">{{ $aspirasi->kategori?->nama_kategori ?? 'Umum' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Lokasi Kejadian</p>
                                <p class="text-sm font-medium text-slate-900">{{ $aspirasi->lokasi }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Keterangan / Isi Aspirasi</p>
                            <div class="p-4 bg-slate-50 rounded-xl text-slate-700 text-sm leading-relaxed border border-slate-100 mb-4">
                                {!! nl2br(e($aspirasi->ket)) !!}
                            </div>

                            @if($aspirasi->foto)
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Lampiran Bukti (Foto)</p>
                            <div class="border border-slate-200 rounded-xl overflow-hidden cursor-zoom-in group max-w-sm">
                                <a href="{{ asset('storage/' . $aspirasi->foto) }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ asset('storage/' . $aspirasi->foto) }}" alt="Lampiran Bukti" class="w-full h-auto max-h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-4">Riwayat Tanggapan (Feedback)</h2>
                    <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">
                        {!! nl2br(e($aspirasi->statusAspirasi?->feedback ?? 'Belum ada tanggapan untuk aspirasi ini.')) !!}
                    </div>
                </div>
            </div>

           <!-- /**
     * ini adalah bagian yang menampilkan status saat ini dari aspirasi dan panel pemrosesan untuk admin jika status aspirasi belum selesai. 
       Bagian ini memberikan informasi visual tentang status aspirasi, seperti apakah masih menunggu diproses, sedang diproses, atau sudah selesai. 
       Jika pengguna yang sedang login adalah admin dan status aspirasi belum selesai, maka akan ditampilkan panel pemrosesan yang memungkinkan admin untuk memperbarui status aspirasi dan memberikan tanggapan atau solusi terkait aspirasi tersebut.
     */-->

            <!-- Panel Status & Aksi -->
            <div class="space-y-6">
                <!-- Status Saat Ini -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <h2 class="text-sm font-bold text-slate-900 mb-4">Status Aspirasi</h2>
                    
                    @php
                        $status = strtolower($aspirasi->statusAspirasi?->status ?? 'menunggu');
                        $statusData = [
                            'menunggu' => ['color' => 'rose', 'label' => 'Menunggu Diproses'],
                            'proses' => ['color' => 'amber', 'label' => 'Sedang Diproses'],
                            'selesai' => ['color' => 'emerald', 'label' => 'Selesai'],
                        ][$status] ?? ['color' => 'slate', 'label' => ucfirst($status)];
                        $color = $statusData['color'];
                    @endphp
                    
                    <div class="flex items-center gap-3 p-4 bg-{{ $color }}-50 rounded-xl border border-{{ $color }}-100">
                        <div class="w-3 h-3 rounded-full bg-{{ $color }}-500"></div>
                        <span class="font-bold text-{{ $color }}-700">{{ $statusData['label'] }}</span>
                    </div>
                </div>

                <!-- Panel Pemrosesan (Hanya Admin) -->
                @if (auth()->user()->role === 'admin' && $status !== 'selesai')
                <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100 shadow-sm">
                    <h2 class="text-sm font-bold text-blue-900 mb-4">Pemrosesan Admin</h2>
                    
                    <form action="{{ route('aspirasi.status.update', $aspirasi->id_pelaporan) }}" method="POST" class="space-y-4">
                        @csrf @method('PATCH')
                        
                        <div>
                            <label class="block text-xs font-bold text-blue-800 uppercase tracking-wider mb-2">Perbarui Status</label>
                            <select name="status" class="w-full px-3 py-2 text-sm rounded-lg border border-blue-200 bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none">
                                @if ($status === 'menunggu')
                                    <option value="proses">Proses Laporan Ini</option>
                                    <option value="selesai">Tandai Selesai Langsung</option>
                                @elseif ($status === 'proses')
                                    <option value="selesai">Tandai Selesai</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-blue-800 uppercase tracking-wider mb-2">Tambahkan Tanggapan (Feedback)</label>
                            <textarea name="feedback" rows="4" required placeholder="Tuliskan pesan tanggapan atau solusi..." class="w-full px-3 py-2 text-sm rounded-lg border border-blue-200 bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none resize-none"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                            Kirim Pemrosesan
                        </button>
                    </form>
                </div>
                @endif

                <!-- Panel Feedback (Siswa) -->
                @if (auth()->user()->role !== 'admin' && $status !== 'selesai')
                <div class="bg-amber-50 p-6 rounded-2xl border border-amber-100 shadow-sm mt-6">
                    <h2 class="text-sm font-bold text-amber-900 mb-4">Balas / Beri Tanggapan</h2>
                    
                    <form action="{{ route('aspirasi.feedback.user', $aspirasi->id_pelaporan) }}" method="POST" class="space-y-4">
                        @csrf 
                        
                        <div>
                            <label class="block text-xs font-bold text-amber-800 uppercase tracking-wider mb-2">Pesan Anda</label>
                            <textarea name="feedback" rows="3" required placeholder="Tuliskan pesan atau tambahan keterangan untuk admin..." class="w-full px-3 py-2 text-sm rounded-lg border border-amber-200 bg-white focus:ring-2 focus:ring-amber-600 focus:border-amber-600 outline-none resize-none"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full py-2.5 bg-amber-600 text-white text-sm font-bold rounded-xl hover:bg-amber-700 transition-colors shadow-sm">
                            Kirim Tanggapan
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

    </div>
</body>
</html>