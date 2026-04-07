<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin </title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6 font-sans">

   <!-- /**
     * ini adalah halaman login khusus untuk administrator. Halaman ini menampilkan formulir login yang meminta username dan password admin untuk masuk ke dashboard admin. 
       Formulir ini mengirimkan data ke route 'admin.login.submit' untuk diproses lebih lanjut. Jika terjadi kesalahan saat login, seperti username atau password yang salah, maka akan ditampilkan pesan error di atas formulir. 
       Halaman ini dirancang dengan tampilan yang sederhana dan profesional, menggunakan Tailwind CSS untuk styling, dan memberikan pengalaman pengguna yang baik bagi administrator yang ingin mengakses dashboard admin.
     */-->

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-slate-900 text-white rounded-2xl mb-4 shadow-lg shadow-slate-200">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Login Administrator</h2>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-xs font-medium flex items-center gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="username" class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-slate-100 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2 ml-1">
                        <label for="password" class="block text-xs font-bold uppercase tracking-widest text-slate-500">Password</label>
                    </div>
                    <input type="password" name="password" id="password" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-slate-100 focus:border-slate-900 outline-none transition-all text-sm">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3.5 rounded-xl hover:bg-slate-800 active:scale-[0.98] transition-all shadow-md shadow-slate-200">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-xs text-slate-400">
            Sistem Aspirasi Siswa &copy; 2026. <br/>
            Hanya admin yang diperbolehkan masuk.
        </p>
    </div>

</body>
</html>