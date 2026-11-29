<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['category_id', 'title', 'amount', 'transaction_date', 'note'];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Filter transaksi pada bulan tertentu, format "Y-m" (contoh: 2026-11). */
    public function scopeForMonth(Builder $query, string $month): Builder
    {
        $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfMonth();

        return $query->whereBetween('transaction_date', [$start, $start->copy()->endOfMonth()]);
    }

    /** Filter berdasarkan jenis kategori: income / expense. */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->whereHas('category', fn ($q) => $q->where('type', $type));
    }
}
