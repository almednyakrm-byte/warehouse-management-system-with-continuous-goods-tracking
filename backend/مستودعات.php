<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['id'])) {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get data by ID
    $stmt = $pdo->prepare('SELECT * FROM مستودعات WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $data = $stmt->fetch();

    // Return data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Handle GET request (all data)
if (isset($_GET['all'])) {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all data
    $stmt = $pdo->prepare('SELECT * FROM مستودعات');
    $stmt->execute();
    $data = $stmt->fetchAll();

    // Return data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Handle POST request
if (isset($input['name']) && isset($input['address'])) {
    // Validate input
    if (empty($input['name']) || empty($input['address'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($input['address'], FILTER_SANITIZE_STRING);

    // Insert data
    $stmt = $pdo->prepare('INSERT INTO مستودعات (name, address) VALUES (:name, :address)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->execute();

    // Return success
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Data inserted successfully'));
    exit;
}

// Handle PUT request
if (isset($input['id']) && isset($input['name']) && isset($input['address'])) {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input
    if (empty($input['name']) || empty($input['address'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($input['address'], FILTER_SANITIZE_STRING);

    // Update data
    $stmt = $pdo->prepare('UPDATE مستودعات SET name = :name, address = :address WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->execute();

    // Return success
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Data updated successfully'));
    exit;
}

// Handle DELETE request
if (isset($input['id'])) {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete data
    $stmt = $pdo->prepare('DELETE FROM مستودعات WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    // Return success
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Data deleted successfully'));
    exit;
}

// Return error
http_response_code(400);
echo json_encode(array('error' => 'Invalid request'));
exit;