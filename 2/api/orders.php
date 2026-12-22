<?php

require_once './db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $mysqli->prepare("
                SELECT o.*, u.name, u.surname
                FROM orders o
                JOIN users u ON o.user_id = u.ID
                WHERE o.ID = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $order = $result->fetch_assoc();
            
            if (!$order) sendError('Order not found', 404);
            sendJson($order);
        } else {
            $result = $mysqli->query("
                SELECT o.*, u.name, u.surname 
                FROM orders o
                JOIN users u ON o.user_id = u.ID
                ORDER BY o.ID
            ");
            $orders = [];
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
            sendJson($orders);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['user_id']) || empty($input['product_name']) || !isset($input['price'])) {
            sendError('Fields "user_id", "product_name", "price" are required', 400);
        }
        
        $stmtCheck = $mysqli->prepare("SELECT ID FROM users WHERE ID = ?");
        $stmtCheck->bind_param("i", $input['user_id']);
        $stmtCheck->execute();
        if (!$stmtCheck->get_result()->fetch_assoc()) {
            sendError('User not found', 404);
        }
        
        $stmt = $mysqli->prepare("
            INSERT INTO orders (user_id, product_name, quantity, price, status) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $user_id = (int)$input['user_id'];
        $product_name = $input['product_name'];
        $quantity = $input['quantity'] ?? 1;
        $price = (float)$input['price'];
        $status = $input['status'] ?? 'new';
        
        $stmt->bind_param("isiss", $user_id, $product_name, $quantity, $price, $status);
        $stmt->execute();
        
        sendJson([
            'message' => 'Order created',
            'id' => (int)$mysqli->insert_id
        ], 201);
        break;

    case 'PUT':
        if (!$id) sendError('ID is required', 400);
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['status'])) {
            sendError('Field "status" is required', 400);
        }
        
        $validStatuses = ['new', 'processing', 'done', 'cancelled'];
        if (!in_array($input['status'], $validStatuses)) {
            sendError('Invalid status. Must be one of: ' . implode(', ', $validStatuses), 400);
        }
        
        $stmtCheck = $mysqli->prepare("SELECT ID FROM orders WHERE ID = ?");
        $stmtCheck->bind_param("i", $id);
        $stmtCheck->execute();
        if (!$stmtCheck->get_result()->fetch_assoc()) {
            sendError('Order not found', 404);
        }
        
        $status = $input['status'];
        $stmt = $mysqli->prepare("UPDATE orders SET status = ? WHERE ID = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        
        sendJson([
            'message' => 'Order status updated',
            'id' => $id,
            'new_status' => $status
        ]);
        break;

    case 'DELETE':
        if (!$id) sendError('ID is required', 400);
        
        $stmt = $mysqli->prepare("DELETE FROM orders WHERE ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        if ($mysqli->affected_rows === 0) sendError('Order not found', 404);
        
        sendJson(['message' => 'Order deleted']);
        break;

    default:
        sendError('Method not allowed', 405);
}

?>