<?php
// submit_message.php

## 1. DATABASE CONFIGURATION - REPLACE THESE VALUES
$servername = "localhost"; // Local server name (e.g., XAMPP, WAMP)
$username = "root";        // Your MySQL username (often 'root' locally)
$password = "";            // Your MySQL password (often empty '' locally)
$dbname = "testing";       // The database name you created in phpMyAdmin

// The table name we created for the form submissions
$tablename = "contact_messages"; 


## 2. CHECK FOR POST REQUEST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Create connection using the mysqli object-oriented style
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        // Exit script if connection fails
        die("Connection failed: " . $conn->connect_error);
    }

    ## 3. RETRIEVE AND SANITIZE FORM DATA
    // Use real_escape_string for basic security against SQL Injection
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    ## 4. CONSTRUCT AND EXECUTE SQL INSERT QUERY
    $sql = "INSERT INTO $tablename (`name`, `email`, `subject`, `message`) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Data inserted successfully
        echo "<script>alert('Message sent successfully! We will be in touch shortly.'); window.location.href = 'contact.html';</script>";
    } else {
        // Display database error
        echo "Error: Could not insert record: " . $conn->error;
    }

    $conn->close();
} else {
    // Redirect users who try to access this file directly
    header("Location: contact.html");
    exit();
}
?>