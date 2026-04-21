<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Purchase;

class PurchasePolicy
{
    public function update(User $user, Purchase $purchase)
    {
        return $user->id === $purchase->user_id;
    }
    
    public function delete(User $user, Purchase $purchase)
    {
        return $user->id === $purchase->user_id;
    }
}