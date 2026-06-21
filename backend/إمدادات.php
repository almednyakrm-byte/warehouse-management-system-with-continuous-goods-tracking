<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Read inputs from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to select all rows from إمدادات table
    $stmt = $pdo->prepare('SELECT * FROM إمدادات');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return HTTP response with application/json Content-Type header
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rows);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['إسم_الإمداد']) || !isset($input['كمية_الإمداد'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $name = filter_var($input['إسم_الإمداد'], FILTER_SANITIZE_STRING);
    $quantity = filter_var($input['كمية_الإمداد'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to insert new row into إمدادات table
    $stmt = $pdo->prepare('INSERT INTO إمدادات (إسم_الإمداد, كمية_الإمداد) VALUES (:name, :quantity)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->execute();

    // Return HTTP response with application/json Content-Type header
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'إمداد added successfully']);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['id']) || !isset($input['إسم_الإمداد']) || !isset($input['كمية_الإمداد'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['إسم_الإمداد'], FILTER_SANITIZE_STRING);
    $quantity = filter_var($input['كمية_الإمداد'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to update existing row in إمدادات table
    $stmt = $pdo->prepare('UPDATE إمدادات SET إسم_الإمداد = :name, كمية_الإمداد = :quantity WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->execute();

    // Return HTTP response with application/json Content-Type header
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'إمداد updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to delete existing row from إمدادات table
    $stmt = $pdo->prepare('DELETE FROM إمدادات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return HTTP response with application/json Content-Type header
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'إمداد deleted successfully']);
    exit;
}