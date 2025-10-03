<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MPengertian
 * @property int $id_pengertian
 * @property string $kata
 * @property string|null $deskripsi
 * @package App\Models
 */
class MPengertian extends Model
{
    protected $table = 'm_pengertian';

    protected $primaryKey = 'id_pengertian';

    public $incrementing = true;
    
    protected $keyType = 'int';

    protected $casts = [
        'id_pengertian' => 'int',
        'kata' => 'string',
        'deskripsi' => 'string',
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'kata',
        'deskripsi',
    ];

    public function dokumen()
    {
        return $this->hasMany(MDokumenPengertian::class, 'id_pengertian', 'id_pengertian');
    }
}