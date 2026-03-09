<?php
include 'config.php';

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']); // Ensure it's an integer

    // Fetch current status
    $result = $conn->query("SELECT activity FROM regional WHERE id = $user_id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $newStatus = ($row['activity'] == 1) ? 0 : 1; // Toggle status

        // Update the activity status
        $updateQuery = "UPDATE users SET activity = $newStatus WHERE id = $user_id";
        if ($conn->query($updateQuery) === TRUE) {
            echo json_encode(["success" => true, "new_status" => $newStatus]);
        } else {
            echo json_encode(["error" => "Failed to update status."]);
        }
    } else {
        echo json_encode(["error" => "User not found."]);
    }
} else {
    echo json_encode(["error" => "User ID is required."]);
}

$conn->close();
?>
