<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'tanggal_booking',
        'tanggal_sewa',
        'tipe_kamar',
        'status',
        'id_kamar',
        'id_calon_penyewa',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'date',
            'tanggal_sewa' => 'date',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function calonPenyewa(): BelongsTo
    {
        return $this->belongsTo(CalonPenyewa::class, 'id_calon_penyewa', 'id_calon_penyewa');
    }

    protected function kodeBooking(): Attribute
    {
        return Attribute::make(
            get: fn () => 'KAM-' . str_pad((string) $this->id_booking, 4, '0', STR_PAD_LEFT),
        );
    }

    protected function statusBadge(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'disetujui' => [
                    'label' => 'Disetujui',
                    'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                ],
                'ditolak' => [
                    'label' => 'Ditolak',
                    'class' => 'bg-rose-50 text-rose-700 border-rose-200',
                ],
                'dibatalkan' => [
                    'label' => 'Dibatalkan',
                    'class' => 'bg-slate-100 text-slate-600 border-slate-200',
                ],
                default => [
                    'label' => 'Menunggu Konfirmasi',
                    'class' => 'bg-amber-50 text-amber-700 border-amber-200',
                ],
            },
        );
    }

    protected function namaLengkap(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->calonPenyewa?->nama ?? '-',
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->calonPenyewa?->email ?? '-',
        );
    }

    protected function noHp(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->calonPenyewa?->no_hp ?? '-',
        );
    }

    protected function tanggalMasuk(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tanggal_sewa,
        );
    }

    protected function namaKamar(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->kamar
                ? "Kamar {$this->kamar->nomor_kamar} {$this->kamar->tipe_kamar}"
                : $this->tipe_kamar,
        );
    }

    protected function hargaPerBulan(): Attribute
    {
        return Attribute::make(
            get: fn () => (float) ($this->kamar?->harga ?? 0),
        );
    }

    protected function durasiSewa(): Attribute
    {
        return Attribute::make(
            get: fn () => 1,
        );
    }

    protected function totalPembayaran(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->harga_per_bulan * $this->durasi_sewa,
        );
    }

    // Placeholder sementara karena kolom belum ada di tabel booking/calon_penyewa/kamar
    protected function nik(): Attribute
    {
        return Attribute::make(get: fn () => '-');
    }

    protected function pekerjaan(): Attribute
    {
        return Attribute::make(get: fn () => null);
    }

    protected function fotoKtp(): Attribute
    {
        return Attribute::make(get: fn () => null);
    }

    protected function kontakDaruratNama(): Attribute
    {
        return Attribute::make(get: fn () => '-');
    }

    protected function kontakDaruratHubungan(): Attribute
    {
        return Attribute::make(get: fn () => '-');
    }

    protected function kontakDaruratHp(): Attribute
    {
        return Attribute::make(get: fn () => '-');
    }

    protected function kontakDaruratAlamat(): Attribute
    {
        return Attribute::make(get: fn () => null);
    }
}