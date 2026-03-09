<?php
// Fetch emails from the database
$conn = new mysqli("localhost:3307", "root", "", "udyogkaksh");
$result = $conn->query("SELECT * FROM emails");  // ✅ Updated table name

// Handle success & error messages
$success = isset($_GET["success"]) ? $_GET["success"] : "";
$error = isset($_GET["error"]) ? $_GET["error"] : "";
$deleted = isset($_GET["deleted"]) ? $_GET["deleted"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Emails</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-container { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
        .table-container { max-width: 600px; margin: auto; padding: 20px; }
        .btn-submit, .btn-delete { padding: 10px; border: none; cursor: pointer; }
        .btn-submit { background: #007bff; color: white; width: 100%; }
        .btn-delete { background: #ff4444; color: white; }
        .alert { padding: 10px; margin-bottom: 10px; border-radius: 5px; text-align: center; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<!-- Success & Error Messages -->
<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error); ?></div><?php endif; ?>
<?php if ($deleted): ?><div class="alert alert-success"><?= htmlspecialchars($deleted); ?></div><?php endif; ?>

<!-- Add Email Form -->
<div class="form-container">
    <h4>Add Email Address</h4>
    <form action="r1.php" method="POST">
        <label for="for_email">Email Address</label>
        <input type="email" name="for_email" id="for_email" required>
        <button type="submit" class="btn-submit">Save Email</button>
    </form>
</div>

<!-- Display Email List -->
<div class="table-container">
    <h4>Email List</h4>
    <table border="1" width="100%">
        <tr>
            <th>Email Address</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row["email"]); ?></td>
            <td>
                <form action="r1.php" method="POST">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="email_id" value="<?= $row["id"]; ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
