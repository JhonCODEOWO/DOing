<?php

namespace Controllers;

use Core\Auth;
use Core\JustArray\JustArray;
use Core\Session;
use Core\Validator;
use Models\User;
use Routes\Request;

class AuthController {
    function login(Request $req){
        view('Auth/login', [], "Layouts/auth");
    }

    function loginIn(Request $req){
        $body = $req->getBody();

        $validator = new Validator($body, [
            "email" => 'required|exists:users,email',
            "password" => 'required',
        ]);

        $errorBag = $validator->validate();

        if($errorBag->hasErrors()) redirectTo("/login");

        $user = Auth::attempt(
            JustArray::find($body, 'email'),
            JustArray::find($body, 'password'),
            false
        );

        if($user == null) {
            $errorBag->add("The password doesn't match, try again.", 'password', true);
            redirectTo("/login");
        }

        $user = User::find($user["id"]);

        if($user->confirmed != 1) {
            Session::flash('old.message', "Para poder acceder primero debes confirmar tu cuenta, revisa tu bandeja de entrada en tu correo.");
            redirectTo("/login");
        }

        //Login the user...
        Auth::login([
            "id" => $user->id,
            "modelClassName" => User::class,
        ]);
        redirectTo("/");
    }
    function logout(Request $req){
        Auth::logout();
        redirectTo("/");
    }
}