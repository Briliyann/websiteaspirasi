<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AspirasiStatus;
use App\Models\KategoriAspirasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AspirasiController extends Controller
{
	public function index(): View
	{
		$user = auth()->user();

		$query = Aspirasi::query()->with(['statusAspirasi', 'kategori']);

		if ($user->role !== 'admin') {
			$query->where('nis', $user->nis);
		}

		$aspirasis = $query->latest('created_at')->get();

		return view('aspirasi.index', [
			'aspirasis' => $aspirasis,
		]);
	}

	public function show(string $idPelaporan): View
	{
		$aspirasi = Aspirasi::query()
			->with(['statusAspirasi', 'kategori'])
			->where('id_pelaporan', $idPelaporan)
			->firstOrFail();

		// Jika bukan admin dan bukan pemilik aspirasi, tolak akses
		$user = auth()->user();
		if ($user->role !== 'admin' && $user->nis !== $aspirasi->nis) {
			abort(403, 'Unauthorized action.');
		}

		return view('aspirasi.show', [
			'aspirasi' => $aspirasi,
		]);
	}

	// Fungsi untuk menampilkan form pembuatan aspirasi baru

	public function create(): View
	{
		$kategoris = KategoriAspirasi::all();
		return view('aspirasi.create', compact('kategoris'));
	}

	// Fungsi untuk menyimpan aspirasi baru ke database

	public function store(Request $request): RedirectResponse
	{
		$user = $request->user(); // pastikan pengguna sudah login dan dapat diakses melalui $request->user()

		$validated = $request->validate([
			'id_kategori' => ['required', 'exists:kategori_aspirasis,id'],
			'lokasi' => ['required', 'string', 'max:255'],
			'ket' => ['required', 'string', 'max:2000'],
			'foto' => ['nullable', 'image', 'max:2048'], // foto bersifat opsional, maks 2MB
		]); // validasi input dari form, termasuk validasi untuk file foto jika ada

		$fotoPath = null;
		if ($request->hasFile('foto')) {
			$fotoPath = $request->file('foto')->store('aspirasi', 'public');
		} // jika ada file foto yang diunggah, simpan file tersebut ke storage dan dapatkan path-nya

		$inputAspirasi = Aspirasi::create([
			'id_pelaporan' => $this->generateIdPelaporan(),
			'nis' => $user->nis,
			'id_kategori' => $validated['id_kategori'],
			'lokasi' => $validated['lokasi'],
			'ket' => $validated['ket'],
			'foto' => $fotoPath,
		]);

		// Alur lanjutan: setiap input aspirasi dibuatkan status awal di tabel aspirasi.
		AspirasiStatus::create([
			'id_pelaporan' => $inputAspirasi->id_pelaporan,
			'status' => 'menunggu',
			'id_kategori' => $validated['id_kategori'],
			'feedback' => null,
		]);

		return redirect()
			->route('aspirasi.index')
			->with('status', 'Aspirasi berhasil dikirim dan masuk ke tabel aspirasi.');
			 // setelah menyimpan aspirasi baru, redirect ke halaman index aspirasi dengan pesan sukses
	}

	public function edit(string $idPelaporan): View
	{
		$aspirasi = Aspirasi::query()
			->with(['statusAspirasi', 'kategori'])
			->where('id_pelaporan', $idPelaporan)
			->firstOrFail(); // ambil data aspirasi berdasarkan id_pelaporan, sertakan relasi statusAspirasi dan kategori untuk digunakan di view

		$user = auth()->user();
		// Hanya siswa pembuat (atau admin)
		if ($user->role !== 'admin' && $user->nis !== $aspirasi->nis) {
			abort(403, 'Unauthorized action.');
		}

		$status = strtolower($aspirasi->statusAspirasi?->status ?? 'menunggu');// ambil status aspirasi, jika tidak ada status, anggap sebagai 'menunggu'
		if ($status !== 'menunggu' && $user->role !== 'admin') // hanya aspirasi dengan status 'menunggu' yang bisa diedit oleh siswa, admin tetap bisa edit meskipun statusnya bukan 'menunggu'
		 {
			abort(403, 'Hanya aspirasi dengan status "menunggu" yang bisa diedit.');
		}

		$kategoris = KategoriAspirasi::all();// ambil semua kategori aspirasi untuk ditampilkan di dropdown kategori pada form edit
		return view('aspirasi.edit', compact('aspirasi', 'kategoris'));// tampilkan form edit aspirasi dengan data aspirasi yang sudah diambil dan daftar kategori untuk dropdown
	}

	public function update(Request $request, string $idPelaporan): RedirectResponse // fungsi untuk memperbarui data aspirasi yang sudah ada berdasarkan id_pelaporan
	{
		$aspirasi = Aspirasi::query()->where('id_pelaporan', $idPelaporan)->firstOrFail();// ambil data aspirasi berdasarkan id_pelaporan
		
		$user = $request->user();//	 pastikan pengguna sudah login dan dapat diakses melalui $request->user()
		if ($user->role !== 'admin' && $user->nis !== $aspirasi->nis) {
			abort(403, 'Unauthorized action.');// hanya siswa pembuat (atau admin) yang bisa memperbarui aspirasi
		}

		$status = strtolower($aspirasi->statusAspirasi?->status ?? 'menunggu'); // ambil status aspirasi, jika tidak ada status, anggap sebagai 'menunggu'
		if ($status !== 'menunggu' && $user->role !== 'admin') {
			abort(403, 'Hanya aspirasi dengan status "menunggu" yang bisa diedit.'); // hanya aspirasi dengan status 'menunggu' yang bisa diedit oleh siswa, admin tetap bisa edit meskipun statusnya bukan 'menunggu'
		}

		$validated = $request->validate([
			'id_kategori' => ['required', 'exists:kategori_aspirasis,id'],
			'lokasi' => ['required', 'string', 'max:255'],
			'ket' => ['required', 'string', 'max:2000'],
			'foto' => ['nullable', 'image', 'max:2048'],
		]); // validasi input dari form edit, termasuk validasi untuk file foto jika ada

		if ($request->hasFile('foto')) {
			// Hapus foto lama jika ada
			if ($aspirasi->foto && Storage::disk('public')->exists($aspirasi->foto)) {
				Storage::disk('public')->delete($aspirasi->foto);
			}
			$validated['foto'] = $request->file('foto')->store('aspirasi', 'public');
		} else {
			$validated['foto'] = $aspirasi->foto;
		}// jika ada file foto yang diunggah, hapus foto lama jika ada, simpan file baru ke storage dan dapatkan path-nya. Jika tidak ada file baru yang diunggah, tetap gunakan path foto lama

		$aspirasi->update([
			'id_kategori' => $validated['id_kategori'],
			'lokasi' => $validated['lokasi'],
			'ket' => $validated['ket'],
			'foto' => $validated['foto'],
		]); // perbarui data aspirasi dengan data yang sudah divalidasi

		return redirect()->route('aspirasi.index')->with('status', 'Aspirasi berhasil diperbarui.');// setelah memperbarui aspirasi, redirect ke halaman index aspir
	}

	public function updateStatus(Request $request, string $idPelaporan): RedirectResponse
	{
		$user = $request->user(); // pastikan pengguna sudah login dan dapat diakses melalui $request->user()

		if ($user->role !== 'admin') {
			abort(403, 'Unauthorized action.');
		} // hanya admin yang bisa memperbarui status aspirasi

		$inputAspirasi = Aspirasi::query()
			->where('id_pelaporan', $idPelaporan)
			->firstOrFail();// ambil data aspirasi berdasarkan id_pelaporan, jika tidak ditemukan maka akan menampilkan error 404

		$validated = $request->validate([
			'status' => ['required', 'in:menunggu,proses,selesai'],
			'feedback' => ['nullable', 'string', 'max:2000'],
		]);

		$statusAspirasi = AspirasiStatus::query()
			->where('id_pelaporan', $inputAspirasi->id_pelaporan)
			->first();

		$newFeedbackInput = $validated['feedback'] ?? null;
		
		if (! $statusAspirasi) {
			$finalFeedback = $newFeedbackInput ? "[Admin]: " . $newFeedbackInput : null;
			AspirasiStatus::create([
				'id_pelaporan' => $inputAspirasi->id_pelaporan,
				'status' => $validated['status'],
				'id_kategori' => $inputAspirasi->id_kategori,
				'feedback' => $finalFeedback,
			]);
		} else {
			$existingFeedback = $statusAspirasi->feedback;
			$finalFeedback = $existingFeedback;
			
			if ($newFeedbackInput) {
				$newSnippet = "[Admin]: " . $newFeedbackInput;
				
				$finalFeedback = $existingFeedback ? $existingFeedback . "\n---\n" . $newSnippet : $newSnippet;
			}

			$statusAspirasi->update([
				'status' => $validated['status'],
				'feedback' => $finalFeedback,
			]);
		}

		return redirect()->route('aspirasi.show', $idPelaporan)->with('status', 'Status aspirasi berhasil diperbarui.');
	}

	public function userFeedback(Request $request, string $idPelaporan): RedirectResponse
	{
		$user = $request->user();
		
		$aspirasi = Aspirasi::query()
			->where('id_pelaporan', $idPelaporan)
			->firstOrFail();

		// Hanya pembuat aspirasi yang bisa (atau admin membalas sebagai user tapi utamanya user)
		if ($user->role !== 'admin' && $user->nis !== $aspirasi->nis) {
			abort(403, 'Unauthorized action.');
		}

		$status = strtolower($aspirasi->statusAspirasi?->status ?? 'menunggu');
		if ($status === 'selesai') {
			abort(403, 'Aspirasi sudah selesai, tidak bisa menambah tanggapan.');
		}

		$validated = $request->validate([
			'feedback' => ['required', 'string', 'max:2000'],
		]);

		$statusAspirasi = $aspirasi->statusAspirasi;
		if (! $statusAspirasi) {
			// Jika entah kenapa belum ada status, buat baru
			AspirasiStatus::create([
				'id_pelaporan' => $aspirasi->id_pelaporan,
				'status' => 'menunggu',
				'id_kategori' => $aspirasi->id_kategori,
				'feedback' => "[Siswa]:\n" . $validated['feedback'],
			]);
		} else {
			$existingFeedback = $statusAspirasi->feedback;
			$newSnippet = "[Siswa]: " . $validated['feedback'];
			$finalFeedback = $existingFeedback ? $existingFeedback . "\n---\n" . $newSnippet : $newSnippet;
			
			$statusAspirasi->update([
				'feedback' => $finalFeedback,
			]);
		}

		return redirect()->route('aspirasi.show', $idPelaporan)->with('status', 'Tanggapan Anda berhasil ditambahkan.');
	}

	private function generateIdPelaporan(): string
	{
		$prefix = 'PLR-' . now()->format('Ymd');

		$lastId = Aspirasi::query()
			->where('id_pelaporan', 'like', $prefix . '-%')
			->orderByDesc('id_pelaporan')
			->value('id_pelaporan'); // ambil id_pelaporan terakhir yang memiliki prefix yang sama untuk menentukan nomor urut berikutnya

		$sequence = 1;

		if ($lastId !== null) {
			$sequence = (int) Str::of($lastId)->afterLast('-')->toString() + 1;
		} // ambil id_pelaporan terakhir yang memiliki prefix yang sama, jika ada, dan ekstrak nomor urutnya untuk menentukan nomor urut berikutnya

		return sprintf('%s-%03d', $prefix, $sequence);
	}
}
