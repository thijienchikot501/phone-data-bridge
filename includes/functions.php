<?php

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate phone number (Kenyan format)
 */
function validatePhone($phone) {
    // Remove any non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Check if it's a valid Kenyan phone number
    if (preg_match('/^(254|0)[17][0-9]{8}$/', $phone)) {
        return true;
    }
    return false;
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate API response
 */
function sendResponse($success, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

/**
 * Log API requests
 */
function logAPIRequest($endpoint, $requestData, $responseStatus) {
    global $pdo;
    
    try {
        $sql = "INSERT INTO api_logs (endpoint, request_method, ip_address, user_agent, request_data, response_status) 
                VALUES (:endpoint, :method, :ip, :user_agent, :request_data, :status)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':endpoint' => $endpoint,
            ':method' => $_SERVER['REQUEST_METHOD'],
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            ':request_data' => json_encode($requestData),
            ':status' => $responseStatus
        ]);
    } catch (Exception $e) {
        // Silent fail for logging
        error_log("Logging failed: " . $e->getMessage());
    }
}

/**
 * Validate API key
 */
function validateAPIKey($apiKey) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE api_key = :api_key");
        $stmt->execute([':api_key' => $apiKey]);
        return $stmt->fetch() !== false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get user ID from API key
 */
function getUserIdFromAPIKey($apiKey) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE api_key = :api_key");
        $stmt->execute([':api_key' => $apiKey]);
        $result = $stmt->fetch();
        return $result ? $result['id'] : null;
    } catch (Exception $e) {
        return null;
    }
}
?>