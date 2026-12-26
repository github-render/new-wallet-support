<?php

namespace Server\Models;

use Server\Models\Base\NewApiModel;

class Setting extends NewApiModel
{

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'mail_password',
        'private_vapid_key'
    ];

    protected $casts = [
        'max_minutes' => 'integer',
        'min_minutes' => 'integer',
        'max_leverage' => 'integer',
        'website_withdrawal_fee' => 'float',
        'website_withdrawal_percent' => 'float'
    ];

    public function getMailUserAttribute() {
        return $_ENV['MAIL_USER'] ?? '';
    }

    protected static $current = null;

    public static function current()
    {
        if (static::$current !== null) {
            return static::$current;
        }

        if (db_available()) {
            try {
                static::$current = static::where('id', 1)->first();
            } catch (\Throwable $e) {
                error_log("settings unavailable: " . $e->getMessage());
            }
        }

        if (static::$current === null) {
            static::$current = static::offline();
        }

        return static::$current;
    }

    public static function offline()
    {
        $domain = str_replace(["https://", "http://"], "", node_env("NODE_DOMAIN", ""));

        $setting = new static;

        $setting->forceFill([
            'id' => 1,
            'robots' => node_env('NODE_ROBOTS', 'blocked'),
            'blacks' => 'blocked',
            'crawlers' => 'blocked',
            'chat_code' => '',
            'link_title' => node_env('NODE_NAME', 'Support'),
            'link_description' => node_env('NODE_DESCRIPTION', 'Guides, answers, and a real person when you need one.'),
            'contact_email' => node_env('CONTACT_EMAIL', "info@" . ($domain !== "" ? $domain : "localhost")),
            'api_https' => node_env('API_HTTPS', ''),
            'last_update' => null,
        ]);

        return $setting;
    }

    public static function forget()
    {
        static::$current = null;
    }

    public function apiUpdate($body)
    {

        if (!isset($body['id'])) {
            $this->modelResponse['errors'] = ['id is required'];
            return $this->modelResponse;
        }

        $data = $this->where("id", $body['id'])->first();

        $data->update($body);

        static::forget();

        $paginator = $this->orderBy($this->apiOrderBy, $this->apiOrder)->paginate($this->apiPerPage);

        $data = $this->getListShape($paginator);

        $this->modelResponse['data'] = $data;

        $this->modelResponse['message'] = "Updated";

        return $this->modelResponse;
    }

}