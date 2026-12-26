<?php

namespace Server\Models\Observers;

use Server\Models\User;
use Server\Models\Admin;
use Server\Services\Mailer;

class WithdrawalObserver
{

    public function created($withdrawal)
    {
        $user = User::where("id", $withdrawal->user_id)->first();

        $title = 'Pending Withdrawal From ' . $user->first_name . " " . $user->last_name;

        $body = 'New withdrawal request of ' . $withdrawal->amount . ' ' . $withdrawal->currency;

        $admin = Admin::where('id', 1)->first();

        Mailer::mail([$admin->email, $admin->alternate_email], $body, $title);







    }
}