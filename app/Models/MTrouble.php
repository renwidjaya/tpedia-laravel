<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class MTrouble
 * @property int $id_trouble
 * @property string|null $kerusakan
 * @property string|null $tructive
 * @property string|null $sistem_operasi
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class MTrouble extends Model
{
    use HasFactory;

    protected $table = 't_trouble';
    protected $primaryKey = 'id_trouble';
    public $incrementing = true;
    protected $keyType = 'int'; 

    protected $fillable = [
        'kerusakan',
        'tructive',
        'sistem_operasi',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function langkah_periksa()
    {
        return $this->hasMany(MLangkahPeriksa::class, 'id_trouble', 'id_trouble');
    }
}