<?php

namespace App\Policies;

use App\Models\FinanceTransaction;
use App\Models\User;

class FinanceTransactionPolicy
{
    public function update(User $user, FinanceTransaction $transaction): bool
    {
        return $transaction->user_id === $user->id;
    }

    public function delete(User $user, FinanceTransaction $transaction): bool
    {
        return $transaction->user_id === $user->id;
    }
}