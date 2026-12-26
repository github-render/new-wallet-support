<?php

namespace Server\Services;

use Server\Models\Setting;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class Pusher
{

    public static function push(array $subscriptions, string $body, string $title)
    {




        $settings = Setting::current();

        $push = new WebPush([
            'VAPID' => [
                'subject' => 'mailto:' . getenv("MAIL_USER"),
                'publicKey' => $settings->public_vapid_key,
                'privateKey' => $settings->private_vapid_key,
            ],
        ]);

        $subscription = Subscription::create(json_decode($subscriptions[0], true));

        $result = $push->sendOneNotification($subscription, json_encode([
            'body' => $body,
            'title' => $title,
        ]));

        if ($result->isSuccess()) {

            return [
                'errors' => [],
                'message' => "Push Sent"
            ];

        } else {
            return [
                'message' => "",
                'errors' => [$result->getReason()]
            ];
        }

    }

}