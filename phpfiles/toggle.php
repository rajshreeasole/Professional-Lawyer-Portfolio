<?php
include 'regional.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    
    // Toggle activity status
    $sql = "UPDATE users SET activity = NOT activity WHERE id = $user_id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('User status updated!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error updating user: " . $conn->error;
    }
}

$conn->close();
?>
