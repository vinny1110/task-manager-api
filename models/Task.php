<?php
class Task {
    private $conn;
    private $table = "tasks";

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET ALL
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET SINGLE
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE
    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)"
        );
        return $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['status'] ?? 'pending'
        ]);
    }

    // UPDATE
    public function update($id, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE tasks SET title=?, description=?, status=? WHERE id=?"
        );
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['status'],
            $id
        ]);
    }

    // DELETE
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM tasks WHERE id=?");
        return $stmt->execute([$id]);
    }
}