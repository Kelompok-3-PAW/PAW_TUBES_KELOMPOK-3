<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    public const PAYMENT_METHODS = ['Tunai', 'Transfer', 'QRIS', 'Debit', 'Kartu Kredit'];

    public const STATUSES = [
        'pending' => 'Menunggu Pembayaran',
        'lunas' => 'Lunas',
        'batal' => 'Dibatalkan',
    ];

    protected $fillable = [
        'invoice_number', 'branch_id', 'user_id', 'customer_name',
        'payment_method', 'total', 'status', 'notes', 'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'transaction_date' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /** Admin melihat semua cabang, staf hanya cabangnya sendiri. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where('branch_id', $user->branch_id);
    }

    /** Hanya transaksi lunas yang dihitung sebagai pendapatan. */
    public function scopeLunas(Builder $query): Builder
    {
        return $query->where('status', 'lunas');
    }

    public static function makeInvoiceNumber($date, int $id): string
    {
        return 'UD-' . $date->format('Ymd') . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'lunas' => 'bg-emerald-100 text-emerald-700',
            'pending' => 'bg-amber-100 text-amber-700',
            default => 'bg-rose-100 text-rose-700',
        };
    }
}
