<?php

/**
 * Validate incoming data
 */
function validatePhoneData($data) {
    $errors = [];
    
    // Required fields
    $required = ['fullname', 'phone'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[] = "$field is required";
        }
    }
    
    // Validate phone
    if (!empty($data['phone']) && !validatePhone($data['phone'])) {
        $errors[] = "Invalid phone number format. Use 07xxxxxxxx or 2547xxxxxxxx";
    }
    
    // Validate email if provided
    if (!empty($data['email']) && !validateEmail($data['email'])) {
        $errors[] = "Invalid email format";
    }
    
    // Validate latitude if provided
    if (!empty($data['latitude'])) {
        $lat = floatval($data['latitude']);
        if ($lat < -90 || $lat > 90) {
            $errors[] = "Invalid latitude value";
        }
    }
    
    // Validate longitude if provided
    if (!empty($data['longitude'])) {
        $lng = floatval($data['longitude']);
        if ($lng < -180 || $lng > 180) {
            $errors[] = "Invalid longitude value";
        }
    }
    
    return $errors;
}
?>