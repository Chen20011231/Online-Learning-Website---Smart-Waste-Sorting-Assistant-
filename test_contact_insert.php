<?php

// Load the bootstrap file
require 'public/index.php';

// Get a database instance
$db = \Config\Database::connect();

// Data to insert
$data = [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '1234567890',
    'subject' => 'Test Subject',
    'message' => 'This is a test message from the direct insert script.',
    'status' => 'unread',
    'created_at' => date('Y-m-d H:i:s')
];

echo "Attempting to insert contact data...\n";

try {
    // Insert data
    $result = $db->table('contacts')->insert($data);
    $affectedRows = $db->affectedRows();
    
    if ($result && $affectedRows > 0) {
        echo "Success! Inserted record with ID: " . $db->insertID() . "\n";
    } else {
        echo "Failed to insert data. Affected rows: {$affectedRows}\n";
        print_r($db->error());
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
}

// Check if the table exists
echo "\nChecking contacts table structure...\n";
try {
    $tables = $db->listTables();
    if (in_array('contacts', $tables)) {
        echo "Contacts table exists.\n";
        
        // Get table structure
        $fields = $db->getFieldData('contacts');
        echo "Fields in contacts table:\n";
        foreach ($fields as $field) {
            echo "- {$field->name} ({$field->type}" . (isset($field->max_length) ? ", {$field->max_length}" : "") . ")\n";
        }
    } else {
        echo "Contacts table does not exist!\n";
    }
} catch (Exception $e) {
    echo "Error checking table: " . $e->getMessage() . "\n";
} 