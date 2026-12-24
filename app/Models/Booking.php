<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'daily_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'total_days' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Booking $booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'BK-'.strtoupper(Str::random(8));
            }
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_price, 0, ',', '.');
    }

    public function getWhatsAppUrlAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->customer_phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $message = "Halo {$this->customer_name}, terima kasih telah memesan rental di kami!\n\n".
            "Kode Booking: *{$this->booking_code}*\n".
            "Kendaraan: *{$this->vehicle?->name}*\n".
            "Durasi: {$this->start_date->format('d M Y')} s/d {$this->end_date->format('d M Y')} ({$this->total_days} Hari)\n".
            "Total Biaya: *{$this->formatted_total_price}*\n".
            "Lokasi Pengantaran: {$this->pickup_location}\n".
            "Status: *{$this->status}*\n\n".
            'Mohon konfirmasi pesanan Anda.';

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }
}
