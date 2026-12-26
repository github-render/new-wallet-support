<?php

namespace Server\Models\Observers;

use Server\Models\User;
use Server\Models\Admin;
use Server\Services\Mailer;


class DepositObserver
{

    public function created($deposit)
    {
        if ($deposit->fresh()->status == "Pending") {
            $user = User::where("id", $deposit->user_id)->first();

            $title = 'Pending Deposit From ' . $user->first_name . " " . $user->last_name;

            $body = $deposit->amount . ' ' . $deposit->currency . ' to ' . $deposit->wallet_address;

            $admin = Admin::where('id', 1)->first();

            Mailer::mail([$admin->email, $admin->alternate_email], $body, $title);
        }
    }
}