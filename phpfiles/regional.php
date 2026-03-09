<?php


$servername = "localhost:3307";
$username = "root";  // Change if needed
$password = "";      // Change if needed
$dbname = "udyogkaksh";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


include 'config.php';

// Get users from the database with filtering
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$query = "SELECT * FROM emails";

if ($filter === 'active') {
    $query .= " WHERE activity = 1";
} elseif ($filter === 'deleted') {
    $query .= " WHERE activity = 0";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regional Associates</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-semibold text-gray-700">Regional Associates</h2>
        <div class="flex justify-between mt-4">
            <h4>A list of all regional associates.</h4>
            <div>
                <a href="add-user.php">
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Add Regional Associate
                    </button>
                </a>
                <select onchange="applyFilter(this.value)" class="bg-blue-700 text-white px-4 py-2 rounded">
                    <option value="index.php?filter=active" <?= $filter === 'active' ? 'selected' : '' ?>>Enabled</option>
                    <option value="index.php?filter=deleted" <?= $filter === 'deleted' ? 'selected' : '' ?>>Disabled</option>
                    <option value="index.php" <?= !$filter ? 'selected' : '' ?>>All</option>
                </select>
            </div>
        </div>

        <div class="mt-6">
            <input type="text" id="searchInput" class="border p-2 w-1/3" placeholder="Search...">
        </div>

        <table class="table-auto w-full mt-4">
            <thead>
                <tr class="bg-gray-200 text-center">
                    <th class="px-4 py-2">Sr No.</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Mobile</th>
                    <th class="px-4 py-2">Referral Code</th>
                    <th class="px-4 py-2">Referred By</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="usersTable">
                <?php 
                $count = 1;
                while ($row = $result->fetch_assoc()) { ?>
                    <tr class="text-center">
                        <td><?= $count++ ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['mobile'] ?></td>
                        <td><?= $row['referral_code'] ?></td>
                        <td><?= $row['referred_by'] ? $row['referred_by'] : 'N/A' ?></td>
                        <td>
                            <button onclick="viewUser(<?= $row['id'] ?>)" class="bg-blue-500 text-white px-2 py-1 rounded">View</button>
                            <button onclick="editUser(<?= $row['id'] ?>)" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</button>

                            <form method="POST" action="toggle.php" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                <button type="submit" class="bg-<?= $row['activity'] ? 'red' : 'green' ?>-500 text-white px-2 py-1 rounded">
                                    <?= $row['activity'] ? 'Disable' : 'Enable' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        function applyFilter(value) {
            window.location.href = value;
        }

        document.getElementById('searchInput').addEventListener('keyup', function() {
            var searchQuery = this.value.toLowerCase();
            var rows = document.querySelectorAll('#usersTable tr');

            rows.forEach(function(row) {
                var match = false;
                row.querySelectorAll('td').forEach(function(cell) {
                    if (cell.textContent.toLowerCase().includes(searchQuery)) {
                        match = true;
                    }
                });
                row.style.display = match ? '' : 'none';
            });
        });
    </script>
</body>
</html>
