<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'icon_key'])]
class Category extends Model
{
    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    public const DEFAULT_INCOME = [
        'Salary',
        'Freelancing',
        'Business',
        'Scholarship',
        'Gift',
        'Investment Return',
        'Other',
    ];

    public const DEFAULT_EXPENSE = [
        'Food',
        'Groceries',
        'Transportation',
        'Shopping',
        'Education',
        'Entertainment',
        'Healthcare',
        'Rent',
        'Utilities',
        'Bills',
        'Travel',
        'Personal Care',
        'Other',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FinanceTransaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function isInUse(): bool
    {
        return $this->transactions()->exists() || $this->budgets()->exists();
    }
}