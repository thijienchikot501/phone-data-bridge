<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-API-Key");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Check API key
$headers = getallheaders();
$apiKey = $headers['X-API-Key'] ?? null;

if (!$apiKey || !validateAPIKey($apiKey)) {
    logAPIRequest('update', $_POST, 401);
    sendResponse(false, 'Invalid API key', null, 401);
}

// Only accept PUT requests
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    sendResponse(false, 'Method not allowed', null, 405);
}

// Get JSON data
$jsonData = file_get_contents("php://input");
$data = json_decode($jsonData, true);

if (!$data || !isset($data['id'])) {
    logAPIRequest('update', ['error' => 'Missing ID'], 400);
    sendResponse(false, 'Missing record ID', null, 400);
}

$id = intval($data['id']);
$userId = getUserIdFromAPIKey($apiKey);

try {
    // First check if record exists and belongs to this user
    $checkSql = "SELECT id FROM phone_data WHERE id = :id";
    $params = [':id' => $id];
    
    if ($userId) {
        $checkSql .= " AND user_id = :user_id";
        $params[':user_id'] = $userId;
    }
    
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute($params);
    
    if (!$checkStmt->fetch()) {
        sendResponse(false, 'Record not found or access denied', null, 404);
    }
    
    // Build update query
    $updateFields = [];
    $updateParams = [':id' => $id];
    
    $allowedFields = ['fullname', 'phone', 'email', 'location', 'latitude', 'longitude', 'status'];
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updateFields[] = "$field = :$field";
            $updateParams[":$field"] = sanitizeInput($data[$field]);
        }
    }
    
    if (empty($updateFields)) {
        sendResponse(false, 'No fields to update', null, 400);
    }
    
    $sql = "UPDATE phone_data SET " . implode(', ', $updateFields) . ", updated_at = NOW() WHERE id = :id";
    
    if ($userId) {
        $sql .= " AND user_id = :user_id";
        $updateParams[':user_id'] = $userId;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($updateParams);
    
    logAPIRequest('update', $data, 200);
    
    sendResponse(true, 'Record updated successfully', ['id' => $id]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    logAPIRequest('update', $data, 500);
    sendResponse(false, 'Database error occurred', null, 500);
}
?>