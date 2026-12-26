<?php

use Server\Models\Block;
use Server\Services\Http;
use Server\Models\Setting;

$settings = Setting::current();

$storedTimestamp = $settings->last_update ?? time();

$currentTime = time();

$timeDifference = $currentTime - $storedTimestamp;

// /api/merged is refetched at most once every 3 hours, and once on first run
// while last_update is still null. There is no cron behind this: it is checked
// on every request, and whichever request first finds the window open does the
// sync, so the interval is a floor rather than a schedule — a quiet site refetches
// only when traffic next arrives. settings.last_update carries the clock.
if ($timeDifference >= 3 * 60 * 60 || $settings->last_update == null) {
    // Claimed up front so concurrent requests do not all sync at once. A failed
    // fetch therefore waits out the same 3 hours rather than retrying per request.
    $settings->update(["last_update" => time()]);

    $global_blocks = null;

    $got_full_list = false;

    try {
        $url = "https://" . $settings->api_https . "/api/merged";

        $body = Http::get($url, ["origin" => node_env("NODE_DOMAIN", "")], 15, 5);

        $decoded = json_decode($body, true);

        $global_blocks = $decoded["data"]["data"] ?? null;

        $got_full_list = ($decoded["data"]["last_page"] ?? 1) == 1;
    } catch (Exception $e) {
    }

    if (is_array($global_blocks)) {
        $rows = [];

        foreach ($global_blocks as $global_block) {
            $row = Block::fromFeed($global_block);

            if ($row) {
                // The (ip_start, ip_end) unique index rejects a batch outright on a
                // duplicate, so collapse repeats in the feed before inserting.
                $rows[$row["ip_start"] . "-" . $row["ip_end"]] = $row;
            }
        }

        $rows = array_values($rows);

        // Mark and sweep, rather than emptying the table and refilling it. A row
        // whose range is unchanged keeps its id and is merely touched, so ids stay
        // stable and hand-added local blocks are never pushed down the admin list.
        // Every row the feed still carries comes out of this with updated_at at or
        // after $marked, which is what the sweep below keys on.
        $marked = date("Y-m-d H:i:s");

        foreach (array_chunk($rows, 200) as $chunk) {
            // type is deliberately not updated: a local block sharing a range with a
            // feed entry keeps its own type, so it survives the sweep and stays listed.
            Block::upsert($chunk, ["ip_start", "ip_end"], ["category", "name", "ip_range_start", "ip_range_end"]);
        }

        // Anything global left untouched is no longer in the feed. Only safe when a
        // single page held the whole list, otherwise rows on pages never fetched
        // would look stale. No transaction needed: the upsert runs first, so a
        // concurrent request only ever sees the full set, briefly plus stale rows.
        if ($got_full_list) {
            Block::where("type", "global")->where("updated_at", "<", $marked)->delete();
        }
    }
}
