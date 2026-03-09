<?php
include 'config.php';

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']); // Convert ID to an integer for security

    // Run the delete query
    $sql = "DELETE FROM regional WHERE id = $user_id";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["error" => "Error deleting user: " . $conn->error]);
    }
} else {
    echo json_encode(["error" => "User ID is required."]);
}

$conn->close();
?>





