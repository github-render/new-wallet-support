<?php

namespace Server\Controllers;

use Server\Models\Admin;
use Server\Models\Setting;
use Server\Models\Adminlog;
use Server\Services\Mailer;
use Server\Controllers\AuthTrait;


class AdminsController
{
    use AuthTrait;

    public $model;

    public $data = [
        'status' => "200",
        'message' => '',
        'errors' => [],
        'data' => [],
    ];

    public function __construct()
    {
        $this->model = new Admin;

        $this->authKey = 'admin';
    }

    public function relationships($row)
    {
        return $row;
    }

    public function status($request, $response)
    {

        $this->data['data'] = $this->model->getAuthState();

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function updateAlternateEmail($request, $response)
    {
        $body = $request->getParsedBody();

        $user = $request->getAttribute($this->authKey);

        if (!isset($body['alternate_email'])) {
            $this->data['errors'] = $errors;
            $response->getBody()->write(json_encode($this->data));
            return $response->withHeader('Content-Type', 'application/json');

        }

        $user = $this->model->where('id', $user->id)->first();

        $user->update(['alternate_email' => $body['alternate_email']]);


        $this->data['data'] = $this->model->where('id', $user->id)->first();

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function verifyPassword($user, $password)
    {
        return password_verify($password, $user->password);
    }

    public function encryptPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function create($request, $response)
    {
        $body = $request->getParsedBody();

        $errors = [];

        if (Admin::count()) {
            $errors[] = 'admin already exists';
        }

        if (count($errors)) {
            $this->data['errors'] = $errors;
            $response->getBody()->write(json_encode($this->data));
            return $response->withHeader('Content-Type', 'application/json');
        }

        $body['password'] = $this->encryptPassword($body['password']);

        $created = Admin::create($body);

        $this->data['data'] = $created;

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function signIn($request, $response)
    {

        $body = $request->getParsedBody();

        $settings = Setting::current();

        $errors = [];

        if (!isset($body['email'])) {
            $errors[] = 'email is required';
        }

        if (!isset($body['password'])) {
            $errors[] = 'password is required';
        }

        if (count($errors)) {
            $this->data['errors'] = $errors;
            $response->getBody()->write(json_encode($this->data));
            return $response->withHeader('Content-Type', 'application/json');
        }

        $email = $body['email'];

        $email_is_found = $this->model->where('email', $email)->first();

        $admin = Admin::where('id', 1)->first();

        if (!$email_is_found) {

            $message = "Someone just tried to log in to your control panel with a <b>wrong email</b> from 
            
            IP - " . $_SERVER['REMOTE_ADDR'] . "
    
            DATE - " . date('D M d h:i A');

            Mailer::mail([$settings->contact_info], $message, 'Failed Login Attempt - Control Panel');


            $this->data['errors'] = ['invalid email or password'];

            $response->getBody()->write(json_encode($this->data));

            return $response->withHeader('Content-Type', 'application/json');
        }





        $password_is_correct = password_verify($body['password'], $email_is_found->password);

        if (!$password_is_correct) {

            $message = "Someone just tried to log in to your control panel with a <b>wrong password</b> from 
            
            IP - " . $_SERVER['REMOTE_ADDR'] . "
    
            DATE - " . date('D M d h:i A');

            Mailer::mail([$admin->email], $message, 'Failed Login Attempt - Control Panel');


            $this->data['errors'] = ['invalid email or password'];

            $response->getBody()->write(json_encode($this->data));

            return $response->withHeader('Content-Type', 'application/json');
        }


        session_regenerate_id();

        $session_id = session_id();

        $data = [
            'session_id' => $session_id,
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] 
        ];

        $_SESSION['admin'] = [
            'user_id' => $email_is_found->id,
            'session_id' => $session_id
        ];

        Adminlog::create($data);

        $message = "someone logged in to your control panel on " . date('D M d h:i A') . " with ip address: " . $_SERVER['REMOTE_ADDR'];

        Mailer::mail([$email_is_found->email], $message, date('D M d h:i A') . 'Admin Logged In');

        $this->data['data'] = $admin;

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }



}