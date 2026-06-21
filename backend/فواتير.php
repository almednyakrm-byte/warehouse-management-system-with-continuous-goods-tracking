<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get all invoices
    $stmt = $pdo->prepare('SELECT * FROM فواتير');
    $stmt->execute();
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return invoices
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($invoices);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    if (!isset($inputData['invoice_number']) || !isset($inputData['invoice_date']) || !isset($inputData['customer_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $invoiceNumber = htmlspecialchars($inputData['invoice_number']);
    $invoiceDate = htmlspecialchars($inputData['invoice_date']);
    $customerId = htmlspecialchars($inputData['customer_id']);

    // Insert new invoice
    $stmt = $pdo->prepare('INSERT INTO فواتير (invoice_number, invoice_date, customer_id) VALUES (:invoice_number, :invoice_date, :customer_id)');
    $stmt->bindParam(':invoice_number', $invoiceNumber);
    $stmt->bindParam(':invoice_date', $invoiceDate);
    $stmt->bindParam(':customer_id', $customerId);
    $stmt->execute();

    // Return new invoice
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Invoice created successfully']);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['invoice_id']) || !isset($inputData['invoice_number']) || !isset($inputData['invoice_date']) || !isset($inputData['customer_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $invoiceId = htmlspecialchars($inputData['invoice_id']);
    $invoiceNumber = htmlspecialchars($inputData['invoice_number']);
    $invoiceDate = htmlspecialchars($inputData['invoice_date']);
    $customerId = htmlspecialchars($inputData['customer_id']);

    // Update existing invoice
    $stmt = $pdo->prepare('UPDATE فواتير SET invoice_number = :invoice_number, invoice_date = :invoice_date, customer_id = :customer_id WHERE id = :invoice_id');
    $stmt->bindParam(':invoice_id', $invoiceId);
    $stmt->bindParam(':invoice_number', $invoiceNumber);
    $stmt->bindParam(':invoice_date', $invoiceDate);
    $stmt->bindParam(':customer_id', $customerId);
    $stmt->execute();

    // Return updated invoice
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Invoice updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['invoice_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $invoiceId = htmlspecialchars($inputData['invoice_id']);

    // Delete invoice
    $stmt = $pdo->prepare('DELETE FROM فواتير WHERE id = :invoice_id');
    $stmt->bindParam(':invoice_id', $invoiceId);
    $stmt->execute();

    // Return deleted invoice
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Invoice deleted successfully']);
    exit;
}