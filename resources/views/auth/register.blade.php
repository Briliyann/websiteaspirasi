<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">

   <!-- /**
     * ini adalah halaman registrasi untuk pengguna baru (siswa). Halaman ini menampilkan formulir pendaftaran yang meminta NIS, kelas, nama lengkap, email, password, dan konfirmasi password untuk membuat akun baru. 
       Formulir ini mengirimkan data ke route 'register.submit' untuk diproses lebih lanjut. Jika terjadi kesalahan saat pendaftaran, seperti NIS yang sudah terdaftar atau password yang tidak cocok, maka akan ditampilkan pesan error di atas formulir. 
       Halaman ini dirancang dengan tampilan yang sederhana dan ramah pengguna, menggunakan Tailwind CSS untuk styling, dan memberikan pengalaman pengguna yang baik bagi siswa yang ingin mendaftar akun baru.
     */-->

    <div class="w-full max-w-lg">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-900 text-white rounded-xl mb-4 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">Buat Akun Baru</h2>
            <p class="text-slate-500 text-sm mt-1">Lengkapi data diri Anda untuk mendaftar</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            @if ($errors->any())
                <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                @csrf
                
                <div class="sm:col-span-1">
                    <label for="nis" class="block text-sm font-semibold text-slate-700 mb-1.5">NIS</label>
                    <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required autofocus
                        placeholder="Contoh: 12345"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="sm:col-span-1">
                    <label for="kelas" class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas</label>
                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" required
                        placeholder="XII RPL 1"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="nama@sekolah.sch.id"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="sm:col-span-1">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="sm:col-span-1">
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="••••••••"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="sm:col-span-2 pt-2">
                    <button type="submit" class="w-full bg-slate-900 text-white font-semibold py-3 rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-sm text-slate-500">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-slate-900 hover:underline">Masuk</a>
        </p>
    </div>

</body>
</html>