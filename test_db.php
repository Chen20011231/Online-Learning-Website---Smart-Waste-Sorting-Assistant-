<?php
// Database configuration
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'elearning';

echo "Connecting to MySQL database...\n";

try {
    // Create connection
    $conn = new mysqli($hostname, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "Connected successfully!\n";
    
    // Data to insert
    $name = 'Test User';
    $email = 'test@example.com';
    $phone = '1234567890';
    $subject = 'Test Subject';
    $message = 'This is a test message from the direct insert script.';
    $status = 'unread';
    $created_at = date('Y-m-d H:i:s');
    
    // Create SQL query
    $sql = "INSERT INTO contacts (name, email, phone, subject, message, status, created_at) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message', '$status', '$created_at')";
    
    echo "Executing query: $sql\n";
    
    // Execute query
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully with ID: " . $conn->insert_id . "\n";
    } else {
        echo "Error: " . $sql . "\n" . $conn->error . "\n";
    }
    
    // Check table structure
    echo "\nChecking contacts table structure:\n";
    $result = $conn->query("DESCRIBE contacts");
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo "- {$row['Field']} ({$row['Type']})\n";
        }
    } else {
        echo "Error getting table structure: " . $conn->error . "\n";
    }
    
    // Close connection
    $conn->close();
    echo "Connection closed.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} 