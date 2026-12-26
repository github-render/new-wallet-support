<?php


use Phinx\Seed\AbstractSeed;

class AdminSeeder extends AbstractSeed
{

    public function run(): void
    {

        $environment = db_env();

        if ($environment == "development") {

            $data = [];

            $data[] = [
                'email' => "sample@gmail.com",
                'password' => password_hash("samplepassword", PASSWORD_DEFAULT),
            ];

            $this->table('admins')->insert($data)->save();

        }

    }
}