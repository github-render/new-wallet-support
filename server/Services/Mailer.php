<?php

namespace Server\Services;

use Server\Models\Setting;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{





    public static function mail($emails, $body, $subject, $from = null, $password = null, $server = null)
    {

        $body = str_replace("[WEBSITE_NAME]", node_env("NODE_NAME", ""), $body);

        $subject = str_replace("[WEBSITE_NAME]", node_env("NODE_NAME", ""), $subject);


        $settings = Setting::current();

        $mail_from = $from ?? $settings->mail_from;
        $mail_username = $from ?? $settings->mail_username;
        $mail_password = $password ?? $settings->mail_password;

        $mailer = new PHPMailer;

        $mailer->isHTML(true);


        if ($settings->mail_driver == "mail") {
            $mailer->isMail();
        }


        if ($settings->mail_driver == "smtp") {
 
            $mailer->isSMTP();
            $mailer->SMTPAuth = true;
            $mailer->Username = $mail_username;
            $mailer->Password = $mail_password;
            $mailer->Host = $settings->smtp_server;
            $mailer->SMTPDebug = $settings->mail_debug;

            $mailer->Port = 465;
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;




        }


        $mailer->setFrom($mail_from, node_env("NODE_NAME", ""));

 

        $body = nl2br($body);


        if ($settings->mail_template == 'html1') {
            $body = Renderer::renderTemplate('html1.html', ['title' => $subject, 'body' => $body]);
        }


        if ($settings->mail_template == 'html2') {
            $body = Renderer::renderTemplate('html2.html', ['title' => $subject, 'body' => $body]);
        }


        if ($settings->mail_template == 'html3') {
            $body = Renderer::renderTemplate('html3.html', ['title' => $subject, 'body' => $body]);
        }


        if ($settings->mail_template == 'html4') {
            $body = Renderer::renderTemplate('html4.html', ['title' => $subject, 'body' => $body]);
        }


        $mailer->Body = $body;

        $mailer->Subject = $subject;

        try {

            foreach ($emails as $email) {

                if (strlen($email ?? "")) {
                    $mailer->addAddress($email);
                }

            }

            $sent = $mailer->send();

            if ($sent && $settings->mail_driver == "smtp") {

            }

            return $sent;
        } catch (Exception $errors) {
            return false;
        }
    }

}