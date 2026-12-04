<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'currency'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const CURRENCIES = ['INR'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FinanceTransaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    /**
     * Give this user the default income and expense categories.
     * Safe to run more than once: existing categories are skipped.
     */
    public function createDefaultCategories(): void
    {
        foreach (Category::DEFAULT_INCOME as $name) {
            $this->categories()->firstOrCreate([
                'name' => $name,
                'type' => Category::TYPE_INCOME,
            ]);
        }

        foreach (Category::DEFAULT_EXPENSE as $name) {
            $this->categories()->firstOrCreate([
                'name' => $name,
                'type' => Category::TYPE_EXPENSE,
            ]);
        }
    }
}