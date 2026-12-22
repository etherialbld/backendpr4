<?php

require_once './db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $mysqli->prepare("SELECT * FROM users WHERE ID = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            
            if (!$user) sendError('User not found', 404);
            
            $stmtOrders = $mysqli->prepare("SELECT * FROM orders WHERE user_id = ?");
            $stmtOrders->bind_param("i", $id);
            $stmtOrders->execute();
            $ordersResult = $stmtOrders->get_result();
            
            $user['orders'] = [];
            while ($row = $ordersResult->fetch_assoc()) {
                $user['orders'][] = $row;
            }
            
            sendJson($user);
        } else {
            $result = $mysqli->query("SELECT * FROM users ORDER BY ID");
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            sendJson($users);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['name']) || empty($input['surname'])) {
            sendError('Fields "name" and "surname" are required', 400);
        }
        
        $stmt = $mysqli->prepare("INSERT INTO users (name, surname) VALUES (?, ?)");
        $name = $input['name'];
        $surname = $input['surname'];
        
        $stmt->bind_param("ss", $name, $surname);
        $stmt->execute();
        
        sendJson([
            'message' => 'User created',
            'id' => (int)$mysqli->insert_id
        ], 201);
        break;

    case 'PUT':
        if (!$id) sendError('ID is required', 400);
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || (empty($input['name']) && empty($input['surname']))) {
            sendError('At least one field ("name" or "surname") is required', 400);
        }
        
        $stmtCheck = $mysqli->prepare("SELECT ID FROM users WHERE ID = ?");
        $stmtCheck->bind_param("i", $id);
        $stmtCheck->execute();
        if (!$stmtCheck->get_result()->fetch_assoc()) {
            sendError('User not found', 404);
        }
        
        $updates = [];
        $types = '';
        $params = [];
        
        if (!empty($input['name'])) {
            $updates[] = "name = ?";
            $types .= 's';
            $params[] = $input['name'];
        }
        
        if (!empty($input['surname'])) {
            $updates[] = "surname = ?";
            $types .= 's';
            $params[] = $input['surname'];
        }
        
        $types .= 'i';
        $params[] = $id;
        
        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE ID = ?";
        $stmt = $mysqli->prepare($sql);
        
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        
        sendJson([
            'message' => 'User updated',
            'id' => $id
        ]);
        break;

    case 'DELETE':
        if (!$id) sendError('ID is required', 400);
        
        $stmt = $mysqli->prepare("DELETE FROM users WHERE ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        if ($mysqli->affected_rows === 0) sendError('User not found', 404);
        
        sendJson(['message' => 'User deleted']);
        break;

    default:
        sendError('Method not allowed', 405);
}

?>