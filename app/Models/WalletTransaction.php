<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = ['user_id', 'order_id', 'created_by', 'type', 'amount', 'balance_after'];

    // Call after changing the balance, inside the same DB transaction
    public static function record(int $userId, string $type, float $amount, ?int $orderId = null, ?int $createdBy = null): self
    {
        return self::create([
            'user_id'       => $userId,
            'order_id'      => $orderId,
            'created_by'    => $createdBy,
            'type'          => $type,
            'amount'        => $amount,
            'balance_after' => User::whereKey($userId)->value('wallet'),
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
