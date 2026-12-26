<?php

namespace Server\Services;

use Server\Models\Upload;
use Server\Models\Setting;

class Uploader
{

    public static function upload($key, $type = "")
    {


        $ip = $_SERVER['REMOTE_ADDR'];

        if ($ip == "::1") {$ip = "127.0.0.1";}

        $ip = str_replace(".", "-", $ip);


        $settings = Setting::current();

        if ($settings->file_uploads == "disabled") {
            return [
                'fullname' => '',
                'errors' => ['file uploads disabled'],
            ];
        }

        if (!isset($_FILES[$key])) {
            return [
                'fullname' => '',
                'errors' => ['file is required'],
            ];
        }

        if (($_FILES[$key]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $tooBig = in_array($_FILES[$key]['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
            return [
                'fullname' => '',
                'errors' => [$tooBig ? 'image is too large, please upload a smaller photo' : 'file upload failed, please try again'],
            ];
        }


        try {
            $uploadsCount = Upload::count();

            $new_name = $uploadsCount + 1 . "-" . date('Y-m-d')."-".$ip."-".time().".jpg";

            move_uploaded_file($_FILES[$key]['tmp_name'], IMAGE_DIR . $new_name);

            Upload::create([
                'name' => "/uploads/" . $new_name, 
                'size' => $_FILES[$key]['size'],
                'uploader_ip' => $_SERVER['REMOTE_ADDR'],
                'uploader_user_agent' => $_SERVER['HTTP_USER_AGENT'],
            ]);

            return [
                'errors' => [],
                'fullname' => "/uploads/" . $new_name,
            ];


        } catch (\Exception $e) {
            return [
                'fullname' => '',
                'errors' => [$e->getMessage()],
            ];
        }

    }
}
