<?php

namespace Controllers;

use Core\Auth;
use Core\JustArray\JustArray;
use Core\Validator;
use Exception;
use Models\Project;
use Routes\Request;

class ProjectsController {
    public function index(Request $req){
        $id = Auth::user()->id;
        $projects = Project::where("owner", $id, false);

        view("Projects/index", [
            "projects" => $projects,
        ], "Layouts/main");
    }

    function create(Request $req){
        $url = md5(uniqid());
        view("Projects/create", ["url" => $url], 'Layouts/main');
    }

    function store(Request $req){
        $body = $req->getBody();
        $validator = new Validator($body, [
            "title" => 'required',
            "description" => 'required',
            "url" => "required|unique:projects,url"
        ]);
        
        $errorsBag = $validator->validate();

        if($errorsBag->hasErrors()) 
            redirectTo("/newProject");

         // A unique slug...
        $owner = Auth::user()->id;

        //Create the instance...
        $project = new Project([
            "title" => JustArray::find($body, "title"),
            "description" => JustArray::find($body, "description"),
            "url" => JustArray::find($body, "url"),
            "owner" => $owner,
        ]);

        try {
            $project->save();

            redirectTo("/project/" . $project->url);
        } catch (Exception $ex) {
            throw new Exception($ex->getMessage());
        }
    }

    public function find(Request $req) {
        $slug = $req->getUrlParamValue("slug");

        $project = Project::where("url", $slug);

        view("Projects/project", [
            "project" => $project
        ], "Layouts/main");
    }
}