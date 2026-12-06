<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-API-Key");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Include required files
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/validation.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Method not allowed', null, 405);
}

// Check API key
$headers = getallheaders();
$apiKey = $headers['X-API-Key'] ?? null;

if (!$apiKey || !validateAPIKey($apiKey)) {
    logAPIRequest('receive', $_POST, 401);
    sendResponse(false, 'Invalid API key', null, 401);
}

// Get JSON data
$jsonData = file_get_contents("php://input");
$data = json_decode($jsonData, true);

// Check if data is valid JSON
if (!$data) {
    logAPIRequest('receive', ['error' => 'Invalid JSON'], 400);
    sendResponse(false, 'Invalid JSON data received', null, 400);
}

// Sanitize data
$sanitizedData = sanitizeInput($data);

// Validate data
$validationErrors = validatePhoneData($sanitizedData);
if (!empty($validationErrors)) {
    logAPIRequest('receive', $sanitizedData, 400);
    sendResponse(false, 'Validation failed', ['errors' => $validationErrors], 400);
}

try {
    // Get user ID
    $userId = getUserIdFromAPIKey($apiKey);
    
    // Prepare SQL
    $sql = "INSERT INTO phone_data (
        user_id, fullname, phone, email, location, 
        latitude, longitude, device_info, app_version
    ) VALUES (
        :user_id, :fullname, :phone, :email, :location,
        :latitude, :longitude, :device_info, :app_version
    )";
    
    $stmt = $pdo->prepare($sql);
    
    // Execute with data
    $result = $stmt->execute([
        ':user_id' => $userId,
        ':fullname' => $sanitizedData['fullname'],
        ':phone' => $sanitizedData['phone'],
        ':email' => $sanitizedData['email'] ?? null,
        ':location' => $sanitizedData['location'] ?? null,
        ':latitude' => $sanitizedData['latitude'] ?? null,
        ':longitude' => $sanitizedData['longitude'] ?? null,
        ':device_info' => $sanitizedData['device_info'] ?? null,
        ':app_version' => $sanitizedData['app_version'] ?? null
    ]);
    
    $insertId = $pdo->lastInsertId();
    
    // Log success
    logAPIRequest('receive', $sanitizedData, 200);
    
    // Send success response
    sendResponse(true, 'Data saved successfully', [
        'id' => $insertId,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    logAPIRequest('receive', $sanitizedData, 500);
    sendResponse(false, 'Database error occurred', null, 500);
}
?>