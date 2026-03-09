<?php
// Database connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$database = "udyogkaksh";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add Email Address
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['for_email'])) {
    $email = filter_var($_POST['for_email'], FILTER_SANITIZE_EMAIL);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO emails (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            echo "Email added successfully.";
        } else {
            echo "Error adding email: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "Invalid email format.";
    }
}

// Delete Email Address
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['_method']) && $_POST['_method'] == "DELETE") {
    $email_id = intval($_POST['email_id']);
    $stmt = $conn->prepare("DELETE FROM emails WHERE id = ?");
    $stmt->bind_param("i", $email_id);
    if ($stmt->execute()) {
        echo "Email deleted successfully.";
    } else {
        echo "Error deleting email: " . $conn->error;
    }
    $stmt->close();
}

// Fetch Emails
$result = $conn->query("SELECT id, email FROM emails");
$emails = [];
while ($row = $result->fetch_assoc()) {
    $emails[] = $row;
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Management</title>
</head>
<body>
    <h4>Add Email Address</h4>
    <form method="POST">
        <input type="email" name="for_email" required>
        <button type="submit">Save Email</button>
    </form>
    
    <h4>Email List</h4>
    <table border="1">
        <tr>
            <th>Email Address</th>
            <th>Action</th>
        </tr>
        <?php foreach ($emails as $email) { ?>
            <tr>
                <td><?php echo htmlspecialchars($email['email']); ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="email_id" value="<?php echo $email['id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
