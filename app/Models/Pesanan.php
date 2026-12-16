<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';
    public const BAYAR_LUNAS = 'Lunas';
    public const BAYAR_BELUM = 'Belum Lunas';

    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_pesanan',
        'id_pengguna',
        'tgl_pesanan',
        'status_pesanan',
        'total_harga',
        'status_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pesanan' => 'date:Y-m-d',
            'total_harga' => 'decimal:2',
        ];
    }

    public function scopeDiproses(Builder $query): Builder
    {
        return $query->where('status_pesanan', self::STATUS_DIPROSES);
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status_pesanan', self::STATUS_SELESAI);
    }

    public function scopeDibatalkan(Builder $query): Builder
    {
        return $query->where('status_pesanan', self::STATUS_DIBATALKAN);
    }

    public function scopeBukanBatal(Builder $query): Builder
    {
        return $query->where('status_pesanan', '!=', self::STATUS_DIBATALKAN);
    }

    public function scopeLunas(Builder $query): Builder
    {
        return $query->where('status_pembayaran', self::BAYAR_LUNAS);
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
