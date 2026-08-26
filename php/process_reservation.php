<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $service = isset($_POST['service']) ? trim($_POST['service']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $details = isset($_POST['details']) ? trim($_POST['details']) : '';
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Full Name is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    if (empty($service)) {
        $errors[] = "Please select a service.";
    }
    
    if (empty($date)) {
        $errors[] = "Reservation date is required.";
    }
    
    $sanitized_data = [
        'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
        'service' => htmlspecialchars($service, ENT_QUOTES, 'UTF-8'),
        'date' => htmlspecialchars($date, ENT_QUOTES, 'UTF-8'),
        'details' => htmlspecialchars($details, ENT_QUOTES, 'UTF-8')
    ];
    
    if (empty($errors)) {
        $conn = getConnection();
        
        if ($conn) {
            $sql = "INSERT INTO reservations (full_name, email, service, reservation_date, additional_details, status) 
                    VALUES (?, ?, ?, ?, ?, 'pending')";
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param("sssss", $name, $email, $service, $date, $details);
                
                if ($stmt->execute()) {
                    $_SESSION['reservation_data'] = $sanitized_data;
                    $_SESSION['reservation_id'] = $stmt->insert_id;
                    $stmt->close();
                    $conn->close();
                    header('Location: ../pages/Contact.php?reservation=success');
                    exit();
                } else {
                    $errors[] = "Database error: Unable to save your reservation.";
                    $stmt->close();
                }
            } else {
                $errors[] = "Database error: Unable to prepare query.";
            }
            $conn->close();
        } else {
            $errors[] = "Database connection error. Please try again later.";
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['reservation_errors'] = $errors;
        $_SESSION['reservation_data'] = $sanitized_data;
        header('Location: ../pages/Contact.php?reservation=error');
        exit();
    }
} else {
    header('Location: ../pages/Contact.php');
    exit();
}
?>