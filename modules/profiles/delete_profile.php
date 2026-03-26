<?php
session_start();
include "../../config/database.php";

header('Content-Type: application/json');

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get profile name for message
    $name_query = $conn->prepare("SELECT first_name, last_name FROM persons WHERE id = ?");
    $name_query->bind_param("i", $id);
    $name_query->execute();
    $name_result = $name_query->get_result();
    $profile = $name_result->fetch_assoc();
    
    if($profile) {
        $delete_query = $conn->prepare("DELETE FROM persons WHERE id = ?");
        $delete_query->bind_param("i", $id);
        
        if($delete_query->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Profile of ' . $profile['first_name'] . ' ' . $profile['last_name'] . ' has been successfully deleted.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting profile: ' . $conn->error
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Profile not found'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid profile ID'
    ]);
}
?>