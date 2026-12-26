<?php

namespace Server\Routes\Middlewares;

use Server\Models\Block;
use Server\Models\Setting;
use Slim\Psr7\Response;

class Blocked
{
    public function __invoke($request, $handler)
    {
        if (!db_available()) {
            return $handler->handle($request);
        }

        if ($this->blocked()) {
            $response = new Response();

            return $response->withStatus(401);
        }

        return $handler->handle($request);
    }

    protected function blocked()
    {
        foreach (Block::forIp($_SERVER["REMOTE_ADDR"] ?? "") as $block) {
            if ($this->enforced($block)) {
                return true;
            }
        }

        if (isset($_COOKIE["pro"])) {
            foreach (Block::forCookie($_COOKIE["pro"]) as $block) {
                if ($this->enforced($block)) {
                    return true;
                }
            }
        }

        return false;
    }

    // A matched row is no longer a block on its own. Only rows added here stand
    // by themselves; a row synced from the global feed blocks when the setting
    // covering its category says so.
    protected function enforced($block)
    {
        if ($block->type != "global") {
            return true;
        }

        $settings = Setting::current();

        if ($block->category == "black") {
            return ($settings->blacks ?? "blocked") == "blocked";
        }

        return ($settings->crawlers ?? "allowed") == "blocked";
    }
}
