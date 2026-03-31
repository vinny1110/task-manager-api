<?php
require_once "models/Task.php";

class TaskController {
    private $task;

    public function __construct($db) {
        $this->task = new Task($db);
    }

    private function response($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data);
    }

    // GET /tasks
    public function index() {
        $tasks = $this->task->getAll();
        $this->response($tasks);
    }

    // GET /tasks/{id}
    public function show($id) {
        $task = $this->task->getById($id);

        if (!$task) {
            return $this->response(["error" => "Task not found"], 404);
        }

        $this->response($task);
    }

    // POST /tasks
    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['title'])) {
            return $this->response(["error" => "Title required"], 400);
        }

        $this->task->create($data);
        $this->response(["message" => "Task created"], 201);
    }

    // PUT /tasks/{id}
    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$this->task->getById($id)) {
            return $this->response(["error" => "Task not found"], 404);
        }

        $this->task->update($id, $data);
        $this->response(["message" => "Task updated"]);
    }

    // DELETE /tasks/{id}
    public function destroy($id) {
        if (!$this->task->getById($id)) {
            return $this->response(["error" => "Task not found"], 404);
        }

        $this->task->delete($id);
        $this->response(["message" => "Task deleted"]);
    }
}