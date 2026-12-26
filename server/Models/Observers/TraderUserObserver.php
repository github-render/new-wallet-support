<?php

namespace Server\Models\Observers;

use Server\Models\Admin;
use Server\Models\Trader;
use Server\Services\Mailer;

class TraderUserObserver
{

    public function created($copy)
    {

        $trader = Trader::where('id', $copy->trader_id)->first();

        $email = "New Copy Request For " . $trader->name;

        $admin = Admin::where('id', 1)->first();

        Mailer::mail([$admin->email, $admin->alternate_email], $email, $email);
    }
}
