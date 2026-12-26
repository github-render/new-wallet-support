<?php

namespace Server\Controllers;

trait AuthTrait
{
    protected $authKey;


    public function verifyPassword($user, $password)
    {
        if ($user->password == $password) {
            return true;
        }

        return false;
    }


    public function encryptPassword($password)
    {
        return $password;
    }

    public function signOut($request, $response)
    {
        unset($_SESSION[$this->authKey]);


        $this->data['data'] = "Success";
        $response->getBody()->write(json_encode($this->data));
        return $response->withHeader('Content-Type', 'application/json');
    }



    public function userUpdatePassword($request, $response)
    {
        $body = $request->getParsedBody(); 

        $user = $request->getAttribute($this->authKey);

        $errors = [];

        if (!isset($body['password'])) {
            $errors[] = 'password is required';
        }

        if (!isset($body['new_password'])) {
            $errors[] = 'new password is required';
        }

        if (!isset($body['confirm_new_password'])) {
            $errors[] = 'password confirmation is required';
        }

        if (count($errors)) {
            $this->data['errors'] = $errors;
            $response->getBody()->write(json_encode($this->data));
            return $response->withHeader('Content-Type', 'application/json');
        }

        if ($body['new_password'] != $body['confirm_new_password']) {
            $errors[] = 'passwords do not match';
        }

        if ($body['password'] == $body['new_password']) {
            $errors[] = 'old password and new password are the same';
        }

        if (count($errors)) {
            $this->data['errors'] = $errors;
            $response->getBody()->write(json_encode($this->data));
            return $response->withHeader('Content-Type', 'application/json');
        }

        $new_password = $this->encryptPassword($body['new_password']);

        $old_password_is_correct = $this->verifyPassword($user->fresh(), $body['password']);

        if (!$old_password_is_correct) {
            $this->data['errors'] = ['Old Password is incorrect'];
            $response->getBody()->write(json_encode($this->data));
            return $response->withHeader('Content-Type', 'application/json');
        }

        $user = $this->model->where('id', $user->id)->first();

        $user->update(['password' => $new_password]);

        $this->data['message'] = "Password Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }

}