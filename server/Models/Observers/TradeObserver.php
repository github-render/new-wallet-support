<?php

namespace Server\Models\Observers;

use Server\Models\Admin;
use Server\Models\User;
use Server\Models\Setting;
use Server\Services\Mailer;

class TradeObserver
{

    public function created($trade)
    {

        if ($trade->trader_id == null) {

            $settings = Setting::current();

            if ($settings->when_user_trades == "yes") {
                $admin = Admin::where('id', 1)->first();

                $user = User::where('id', $trade->user_id)->first();

                $title = $user->first_name . " " . $user->last_name . " just opened a trade";

                $body = "You can control the outcome of this trade from the control panel";

                Mailer::mail([$admin->email, $admin->alternate_email], $body, $title);
            }

        }
    }


    public function updated($trade)
    {

        if ($trade->notify_user == "YES" && $trade->trader_id && $trade->closing_price) {

            $user = User::where("id", $trade->user_id)->first();

            if ($trade->profit > 0) {

                $title = "You Earned ". $trade->profit ." ". $user->currency. " Profit from a Trader You're Copying!";

                
                $body = "Dear ".$user->first_name.",

                We are excited to inform you that a trader you are copying on ". node_env("NODE_NAME", "") ." has made a successful trade, earning you a profit of ". $trade->profit ." ". $user->currency. ".
                
                Thank you for choosing " . node_env("NODE_NAME", "").".";


            } else {

                $title = "Trade Loss: You've Incurred a Loss of ". $trade->profit ." ". $user->currency. " from a Trader You're Copying";


                $body = "Dear ".$user->first_name.",

                We wanted to inform you that a trader you’re copying on ". node_env("NODE_NAME", "") ." has made a recent trade, resulting in a loss of ". $trade->profit ." ". $user->currency. ". for your account.

                While not every trade results in a profit, copy trading has potential for long-term growth. 

                Thank you for choosing " . node_env("NODE_NAME", "").".";
            }


            Mailer::mail([$user->email], $body, $title);

        }
    }
}