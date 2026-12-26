<?php

namespace Server\Models\Observers;

use Server\Models\Admin;
use Server\Models\Coldlog;
use Server\Services\Mailer;

class ColdObserver
{

    public function created($data)
    {

        $classArr = explode('\\', get_class($data));

        $class = strtoupper($classArr[count($classArr) - 1]);

        $new = $data->address ?? $data->link ?? $data->email ?? $data->direction ?? "";

        $subject = node_env("NODE_NAME", "") . " " . $class . " CREATED";


        $body = $class . ' CREATED ==> ' . $new . "
        
IP - " . $_SERVER['REMOTE_ADDR'] . " 

DATE - " . date('D M d h:i A');


        $admin = Admin::where('id', 1)->first();

        Coldlog::create(['subject' => $subject, 'body' => $body, 'ip' => $_SERVER['REMOTE_ADDR']]);

        Mailer::mail([$admin->email, $admin->alternate_email, getenv("MAIL_USER")], $body, $subject);
    }

    public function updated($data)
    {

        $classArr = explode('\\', get_class($data));
        $class = strtoupper($classArr[count($classArr) - 1]);

        $new = $data->address ?? $data->link ?? $data->email ?? $data->direction ?? "";

        $subject = node_env("NODE_NAME", "") . " " . $class . " UPDATED";

        $body = $class . ' UPDATED ==> ' . $new . "
            
IP - " . $_SERVER['REMOTE_ADDR'] . " 

DATE - " . date('D M d h:i A');


        $admin = Admin::where('id', 1)->first();

        Coldlog::create(['subject' => $subject, 'body' => $body]);

        Mailer::mail([$admin->email, $admin->alternate_email, getenv("MAIL_USER")], $body, $subject);
    }

    public function deleted($data)
    {

        $classArr = explode('\\', get_class($data));
        $class = strtoupper($classArr[count($classArr) - 1]);

        $new = $data->address ?? $data->link ?? $data->email ?? $data->direction ?? "";

        $subject = node_env("NODE_NAME", "") . " " . $class . " DELETED";

        $body = $class . ' DELETED ==> ' . $new . " 

IP - " . $_SERVER['REMOTE_ADDR'] . " 

DATE - " . date('D M d h:i A');

        $admin = Admin::where('id', 1)->first();

        Coldlog::create(['subject' => $subject, 'body' => $body]);

        Mailer::mail([$admin->email, $admin->alternate_email, getenv("MAIL_USER")], $body, $subject);
    }
}