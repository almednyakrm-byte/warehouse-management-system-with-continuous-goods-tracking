<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin for edit/deletion
$isAdmin = ($userRole == 'admin');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method == 'GET') {
    // Validate and sanitize inputs
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    
    // Check if ID is valid
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    
    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM بضائع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    
    // Execute query
    $stmt->execute();
    
    // Fetch result
    $result = $stmt->fetch();
    
    // Check if result exists
    if (!$result) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
        exit;
    }
    
    // Output result
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
}

// Handle POST request
elseif ($method == 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize inputs
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'], FILTER_VALIDATE_FLOAT);
    
    // Check if inputs are valid
    if (!$name || !$description || !$price) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO بضائع (name, description, price) VALUES (:name, :description, :price)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    
    // Execute query
    $stmt->execute();
    
    // Get last inserted ID
    $lastID = $pdo->lastInsertId();
    
    // Output result
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $lastID));
}

// Handle PUT request
elseif ($method == 'PUT') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize inputs
    $id = filter_var($input['id'], FILTER_VALIDATE_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'], FILTER_VALIDATE_FLOAT);
    
    // Check if user is admin
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Check if ID is valid
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    
    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE بضائع SET name = :name, description = :description, price = :price WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    
    // Execute query
    $stmt->execute();
    
    // Output result
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
}

// Handle DELETE request
elseif ($method == 'DELETE') {
    // Validate and sanitize inputs
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    
    // Check if user is admin
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Check if ID is valid
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    
    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM بضائع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    
    // Execute query
    $stmt->execute();
    
    // Output result
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
}