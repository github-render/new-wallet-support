<?php

use Database\Migrations\Base\ParentMigration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdminsTable extends ParentMigration
{
    public function up()
    {
        $this->schema->create("admins", function (Blueprint $table) {
            $table->increments("id");

            $table->string("email");

            $table->string("alternate_email");

            $table->string("password");

            $table->timestamps();
        });
    }

    public function down()
    {
        $this->schema->drop("admins");
    }
}
