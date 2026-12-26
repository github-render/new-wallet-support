<?php

use Database\Migrations\Base\ParentMigration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdminLogsTable extends ParentMigration
{

    public function up()
    {

        $has_logs = $this->hasTable("adminlogs");

        if (!$has_logs) {
            $this->schema->create('adminlogs', function (Blueprint $table) {

                $table->increments('id');

                $table->timestamps();

                $table->string('ip_address')->default('');

                $table->string('user_agent')->default('');

                $table->string('session_id')->default('');

                $table->string('screen_width')->default('');

                $table->string('screen_height')->default('');

            });
        }


    }

    public function down()
    {

        if (db_env() === "production") {
            $this->schema->drop('adminlogs');
        }

    }
}