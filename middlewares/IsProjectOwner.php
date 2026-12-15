<?php

namespace Middlewares;

use Closure;
use Core\Auth;
use Core\Interfaces\MiddlewareInterface;
use Models\Project;
use Routes\Request;

/**
 *  Middleware to check if a user owns a project.
 */
class IsProjectOwner implements MiddlewareInterface {
    function handle(Request $req, Closure $next): mixed
    {
        $project = Project::where("url",$req->getUrlParamValue("slug"));

        if(!$project->owner == Auth::user()->id) redirectTo("/");

        return $next($req);
    }
}