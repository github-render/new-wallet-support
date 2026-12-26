<?php 

use Database\Migrations\Base\ParentMigration;
use Illuminate\Database\Schema\Blueprint;

class CreateCookiesTable extends ParentMigration {

    public function up() {
        $this->schema->create('cookies', function(Blueprint $table) {
            
            $table->increments('id');

            $table->string('cookie')->unique();

            $table->string('created_ip');

            $table->string('user_agent');

            $table->timestamps();

        });
    }

    public function down() {
        $this->schema->drop('cookies');
    }
}