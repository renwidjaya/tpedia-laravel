<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MLangkahPeriksa
 * @property bigint $id_langkah_periksa
 * @property bigint $id_trouble
 * @property string|null $langkah_periksa
 * @property string|null $hasil
 * @property string|null $diagnosa
 * @property string|null $langkah_perbaikan
 * @property string $status
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 * @package App\Models
 */
class MLangkahPeriksa extends Model
{
    protected $table = 't_langkah_periksa';
    protected $primaryKey = 'id_langkah_periksa';

    protected $casts = [
        'id_langkah_periksa' => 'int',
        'id_trouble' => 'int',
        'status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id_trouble',
        'langkah_periksa',
        'hasil',
        'diagnosa',
        'langkah_perbaikan',
        'status',
        'created_at',
        'updated_at',
    ];

    // Relasi ke model MTrouble
    public function trouble()
    {
        return $this->belongsTo(MTrouble::class, 'id_trouble');
    }

    public function dokumen_periksa()
    {
        return $this->hasMany(MDokumenPeriksa::class, 'id_langkah_periksa', 'id_langkah_periksa');
    }
}