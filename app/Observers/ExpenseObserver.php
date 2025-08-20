<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Expense;

class ExpenseObserver
{
    public function created(Expense $expense)
    {
        if ($expense->status === \App\Enums\ExpenseStatus::EnAttente) {
            $promoteurs = User::role('Promoteur')->get();
            foreach ($promoteurs as $user) {
                $user->notify(
                    new \App\Notifications\InAppNotification(
                        'Nouvelle dépense en attente',
                        "Dépense {$expense->amount} € - {$expense->beneficiary}",
                        route('filament.admin.resources.expenses.view', $expense)
                    )
                );
            }
        }
    }
}
