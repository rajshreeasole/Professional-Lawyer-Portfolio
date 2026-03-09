<?php
include 'config.php';

// Fetch all users with filtering
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$query = "SELECT * FROM users";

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
    <title>Users List</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .btn {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 12px;
            transition: all 0.3s ease-in-out;
            font-weight: bold;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .btn-view {
            background: #b9f6ca;
            color: #008000;
        }
        .btn-members {
            background: #ccff90;
            color: #006600;
        }
        .btn-edit {
            background: #b2ebf2;
            color: #0277bd;
        }
        .btn-disable {
            background: #ffcc80;
            color: #ff6f00;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <div class="bg-blue-600 text-white p-4 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold">Users</h2>
            <p>A list of all the users.</p>
        </div>

        <div class="flex justify-between mt-4">
            <input type="text" id="searchInput" class="border p-2 w-1/3 rounded-lg" placeholder="Search...">
            <div>
                <a href="add-user.php">
                    <button class="btn bg-blue-600 text-white hover:bg-blue-700">
                        Add Product Company
                    </button>
                </a>
                <select onchange="applyFilter(this.value)" class="btn bg-blue-700 text-white">
                    <option value="index.php?filter=active" <?= $filter === 'active' ? 'selected' : '' ?>>Enabled</option>
                    <option value="index.php?filter=deleted" <?= $filter === 'deleted' ? 'selected' : '' ?>>Disabled</option>
                    <option value="index.php" <?= !$filter ? 'selected' : '' ?>>All</option>
                </select>
            </div>
        </div>

        <table class="table-auto w-full mt-4 bg-white shadow-md rounded-lg">
            <thead>
                <tr class="bg-gray-200 text-center">
                    <th class="px-4 py-2">SR NO.</th>
                    <th class="px-4 py-2">NAME</th>
                    <th class="px-4 py-2">EMAIL</th>
                    <th class="px-4 py-2">MOBILE NO.</th>
                    <th class="px-4 py-2">REFERRAL CODE</th>
                    <th class="px-4 py-2">REFERRAL BY</th>
                    <th class="px-4 py-2">ACTIONS</th>
                </tr>
            </thead>
            <tbody id="usersTable">
                <?php 
                $count = 1;
                while ($row = $result->fetch_assoc()) { ?>
                    <tr id="user-row-<?= $row['id'] ?>" class="text-center">
                        <td><?= $count++ ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['mobile'] ?></td>
                        <td><?= $row['referral_code'] ?></td>
                        <td><?= $row['referral_by'] ? $row['referral_by'] : 'N/A' ?></td>
                        <td class="flex justify-center gap-2">
                            <button onclick="viewUser(<?= $row['id'] ?>)" class="btn btn-view">
                                View
                            </button>
                            <button class="btn btn-members">
                                Members
                            </button>
                            <a href="edit-user.php?id=<?= $row['id'] ?>" class="btn btn-edit">
                                Edit
                            </a>

                            <button onclick="toggleStatus(<?= $row['id'] ?>)" 
                                    class="btn btn-disable">
                                <?= $row['activity'] ? 'Disable' : 'Enable' ?>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        function viewUser(id) {
            $.get('view-user.php', { id: id }, function(data) {
                const user = JSON.parse(data);
                if (user.error) {
                    Swal.fire('Error', user.error, 'error');
                } else {
                    Swal.fire({
                        title: "User Details",
                        html: `<strong>Name:</strong> ${user.name} <br>
                               <strong>Email:</strong> ${user.email} <br>
                               <strong>Mobile:</strong> ${user.mobile} <br>
                               <strong>Referral Code:</strong> ${user.referral_code} <br>
                               <strong>Referral By:</strong> ${user.referral_by} <br>`,
                        icon: "info"
                    });
                }
            });
        }

        function confirmDelete(id) {
            Swal.fire({
                title: "Delete User",
                text: "Are you sure you want to delete this user?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.get('delete-user.php', { id: id }, function(response) {
                        let data = JSON.parse(response);
                        if (data.success) {
                            Swal.fire("Deleted!", "User has been removed.", "success").then(() => {
                                $("#user-row-" + id).remove();
                            });
                        } else {
                            Swal.fire("Error", data.error, "error");
                        }
                    });
                }
            });
        }

        function toggleStatus(id) {
            $.get('toggle-status.php', { id: id }, function(response) {
                Swal.fire("Updated!", "User status has been changed.", "success").then(() => location.reload());
            });
        }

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
