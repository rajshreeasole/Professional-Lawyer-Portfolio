<?php
include 'config.php';

// Fetch user details
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $sql = "SELECT * FROM regional WHERE id = " . intval($user_id);
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        echo "<script>alert('User not found!'); window.location.href='index.php';</script>";
        exit;
    }
}

// Update user details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $referral_code = $_POST['referral_code'];
    $referral_by = $_POST['referral_by']; // Updated column name

    $update_sql = "UPDATE regional SET 
                   name='$name', email='$email', mobile='$mobile', 
                   referral_code='$referral_code', referral_by='$referral_by'
                   WHERE id=$user_id";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>
                alert('User updated successfully!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error updating user: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-semibold text-gray-700">Edit User</h2>
        
        <form action="edit-user.php" method="POST" class="bg-white p-6 rounded shadow-md">
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

            <label class="block mt-2">Name:</label>
            <input type="text" name="name" value="<?= $user['name'] ?>" class="border p-2 w-full">

            <label class="block mt-2">Email:</label>
            <input type="email" name="email" value="<?= $user['email'] ?>" class="border p-2 w-full">

            <label class="block mt-2">Mobile:</label>
            <input type="text" name="mobile" value="<?= $user['mobile'] ?>" class="border p-2 w-full">

            <label class="block mt-2">Referral Code:</label>
            <input type="text" name="referral_code" value="<?= $user['referral_code'] ?>" class="border p-2 w-full">

            <label class="block mt-2">Referral By:</label>
            <input type="text" name="referral_by" value="<?= $user['referral_by'] ?>" class="border p-2 w-full">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-4 rounded hover:bg-blue-700">
                Update User
            </button>
            <a href="index.php" class="bg-gray-600 text-white px-4 py-2 mt-4 rounded hover:bg-gray-700 ml-2">
                Cancel
            </a>
        </form>
    </div>
</body>
</html>
