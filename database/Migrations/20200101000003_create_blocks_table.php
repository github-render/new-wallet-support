<?php

use Database\Migrations\Base\ParentMigration;
use Illuminate\Database\Schema\Blueprint;

class CreateBlocksTable extends ParentMigration
{
    public function up()
    {
        $this->schema->create("blocks", function (Blueprint $table) {
            $table->increments("id");

            $table->enum("type", ["local", "global"])->default("local");

            $table->string("category")->default("black");

            $table->string("name")->nullable();

            $table->string("cookie")->nullable();

            $table->string("ip_range_start")->nullable();

            $table->string("ip_range_end")->nullable();

            $table->unsignedInteger("ip_start")->nullable();

            $table->unsignedInteger("ip_end")->nullable();

            $table->timestamps();

            $table->unique(["ip_start", "ip_end"]);

            $table->index("cookie");
        });
    }

    public function down()
    {
        $this->schema->drop("blocks");
    }
}
