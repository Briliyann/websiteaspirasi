<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aspirasi </title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-900 font-sans">

    <!--/**
     * ini adalah halaman yang menampilkan riwayat aspirasi yang telah dibuat oleh pengguna. Halaman ini menampilkan daftar semua laporan aspirasi yang telah masuk ke sistem, termasuk tanggal, lokasi, keterangan, lampiran foto (jika ada), status, dan feedback dari admin (jika sudah ada). 
       Pengguna dapat melihat detail setiap aspirasi dengan mengklik tombol "Lihat Detail". 
       Jika pengguna memiliki peran admin, mereka juga dapat mengubah status laporan dan memberikan umpan balik langsung kepada siswa melalui halaman ini. 
     */-->


    <nav class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="bg-slate-900 text-white p-1.5 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight">AspirasiSiswa</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700 transition-colors">logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Riwayat Aspirasi</h1>
                <p class="text-sm text-slate-500 mt-1">Daftar semua laporan yang telah masuk ke sistem.</p>
            </div>
            
            @if (auth()->user()->role !== 'admin')
            <a href="{{ route('aspirasi.create') }}" class="inline-flex items-center px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-800 transition-all shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Aspirasi Baru
            </a>
            @endif
        </div>

        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if (auth()->user()->role === 'admin')
        <div class="mb-8 p-6 bg-blue-50 border border-blue-100 rounded-2xl flex items-center gap-4">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-xl hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04 Pelajari more 0c.343 0 .677.03 1.002.088a11.967 11.967 0 017.616 5.616l.1.1.1-.1A11.967 11.967 0 0112 12a11.967 11.967 0 017.616 5.616l.1.1.1-.1A11.967 11.967 0 0112 12c.343 0 .677.03 1.002.088"></path></svg>
            </div>
            <div>
                <h2 class="font-bold text-blue-900">Mode Administrator Aktif</h2>
                <p class="text-sm text-blue-700">Anda dapat mengubah status laporan dan memberikan umpan balik langsung kepada siswa.</p>
            </div>
        </div>
        @endif


        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-4 font-semibold text-slate-700">Tanggal</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Lokasi</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Keterangan</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 text-center">Lampiran</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Status</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Feedback</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 text-center">Aksi / Proses</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($aspirasis as $aspirasi)
                        @php
                            $status = strtolower($aspirasi->statusAspirasi?->status ?? 'menunggu');
                            $statusClasses = [
                                'menunggu' => 'bg-rose-50 text-rose-600 border-rose-100',
                                'proses' => 'bg-amber-50 text-amber-600 border-amber-100',
                                'selesai' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            ][$status] ?? 'bg-slate-50 text-slate-600';
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-slate-500 font-medium">
                                {{ $aspirasi->created_at?->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $aspirasi->lokasi }}
                                <div class="text-xs text-slate-400 font-normal mt-0.5">Kategori: {{ $aspirasi->kategori?->nama_kategori ?? 'Umum' }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs truncate">
                                {{ $aspirasi->ket }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($aspirasi->foto)
                                    <a href="{{ asset('storage/' . $aspirasi->foto) }}" target="_blank" rel="noopener noreferrer" class="inline-block group" title="Lihat ukuran penuh">
                                        <img src="{{ asset('storage/' . $aspirasi->foto) }}" alt="Bukti Foto" class="w-12 h-12 rounded-lg bg-slate-100 object-cover border border-slate-200 group-hover:scale-110 transition-transform duration-200 shadow-sm mx-auto">
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400 font-medium">Kosong</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClasses }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-500 italic max-w-sm whitespace-pre-wrap">
                                {!! nl2br(e($aspirasi->statusAspirasi?->feedback ?? 'Belum ada tanggapan')) !!}
                            </td>
                            
                            <td class="px-6 py-4 align-top text-center w-1/5 min-w-[120px]">
                                @if (auth()->user()->role === 'admin')
                                <a href="{{ route('aspirasi.show', $aspirasi->id_pelaporan) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-[11px] font-bold rounded-lg hover:bg-blue-700 transition-colors shadow-sm w-full mb-1">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    LIHAT & PROSES
                                </a>
                                @else
                                <a href="{{ route('aspirasi.show', $aspirasi->id_pelaporan) }}" class="inline-flex items-center justify-center px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-700 hover:bg-slate-200 text-[11px] font-bold rounded-lg transition-colors shadow-sm w-full mb-1">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    DETAIL
                                </a>
                                @if ($status === 'menunggu')
                                <a href="{{ route('aspirasi.edit', $aspirasi->id_pelaporan) }}" class="inline-flex items-center justify-center px-3 py-1.5 bg-amber-500 text-white text-[11px] font-bold rounded-lg hover:bg-amber-600 transition-colors shadow-sm w-full">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    UBAH
                                </a>
                                @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="100%" class="px-6 py-12 text-center">
                                <p class="text-slate-400 font-medium">Tidak ada data aspirasi ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="mt-auto py-8 text-center text-slate-400 text-xs">
        &copy; 2026 Sistem Aspirasi Siswa 
    </footer>
</body>
</html>