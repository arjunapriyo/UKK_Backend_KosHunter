<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    use HasFactory;

    protected $table = 'books';
    protected $primaryKey = 'id';
    public $timestamps = true; // aktifkan timestamps, karena tabel punya created_at & updated_at

    protected $fillable = [
        'kos_id',
        'user_id',
        'start_date',
        'end_date',
        'status',
    ];

    // 🟢 Default value kolom status
    protected $attributes = [
        'status' => 'pending',
    ];

    // 🧠 Cast tanggal agar otomatis jadi instance Carbon (objek tanggal Laravel)
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * 🏠 Relasi ke tabel kos
     */
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }

    /**
     * 👤 Relasi ke tabel user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 🏷️ Label status (read-only, otomatis muncul di response JSON)
     */
    protected $appends = ['status_label'];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'accept' => 'Diterima',
            'reject' => 'Ditolak',
            default => 'Tidak Diketahui',
        };
    }
}
