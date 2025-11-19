<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'kos';
    // default primaryKey is 'id' so no need to redefine
    // timestamps exist in migration, so keep default true

    protected $fillable = ['user_id', 'name', 'address', 'price_per_month', 'gender'];

    // Relasi ke fasilitas (1 kos punya banyak fasilitas)
    public function facilities()
    {
        return $this->hasMany(KosFacility::class, 'kos_id');
    }

    // Relasi ke foto (1 kos punya banyak foto)
    public function images()
    {
        return $this->hasMany(KosImage::class, 'kos_id');
    }
}
