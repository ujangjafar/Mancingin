<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'invoice_number', 'total_amount', 'status',
        'shipping_name', 'shipping_address', 'shipping_phone',
        'payment_proof', 'notes',
    ];

    public static function generateInvoice(): string
    {
        $latest = static::latest()->first();
        $number = $latest ? ((int) substr($latest->invoice_number, -5)) + 1 : 1;
        return 'MNC-' . date('Y') . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'     => 'Menunggu Pembayaran',
            'diproses'    => 'Sedang Diproses',
            'dikirim'     => 'Sedang Dikirim',
            'selesai'     => 'Selesai',
            'dibatalkan'  => 'Dibatalkan',
            default       => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'yellow',
            'diproses'   => 'blue',
            'dikirim'    => 'indigo',
            'selesai'    => 'green',
            'dibatalkan' => 'red',
            default      => 'gray',
        };
    }
}