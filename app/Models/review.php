<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class review extends Model
{
    //
    protected $table = 'reviews';
    protected $fillable = ['user_id', 'kos_id', 'comment', 'reply'];

    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Define the relationship with the Kos model
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
