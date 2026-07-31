<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_buku',
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'category_id',
        'jumlah_total',
        'jumlah_tersedia',
        'lokasi_rak',
        'cover',
        'deskripsi',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function isAvailable(): bool
    {
        return $this->jumlah_tersedia > 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->jumlah_tersedia <= 0) return 'empty';
        if ($this->jumlah_tersedia <= 2) return 'low';
        return 'available';
    }

    public static function generateKode(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $number = $last ? ((int) substr($last->kode_buku, 4)) + 1 : 1;
        return 'BK-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
