<?php

namespace Controllers;

use Core\Response;
use Core\Validator;
use Models\Task;
use Routes\Request;

class TasksController {
    public function index(Request $req){
        $projectId = $req->getUrlParamValue('projectId');
        $validation = new Validator(["projectId" => $projectId], [
            "projectId" => 'required|exists:projects,id'
        ]);

        $errorBag = $validation->validate();
        if($errorBag->hasErrors()) Response::json($errorBag->all(), 402);
        Response::json(Task::where('projectId', $projectId, false), 200);
    }
}