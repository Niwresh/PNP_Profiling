<?php
session_start();
include "../../config/database.php";

header('Content-Type: application/json');

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = $conn->prepare("SELECT * FROM persons WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    
    if($result && $result->num_rows > 0) {
        $profile = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'profile' => $profile
        ]);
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