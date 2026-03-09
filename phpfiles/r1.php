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

$message = ""; // Message variable to show inside the box

// Add Email Address
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['for_email'])) {
    $email = filter_var($_POST['for_email'], FILTER_SANITIZE_EMAIL);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO emails (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            $message = "✅ Email added successfully!";
        } else {
            $message = "❌ Error adding email: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "⚠️ Invalid email format!";
    }
}

// Delete Email Address
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['_method']) && $_POST['_method'] == "DELETE") {
    $email_id = intval($_POST['email_id']);
    $stmt = $conn->prepare("DELETE FROM emails WHERE id = ?");
    $stmt->bind_param("i", $email_id);
    if ($stmt->execute()) {
        $message = "✅ Email deleted successfully!";
    } else {
        $message = "❌ Error deleting email: " . $conn->error;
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Emails - UdyogKaksh</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Centered Box with Increased Height */
        .center-box {
            background: #fff;
            padding: 30px;
            border: 3px solid #1572e8;
            border-radius: 10px;
            width: 500px;
            height: 290px; /* Increased height */
            margin: 200px auto 0; /* Adjusted top margin to 200px */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        /* Message Box */
        .message-box {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 8px;
            font-size: 16px;
            display: none;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Input Field */
        .center-box input {
            width: 100%;
            padding: 12px;
            border: 2px solid #1572e8;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
        }

        /* Button */
        .center-box button {
            width: 100%;
            background-color: #1572e8;
            color: white;
            border: none;
            padding: 12px;
            font-size: 18px;
            margin-top: 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        .center-box button:hover {
            background-color: #0d5abc;
        }

        /* Table Container */
        .table-container {
            margin-top: 30px;
            max-width: 700px;
            margin: auto;
        }

        /* Delete Button */
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background-color: #a71d2a;
        }
    </style>
</head>
<body class="container mt-5">

    <!-- Manage Email Box (Centered) -->
    <div class="center-box">
        <h4 class="mb-3">Manage Email ID</h4>

        <!-- Success/Error Message Inside the Border -->
        <div id="messageBox" class="message-box 
            <?php echo !empty($message) ? (strpos($message, '✅') !== false ? 'success' : 'error') : ''; ?>"
            style="<?php echo !empty($message) ? 'display: block;' : ''; ?>">
            <?php echo $message; ?>
        </div>

        <!-- Email Submission Form -->
        <form method="POST">
            <input type="email" name="for_email" placeholder="Enter Email Address" required>
            <button type="submit">Save Email</button>
        </form>
    </div>

    <!-- Email List Table -->
    <div class="table-container">
        <h4 class="text-center mb-3">Email List</h4>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Email Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emails as $email) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($email['email']); ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="email_id" value="<?php echo $email['id']; ?>">
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Auto Hide Message Script -->
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $("#messageBox").fadeOut();
            }, 3000);
        });
    </script>

</body>
</html>
