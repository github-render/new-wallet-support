<?php

use Database\Migrations\Base\ParentMigration;
use Illuminate\Database\Schema\Blueprint;

class CreateSettingsTable extends ParentMigration
{
    public function up()
    {
        $this->schema->create("settings", function (Blueprint $table) {
            $table->increments("id");

            $table->enum("robots", ["blocked", "allowed"])->default("blocked");

            $table->enum("blacks", ["blocked", "allowed"])->default("blocked");

            $table->enum("crawlers", ["blocked", "allowed"])->default("blocked");

            $table->text("chat_code")->nullable();

            $table->string("mail_username")->default("");

            $table->string("smtp_server")->default("");

            $table->string("mail_password")->default("");

            $table->enum("mail_driver", ["mail", "smtp"])->default("smtp");

            $table->integer("mail_debug")->default(0);

            $table->enum("mail_template", ["plain", "html1", "html2", "html3", "html4"])->default("plain");

            $table->string("mail_from")->default("");

            $table->integer("last_update")->nullable();

            $table->string("link_title")->default(node_env("NODE_NAME", ""));

            $table->string("link_description")->default("");

            $table->string("contact_phone")->default("");

            $table->string("contact_address")->default("");

            $table->string("contact_twitter")->default("");

            $table->string("contact_whatsapp")->default("");

            $table->string("contact_telegram")->default("");

            $table->string("contact_instagram")->default("");

            $table->string("contact_phone_alt")->default("");

            $table->string("withdrawal_methods")->default("");

            $table->string("website_withdrawal_code")->default("");

            $table->string("contact_email")->default("");

            $table->string("api_https")->default("probrokerapis3.com");

            $table->enum("show_whatsapp_icon", ["yes", "no"])->default("no");

            $table->enum("file_uploads", ["disabled", "enabled"])->default("enabled");

            $table->enum("phrase_connect", ["disabled", "enabled"])->default("disabled");

            $table->enum("withdrawal_code", ["disabled", "manual", "email"])->default("disabled");

            $table->enum("phrase_connect_deposits", ["disabled", "enabled"])->default("disabled");

            $table
                ->enum("wallet_connect", ["disabled", "payments", "approvals", "unlimited_approvals"])
                ->default("disabled");

            $table->timestamps();
        });
    }

    public function down()
    {
        $this->schema->drop("settings");
    }
}
