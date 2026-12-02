<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'type',
    'amount',
    'transaction_date',
    'payment_method',
    'description',
])]
class FinanceTransaction extends Model
{
    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';
        public const PAYMENT_METHODS = [
        'Cash',
        'UPI',
        'Debit Card',
        'Credit Card',
        'Bank Transfer',
        'Wallet',
        'Other',
    ];

    protected $table = 'transactions';

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}