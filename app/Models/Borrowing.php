<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_harus_kembali',
        'tanggal_kembali',
        'status',
        'denda',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_harus_kembali' => 'date',
        'tanggal_kembali' => 'date',
        'denda' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isOverdue(): bool
    {
        if ($this->status === 'dikembalikan') return false;
        return Carbon::now()->greaterThan($this->tanggal_harus_kembali);
    }

    public function calculateDenda(): float
    {
        if (!$this->isOverdue()) return 0;

        $returnDate = $this->tanggal_kembali ?? Carbon::now();
        $daysLate = $this->tanggal_harus_kembali->diffInDays($returnDate);

        // Rp 1.000 per hari keterlambatan
        return $daysLate * 1000;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'dipinjam' => $this->isOverdue() ? 'danger' : 'warning',
            'dikembalikan' => 'success',
            'terlambat' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status === 'dipinjam' && $this->isOverdue()) {
            return 'Terlambat';
        }
        return match ($this->status) {
            'dipinjam' => 'Dipinjam',
            'dikembalikan' => 'Dikembalikan',
            'terlambat' => 'Terlambat',
            default => $this->status,
        };
    }
}
