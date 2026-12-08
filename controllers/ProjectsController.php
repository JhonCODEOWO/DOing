<?php

namespace Controllers;

use Core\Validator;
use Routes\Request;

class ProjectsController {
    public function index(Request $req){
        view("Projects/index", [], "Layouts/main");
    }

    function create(Request $req){
        view("Projects/create", [], 'Layouts/main');
    }

    function store(Request $req){
        $body = $req->getBody();
        $validator = new Validator($body, [
            "title" => 'required',
            "description" => 'required',
        ]);
        
        debug("Stores a project");
    }
}