<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input from the form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $referral_code = $_POST['referral_code'];
    $referral_by = $_POST['referral_by'];

    // Insert user into the database
    $sql = "INSERT INTO regional (name, email, mobile, referral_code, referral_by, activity) 
            VALUES ('$name', '$email', '$mobile', '$referral_code', '$referral_by', 1)";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('User added successfully!');
                window.location.href = 'index.php';  // Redirect to index.php after adding user
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-semibold text-gray-700">Add New Regional Associate</h2>
        
        <form action="add-user.php" method="POST" class="bg-white p-6 rounded shadow-md">
            <label class="block mt-2">Name:</label>
            <input type="text" name="name" required class="border p-2 w-full">

            <label class="block mt-2">Email:</label>
            <input type="email" name="email" required class="border p-2 w-full">

            <label class="block mt-2">Mobile:</label>
            <input type="text" name="mobile" required class="border p-2 w-full">

            <label class="block mt-2">Referral Code:</label>
            <input type="text" name="referral_code" required class="border p-2 w-full">

            <label class="block mt-2">Referred By:</label>
            <input type="text" name="referral_by" class="border p-2 w-full">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-4 rounded hover:bg-blue-700">
                Add User
            </button>
            <a href="index.php" class="bg-gray-600 text-white px-4 py-2 mt-4 rounded hover:bg-gray-700 ml-2">
                Cancel
            </a>
        </form>
    </div>
</body>
</html>
