<?php

namespace Controllers;

use Routes\Request;

class ProjectsController {
    public function index(Request $req){
        view("Projects/index", [], "Layouts/main");
    }
}