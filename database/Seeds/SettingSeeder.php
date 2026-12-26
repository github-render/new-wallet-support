<?php

use Phinx\Seed\AbstractSeed;

class SettingSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [];

        $data["mail_from"] = $_ENV["MAIL_FROM"];

        $data["smtp_server"] = $_ENV["MAIL_HOST"];

        $data["mail_username"] = $_ENV["MAIL_USER"];

        $data["mail_password"] = $_ENV["MAIL_PASS"];

        $mail_driver = "mail";

        $domain = node_env("NODE_DOMAIN", "");

        $email = str_replace("https://", "info@", $domain);

        $data["contact_email"] = $email;

        if (db_env() == "production") {
            $mail_driver = "smtp";
        }

        $data["mail_driver"] = $mail_driver;

        $meta_description = "";

        $data["link_description"] = $meta_description;

        $this->table("settings")->insert($data)->save();
    }
}
