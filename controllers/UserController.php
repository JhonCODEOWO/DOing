<?php

namespace Controllers;

use Core\JustArray\JustArray;
use Core\Mailer\Mailer;
use Core\Session;
use Core\Validator;
use Error;
use Exception;
use Models\User;
use Routes\Request;

class UserController {
    function create(){
        view("User/create", [], "Layouts/auth");
    }

    function store(Request $req){
        $body = $req->getBody();

        $validator = new Validator($body, [
            "name" => 'required',
            "last_name" => 'required',
            "email" => 'required|email|unique:users,email',
            "password" => 'required|minLength:8',
            "password_confirmation" => 'required|confirmed:password|minLength:8',
        ]);

        $errorBag = $validator->validate();

        $user = User::where('email', JustArray::find($body, "email"));

        if($errorBag->hasErrors()) redirectTo("/account/create");

        $token = uniqid();
        //Create account
        $user = new User($body);
        $user->rehydrate([
            "token" => $token, 
            "password" => password_hash(JustArray::find($body, 'password'), PASSWORD_BCRYPT)
        ]);

        try {
            $user->save();
            //Send a email if success
            $mailer = new Mailer([], ["jjv20618@gmail.com"], "Confirm your account.");
            $mailer->useTemplate("confirmAccount", ["token" => $user->token]);
            $mailer->send();

            redirectTo("/account/confirm");
        } catch (Exception $ex) {
            $error = $ex->getMessage();
            throw new Error("An error unexpected has occurred $error");
        }
    }

    function confirm(){
        view("User/confirm", [], "Layouts/auth");
    }

    function accountConfirmed(Request $req){
        $result = false;
        $token = $req->getUrlParamValue('token');

        $user = User::where('token', $token);

        if($user && $user->confirmed === '0'){
            $user->update(["confirmed" => "1", "token" => ""]);
            $result = true;
        }

        view("User/accountConfirmed", ["result" => $result], "Layouts/auth");
    }

    function delete(){

    }

    function restorePassword(){
        view("User/restorePassword", [], "Layouts/auth");
    }

    function requestRestorePassword(Request $req){
        $body = $req->getBody();
        $validator = new Validator($body, [
            "email" => "required|email|exists:users,email"
        ]);

        $errorBag = $validator->validate();

        if($errorBag->hasErrors()) redirectTo("/account/restorePassword");

        $user = User::where("email", JustArray::find($body, "email"));

        if($user->confirmed !== '1' || strlen($user->token) !== 0) {
            $errorBag->add("It seems you have another confirmation waiting to be completed before, finish it and try again", "email", true);
            redirectTo("/account/restorePassword");
        }

        try {
            $result = $user->update(["token" => uniqid()]);
            if(!$result) throw new Error("Can't update token successfully.");

            $mailer = new Mailer([], [$result->email], "Restablecer contraseña");
            $mailer->useTemplate("restorePassword", [
                "name" => $result->name,
                "token" => $result->token
            ]);
            $mailer->send();

            Session::flash("old.mailSent", "Hemos enviado un correo electrónico para el restablecimiento de tu cuenta.");
            redirectTo("/account/restorePassword");
        } catch (Exception $ex) {
            debug($ex->getMessage());
        }
    }

    function resetPassword(Request $req){
        view("User/changePassword", [
            "token" => $req->getUrlParamValue('token')
        ], "Layouts/auth");
    }

    function changePassword(Request $req){
        $body = $req->getBody();
        $token = JustArray::find($body, 'token');

        $validator = new Validator($body, [
            "password" => "required|minLength:8",
            "password_confirmation" => "required|minLength:8|confirmed:password",
            "token" => "required|minLength:13|exists:users,token"
        ]);

        $errorBag = $validator->validate();
        if($errorBag->hasErrors()) redirectTo("/account/resetPassword/$token");
        
        $password = JustArray::find($body, "password");
        $user = User::where('token', $token);
        $user->update(["password" => password_hash($password, PASSWORD_BCRYPT), "token" => '']);

        //Redirect to login or to a information page.
        Session::flash('old.message', "Password changed successfully.");
        redirectTo("/login");
    }

    function viewProfile(){
        view("Projects/profile", [], "Layouts/main");
    }
}