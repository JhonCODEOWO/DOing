<?php

use Controllers\AuthController;
use Controllers\ProjectsController;
use Controllers\TasksController;
use Controllers\UserController;
use Core\JustArray\JustArray;
use Middlewares\AuthMiddleware;
use Middlewares\IsProjectOwner;
use Routes\Router;

require_once __DIR__ . '/../includes/app.php';

$router = new Router();

//Registering routes.
$router->get('/', [ProjectsController::class, 'index'], [AuthMiddleware::class]);
$router->get('/project/{slug}', [ProjectsController::class, 'find'], [AuthMiddleware::class, IsProjectOwner::class]);
$router->get('/newProject', [ProjectsController::class, 'create'], [AuthMiddleware::class]);
$router->post('/newProject', [ProjectsController::class, 'store'], [AuthMiddleware::class]);
$router->get('/profile', [UserController::class, 'viewProfile'], [AuthMiddleware::class]);
$router->get('/tasks/{projectId}', [TasksController::class, 'index'], [AuthMiddleware::class]);

//Auth paths
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'loginIn']);
$router->get('/logout', [AuthController::class, 'logout']);

//User management
$router->get("/account/create", [UserController::class, 'create']);
$router->post("/account/create", [UserController::class, 'store']);
$router->post("/account/delete/{id}", [UserController::class, 'delete']);

//Paths to render information
$router->get("account/confirm", [UserController::class, 'confirm']);
$router->get("account/confirm/{token}", [UserController::class, 'accountConfirmed']);

//Restore password paths
$router->get('account/restorePassword', [UserController::class, 'restorePassword']);
$router->post('account/restorePassword', [UserController::class, 'requestRestorePassword']);
$router->get('account/resetPassword/{token}', [UserController::class, 'resetPassword']);
$router->post('account/resetPassword', [UserController::class, 'changePassword']);

/**
 * if you want use a controller instead
 * $router->get(
 *      'route', 
 *      [Controller::class, 'methodToHandleTheAction'],
 *      [Middleware::class, ...](optional)
 * );
 */

//Handling the incoming request.
$router->checkRoutes();