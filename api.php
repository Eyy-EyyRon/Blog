<?php
header('Content-Type: application/json');
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        // Fetch all comments
        $stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        // Add new comment
        if(isset($_POST['author']) && isset($_POST['content'])) {
            $sql = "INSERT INTO comments (author, content) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST['author'], $_POST['content']]);
            echo json_encode(['status' => 'success']);
        }
        break;

    case 'PUT':
        // Edit comment (Admin only logic handled via UI for this demo)
        if(isset($input['id']) && isset($input['content'])) {
            $sql = "UPDATE comments SET content = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$input['content'], $input['id']]);
            echo json_encode(['status' => 'updated']);
        }
        break;

    case 'DELETE':
        // Delete comment (Admin only)
        if(isset($input['id'])) {
            $sql = "DELETE FROM comments WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$input['id']]);
            echo json_encode(['status' => 'deleted']);
        }
        break;
}
?>