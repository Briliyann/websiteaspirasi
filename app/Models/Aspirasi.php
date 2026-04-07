<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['id_pelaporan', 'nis', 'id_kategori', 'lokasi', 'ket', 'foto'])]
class Aspirasi extends Model
{
	use HasFactory;

	protected $table = 'input_aspirasi';

	protected $primaryKey = 'id_pelaporan';

	public $incrementing = false;

	protected $keyType = 'string';

	public function kategori(): BelongsTo
	{
		return $this->belongsTo(KategoriAspirasi::class, 'id_kategori');
	}

	public function statusAspirasi(): HasOne
	{
		return $this->hasOne(AspirasiStatus::class, 'id_pelaporan', 'id_pelaporan');
	}
}
