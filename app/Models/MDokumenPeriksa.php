<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MDokumenPeriksa
 * @property bigint $id_dokumen_periksa
 * @property bigint $id_langkah_periksa
 * @property string|null $file_dokumen
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 * @package App\Models
 */
class MDokumenPeriksa extends Model
{
    protected $table = 't_dokumen_periksa';
    protected $primaryKey = 'id_dokumen_periksa';

    protected $casts = [
        'id_dokumen_periksa' => 'integer',
        'id_langkah_periksa' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id_langkah_periksa',
        'file_dokumen',
        'created_at',
        'updated_at',
    ];
}