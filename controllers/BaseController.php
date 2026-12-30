<?php
require_once __DIR__ . "/../includes/auth.php";

class BaseController {
    protected $conn;
    protected $basePath;

    public function __construct($conn, $basePath = "") {
        $this->conn = $conn;
        $this->basePath = $basePath;
    }

    protected function render($viewPath, $data = array()) {
        global $currentUser, $remaining, $userId, $clubId;
        $basePath = $this->basePath;
        extract($data);
        include __DIR__ . "/../views/" . $viewPath . ".php";
    }

    protected function redirect($path) {
        header("Location: " . $this->basePath . $path);
        exit;
    }

    protected function json($payload) {
        header("Content-Type: application/json");
        echo json_encode($payload);
        exit;
    }
}
?>
