<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">

   <!-- /**
     * ini adalah halaman login untuk pengguna biasa (siswa). Halaman ini menampilkan formulir login yang meminta NIS dan kelas pengguna untuk masuk ke dashboard mereka. 
       Formulir ini mengirimkan data ke route 'login.submit' untuk diproses lebih lanjut. Jika terjadi kesalahan saat login, seperti NIS atau kelas yang salah, maka akan ditampilkan pesan error di atas formulir. 
       Halaman ini dirancang dengan tampilan yang sederhana dan ramah pengguna, menggunakan Tailwind CSS untuk styling, dan memberikan pengalaman pengguna yang baik bagi siswa yang ingin mengakses dashboard mereka.
     */-->

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-900 text-white rounded-xl mb-4 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">Selamat Datang</h2>
            <p class="text-slate-500 text-sm mt-1">Silakan masuk menggunakan akun NIS Anda</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="nis" class="block text-sm font-semibold text-slate-700 mb-1.5">NIS</label>
                    <input 
                        type="text" id="nis" name="nis" required autofocus
                        placeholder="Masukkan NIS"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm"
                    >
                </div>

                <div>
                    <label for="kelas" class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas</label>
                    <input 
                        type="text" id="kelas" name="kelas" required
                        placeholder="Masukkan Kelas"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 outline-none transition-all text-sm"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                        <span class="text-xs text-slate-600">Ingat saya</span>
                    </label>
                    <a href="#" class="text-xs font-medium text-slate-900 hover:underline">Lupa password?</a>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white font-semibold py-2.5 rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center mt-8 text-sm text-slate-500">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-bold text-slate-900 hover:underline">Daftar</a>
        </p>
    </div>

</body>
</html>