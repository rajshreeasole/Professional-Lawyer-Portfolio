<?php
// Database connection
$host = "localhost:3307";  // Change this if needed
$user = "root";       // Your database username
$password = "";       // Your database password
$database = "udyogkaksh"; // Your database name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tds_charge = $_POST["tds_charge"];

    $query = "INSERT INTO tds_charges (tds_percentage) VALUES (?)";  // ✅ No 'id' column
    $stmt = $conn->prepare($query);
    $stmt->bind_param("d", $tds_charge);  // ✅ Only insert 'tds_percentage'
    if ($stmt->execute()) {
        $message = "<p style='color: green;'>TDS Charge added successfully!</p>";
    } else {
        $message = "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add TDS Charge</title>
    <style>
        .form-container { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
        .form-header { text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-control { width: 100%; padding: 8px; }
        .btn-submit { background: #007bff; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; }
        .btn-submit:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h4>Add TDS Charge</h4>
        </div>
        <div class="form-body">
            <?= $message; ?> <!-- Display success or error message -->
            <form action="" method="POST">
                <div class="form-group">
                    <label for="tds_charge">TDS Charge Percentage</label>
                    <input type="number" name="tds_charge" id="tds_charge" class="form-control"
                           value="0" step="0.01" min="0" max="100" required>
                    <div class="form-hint">Enter the TDS charge as a percentage (e.g., 15.25).</div>
                </div>

                <div class="form-action">
                    <button type="submit" class="btn-submit">Save TDS Charge</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
