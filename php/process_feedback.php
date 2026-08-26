<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = isset($_POST['feedback_name']) ? trim($_POST['feedback_name']) : '';
    $email = isset($_POST['feedback_email']) ? trim($_POST['feedback_email']) : '';
    $message = isset($_POST['feedback_message']) ? trim($_POST['feedback_message']) : '';
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    if (empty($message)) {
        $errors[] = "Feedback message is required.";
    }
    
    $sanitized_data = [
        'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
        'message' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    ];
    
    if (empty($errors)) {
        $conn = getConnection();
        
        if ($conn) {
            $sql = "INSERT INTO feedback (name, email, message, status) VALUES (?, ?, ?, 'unread')";
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param("sss", $name, $email, $message);
                
                if ($stmt->execute()) {
                    $_SESSION['feedback_data'] = $sanitized_data;
                    $_SESSION['feedback_id'] = $stmt->insert_id;
                    $stmt->close();
                    $conn->close();
                    header('Location: ../pages/Contact.php?feedback=success');
                    exit();
                } else {
                    $errors[] = "Database error: Unable to save your feedback.";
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
        $_SESSION['feedback_errors'] = $errors;
        $_SESSION['feedback_data'] = $sanitized_data;
        header('Location: ../pages/Contact.php?feedback=error');
        exit();
    }
} else {
    header('Location: ../pages/Contact.php');
    exit();
}
?>