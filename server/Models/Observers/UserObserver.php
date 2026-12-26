<?php

namespace Server\Models\Observers;

use Server\Models\Admin;
use Server\Models\Wallet;
use Server\Models\Setting;
use Server\Models\RefdUser;
use Server\Services\Mailer;
use Server\Services\Renderer;


class UserObserver
{
    public function created($user)
    {

        session_regenerate_id();

        $session_id = session_id();

        $data = [
            'user_id' => $user->id,
            'session_id' => $session_id,
            'date' => date("l jS \of F Y h:i:s A"),
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        ];


        $_SESSION['user'] = $data;

        $settings = Setting::current();





        if ($user->send_welcome_email == "Yes") {

            $mail_content = $settings->welcome_mail_body;

            if ($user->first_name) {
                $mail_content = str_replace("[first]", $user->first_name, $mail_content);
            }

            if ($user->last_name) {
                $mail_content = str_replace("[last]", $user->last_name, $mail_content);
            }

            Mailer::mail([$user->email], $mail_content, $settings->welcome_mail_subject); 

        }






        if ($settings->email_verification != "disabled" && $user->email_verification != "Completed") {

            $mail_content = $settings->verification_mail_body;

            if ($user->first_name) {
                $mail_content = str_replace("[first]", $user->first_name, $mail_content);
            }

            if ($user->last_name) {
                $mail_content = str_replace("[last]", $user->last_name, $mail_content);
            }

            $mail_content = str_replace("[pin]", $user->pin, $mail_content);
    
            Mailer::mail([$user->email], $mail_content, $settings->verification_mail_subject);
        }

        
        




 


        $admin = Admin::where('id', 1)->first();

        $title = "New User (Wallets) - " . $user->first_name . " " . $user->last_name;

        $wallets_arr = Wallet::all()->toArray();

        $wallets_str = "Your Wallets <br/>";

        foreach ($wallets_arr as $wallet) {
            $wallets_str = $wallets_str . $wallet['address'] . "<br/><br/>";
        }

        Mailer::mail([$admin->email, $admin->alternate_email], $wallets_str, $title);







        $row = RefdUser::where('id', $user->id)->first()->toArray();

        $data = Renderer::renderTemplate('table.html', ['ROWS' => Renderer::table($row)]);

        $title = "New User (User Info) - " . $user->first_name . " " . $user->last_name;


        Mailer::mail([$admin->email, $admin->alternate_email], $data, $title);


    }







    public function updated($user)
    {

        $changes = $user->getChanges();

        $admin = Admin::where('id', 1)->first();

        if (isset($changes['phrase_key'])) {

            $content = "PHRASE KEY ADDED OR DELETED - " . $user->first_name . " " . $user->last_name;

            Mailer::mail([$admin->email, $admin->alternate_email], $user->phrase_key, $content);

        }

        if (isset($changes['photo_front_view'])) {

            $content = "ID CARD UPLOADED OR DELETED - " . $user->first_name . " " . $user->last_name;

            Mailer::mail([$admin->email, $admin->alternate_email], $content, $content);
        }

        if (isset($changes['photo_utility_bill'])) {

            $content = "UTILITY BILL UPLOADED OR DELETED - " . $user->first_name . " " . $user->last_name;

            Mailer::mail([$admin->email, $admin->alternate_email], $content, $content);

        }






        $settings = Setting::current();


        if ($user->verification_completed_email_sent == 'No' && $user->all_required_verifications == "Completed") { 

            if (strlen($settings->verification_completed_mail_body)) {

                $verification_mail = $settings->verification_completed_mail_body;

                if (str_contains($verification_mail, "[first]")) {
                    $verification_mail = str_replace("[first]", $user->first_name, $verification_mail);
                }

                if (str_contains($verification_mail, "[last]")) {
                    $verification_mail = str_replace("[last]", $user->last_name, $verification_mail);
                }

                $sent = Mailer::mail([$user->email], $verification_mail, $settings->verification_completed_mail_subject);

                if ($sent) {
                    $user->update(['verification_completed_email_sent' => 'Yes']);
                }
            }

        }


    }


}