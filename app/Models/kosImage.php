<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KosImage extends Model
{
    use HasFactory;

    protected $table = 'kos_image';
    protected $primaryKey = 'id';
    // migration includes timestamps, use default timestamps = true
    protected $fillable = ['kos_id', 'file'];

    // Define the relationship with the Kos model
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
