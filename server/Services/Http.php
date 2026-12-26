<?php

namespace Server\Services;

class Http
{

    public static function get($url, array $headers = [], $timeout = 15, $connectTimeout = 5)
    {

        $handle = curl_init();

        $list = [];

        foreach ($headers as $name => $value) {
            $list[] = $name . ': ' . $value;
        }

        curl_setopt_array($handle, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => $connectTimeout,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPHEADER => $list,
        ]);

        $body = curl_exec($handle);

        $errno = curl_errno($handle);

        $error = curl_error($handle);

        $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);


        if ($errno) {
            throw new \RuntimeException("GET {$url} failed: {$error}");
        }

        if ($status < 200 || $status >= 300) {
            throw new \RuntimeException("GET {$url} returned HTTP {$status}");
        }

        return $body;

    }

    public static function getJson($url, array $headers = [], $timeout = 15, $connectTimeout = 5)
    {

        return json_decode(self::get($url, $headers, $timeout, $connectTimeout), true);

    }

}
