<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['PENDING', 'PAID', 'SHIPPED', 'CANCELLED'];

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'total',
        'status',
        'payment_url',
    ];

    protected $appends = [
        'order_code',
        'formatted_total',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'product_id' => 'integer',
            'quantity' => 'integer',
            'total' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function getOrderCodeAttribute(): string
    {
        return '#ORD-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public static function buildWhatsAppUrl(self $order, User $user, Product $product): string
    {
        $waNumber = preg_replace('/[^0-9]/', '', (string) config('techstore.whatsapp_number', '6281234567890'));
        $addressLine = $user->full_address ?: ($user->address ?? '-');

        $message = "Halo Admin TechStore, saya ingin mengonfirmasi pesanan:\n\n"
            . "*Order ID:* {$order->order_code}\n"
            . "*Nama:* {$user->name}\n"
            . "*Produk:* {$product->product_name}\n"
            . "*Jumlah:* {$order->quantity} unit\n"
            . "*Total Harga:* {$order->formatted_total}\n"
            . "*Alamat:* {$addressLine}\n\n"
            . "Mohon informasi rekening untuk pembayaran. Terima kasih!";

        return "https://wa.me/{$waNumber}?text=" . rawurlencode($message);
    }
}
