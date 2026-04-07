<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_pelaporan', 'status', 'id_kategori', 'feedback'])]
class AspirasiStatus extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';

    protected $primaryKey = 'id_aspirasi';

    public function inputAspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class, 'id_pelaporan', 'id_pelaporan');
    }
}
