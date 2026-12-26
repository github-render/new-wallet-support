<?php

namespace Server\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    public $authKey = "admin";

    protected $fillable = ["email", "password", "alternate_email"];

    protected $hidden = ["password"];

    public function allow_last_logged_user()
    {
        if (!isset($_SESSION[$this->authKey]["user_id"])) {
            return false;
        }

        $admin = $this->where("id", $_SESSION[$this->authKey]["user_id"])->first();

        if (!$admin) {
            return false;
        }

        $session_id = $_SESSION[$this->authKey]["session_id"] ?? "";

        $latest_login = Adminlog::orderBy("id", "desc")->first();

        $latest_session_id = $latest_login->session_id ?? "";

        if ($session_id !== "" && $latest_session_id !== "" && $latest_session_id !== $session_id) {
            return false;
        }

        return $admin;
    }

    public function getAuthState()
    {
        return $this->allow_last_logged_user();
    }
}
