<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MDokumenPengertian
 * @property bigint $id_dokumen_pengertian
 * @property bigint $id_pengertian
 * @property string|null $file_dokumen
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 * @package App\Models
 */
class MDokumenPengertian extends Model
{
    protected $table = 'm_dokumen_pengertian';
    protected $primaryKey = 'id_dokumen_pengertian';

    protected $casts = [
        'id_dokumen_pengertian' => 'integer',
        'id_pengertian' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id_pengertian',
        'file_dokumen',
        'created_at',
        'updated_at',
    ];

    public function pengertian()
    {
        return $this->belongsTo(MPengertian::class, 'id_pengertian', 'id_pengertian');
    }
}