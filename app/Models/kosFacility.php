<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KosFacility extends Model
{
    use HasFactory;

    protected $table = 'kos_facilities';
    protected $primaryKey = 'id';
    protected $fillable = ['kos_id', 'facility'];

    // Define the relationship with the Kos model
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
