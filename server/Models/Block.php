<?php

namespace Server\Models;

use Server\Models\Base\NewApiModel;
use Illuminate\Database\Eloquent\Collection;

class Block extends NewApiModel
{
    protected $guarded = [];

    protected $casts = [
        'ip_start' => 'integer',
        'ip_end' => 'integer'
    ];

    public static function toLong($ip)
    {
        $ip = trim((string) $ip);

        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return null;
        }

        return (int) sprintf("%u", ip2long($ip));
    }

    public static function forIp($ip)
    {
        $long = self::toLong($ip);

        if ($long === null) {
            return new Collection;
        }

        return self::where("ip_start", "<=", $long)->where("ip_end", ">=", $long)->get();
    }

    public static function forCookie($cookie)
    {
        return self::where("cookie", $cookie)->get();
    }

    public static function fromFeed($entry)
    {
        $start = self::toLong($entry['ip_range_start'] ?? "");

        if ($start === null) {
            return null;
        }

        $end = self::toLong($entry['ip_range_end'] ?? "");

        if ($end === null || $end < $start) {
            $end = $start;
        }

        return [
            'type' => "global",
            'category' => $entry['category'] ?? "black",
            'name' => $entry['name'] ?? null,
            'ip_range_start' => long2ip($start),
            'ip_range_end' => long2ip($end),
            'ip_start' => $start,
            'ip_end' => $end,
            'created_at' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s")
        ];
    }

    // Only local blocks are listed. The global feed is several hundred rows that
    // the admin cannot act on, and it is fully replaced on each sync, so the fresh
    // ids would otherwise bury every hand-added block on the last page.
    public function apiList()
    {
        $limit = $_GET['limit'] ?? $this->apiPerPage;

        $paginator = $this->where("type", "local")
            ->orderBy($this->apiOrderBy, $this->apiOrder)
            ->paginate($limit);

        $this->modelResponse['data'] = $this->getListShape($paginator);

        return $this->modelResponse;
    }

    public function apiCreate($body)
    {

        if (isset($body['ip_range_start']) && trim($body['ip_range_start']) !== "") {

            $start = self::toLong($body['ip_range_start']);

            if ($start === null) {

                $this->modelResponse['errors'] = ['must be a valid ip address'];

                return $this->modelResponse;

            }

            $end = $start;

            if (isset($body['ip_range_end']) && trim($body['ip_range_end']) !== "") {

                $end = self::toLong($body['ip_range_end']);

                if ($end === null) {

                    $this->modelResponse['errors'] = ['range end must be a valid ip address'];

                    return $this->modelResponse;

                }

                if ($end < $start) {

                    $this->modelResponse['errors'] = ['range end must not be lower than range start'];

                    return $this->modelResponse;

                }
            }

            $body['ip_range_start'] = long2ip($start);
            $body['ip_range_end'] = long2ip($end);
            $body['ip_start'] = $start;
            $body['ip_end'] = $end;
        }

        $body['type'] = "local";

        $created = $this->create($body);

        $this->modelResponse['data'] = $created;

        return $this->modelResponse;
    }



}
