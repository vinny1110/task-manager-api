<?php
header("Content-Type: application/json");

require_once "config/database.php";
require_once "controllers/TaskController.php";
require_once "core/Router.php";

$db = (new Database())->connect();
$controller = new TaskController($db);
$router = new Router($controller);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['url'] ?? '';

$router->handle($method, $uri);