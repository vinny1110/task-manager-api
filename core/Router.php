<?php
class Router {
    private $controller;

    public function __construct($controller) {
        $this->controller = $controller;
    }

    public function handle($method, $uri) {
        $uri = explode('/', trim($uri, '/'));

        if ($uri[0] !== "tasks") {
            http_response_code(404);
            echo json_encode(["error" => "Invalid route"]);
            return;
        }

        $id = $uri[1] ?? null;

        switch ($method) {
            case 'GET':
                $id ? $this->controller->show($id) : $this->controller->index();
                break;

            case 'POST':
                $this->controller->store();
                break;

            case 'PUT':
                $this->controller->update($id);
                break;

            case 'DELETE':
                $this->controller->destroy($id);
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Method not allowed"]);
        }
    }
}