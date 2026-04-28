<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditTransaction extends Model
{
    protected $fillable = [
        'user_id', 'type', 'amount', 'balance_after', 'description', 'reference',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function amountFormatted(): string
    {
        $prefix = $this->type === 'credit' ? '+' : '-';
        return $prefix . ' R$ ' . number_format($this->amount / 100, 2, ',', '.');
    }
}
