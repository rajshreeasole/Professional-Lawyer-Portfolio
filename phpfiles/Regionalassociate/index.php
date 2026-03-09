<?php
include 'config.php';

// Fetch all users with filtering
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$query = "SELECT * FROM regional";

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
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-rbs5CN5yYY86w0oL1aMIdWeQYgWS7aV5jQpa4E2Aq1U50t6gx2JLdA2YLdZz3EGC" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js"></script>

    <script type="module" src="http://[::1]:5173/@vite/client" data-navigate-track="reload"></script><link rel="stylesheet" href="http://[::1]:5173/resources/css/app.css" data-navigate-track="reload" /><script type="module" src="http://[::1]:5173/resources/js/app.js" data-navigate-track="reload"></script>    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">


    <link rel="apple-touch-icon" sizes="76x76" href="https://udyogkaksh.com/assets/img/apple-icon.png">
    

    <link rel="icon" href="https://udyogkaksh.com/assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="https://udyogkaksh.com/assets/js/plugin/webfont/webfont.min.js"></script>
    

    <!-- CSS Files -->
    <link rel="stylesheet" href="https://udyogkaksh.com/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://udyogkaksh.com/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="https://udyogkaksh.com/assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="https://udyogkaksh.com/assets/css/demo.css" />

    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        #dataTable_length {
            padding-left: 20px !important;
        }
    </style>
    
</head>

<body>
    
    <div class="wrapper">
        <div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="https://udyogkaksh.com/dashboard" class="logo">
                <img src="https://udyogkaksh.com/assets/img/logo.png" alt="navbar brand" class="navbar-brand" height="70" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <!-- Dashboard - Visible to All -->
                <li class="nav-item active">
                    <a href="https://udyogkaksh.com/dashboard" class="collapsed" aria-expanded="false">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Superadmin Menu -->
                                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/tds_charges">
                            <i class="fas fa-layer-group"></i>
                            <p class="sub-item">Add TDS Charges</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/for_email">
                            <i class="fas fa-layer-group"></i>
                            <p class="sub-item">Add Email ID</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/product-company">
                            <i class="fas fa-layer-group"></i>
                            <p class="sub-item">Add Product Company</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/manage-admin">
                            <i class="fas fa-layer-group"></i>
                            <p class="sub-item">Manage Admin</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/regional-heads">
                            <i class="fas fa-th-list"></i>
                            <p class="sub-item">Regional Associate</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/district-heads">
                            <i class="fas fa-th-list"></i>
                            <p class="sub-item">District Associate</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/taluka-heads">
                            <i class="fas fa-pen-square"></i>
                            <p>Taluka Associate</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/users">
                            <i class="fas fa-table"></i>
                            <p>Village Associate</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/products">
                            <i class="far fa-chart-bar"></i>
                            <p>Products</p>
                        </a>
                    </li>
                    <!--<li class="nav-item">-->
                    <!--    <a href="https://udyogkaksh.com/companies/list">-->
                    <!--        <i class="far fa-chart-bar"></i>-->
                    <!--        <p>Products by company</p>-->
                    <!--    </a>-->
                    <!--</li>-->
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/settlements">
                            <i class="fas fa-desktop"></i>
                            <p>Settlements</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/show-order">
                            <i class="fas fa-file"></i>
                            <p>Order History</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/treeview">
                            <i class="fas fa-map-marker-alt"></i>
                            <p>Treeview</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="https://udyogkaksh.com/wallets">
                            <i class="fas fa-bars"></i>
                            <p>User Wallets</p>
                        </a>
                    </li>
                
                <!-- Admin Menu -->
                
                <!-- Regional Head Menu -->
                
                <!-- District Head Menu -->
                                
                
                <!-- Taluka Head Menu -->
                
                <!-- Retailer Menu -->
                            </ul>
        </div>
    </div>
</div>
        
        <div class="main-panel">
            <div class="main-header">
        <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
                <a href="index.html" class="logo">
                    <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                    <li class="nav-item topbar-user dropdown hidden-caret">
                        <a class="dropdown-toggle " data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <span class="profile-username">Superadmin
                            </span>
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-user animated fadeIn">
                            <div class="dropdown-user-scroll scrollbar-outer">
                                <li>
                                    <a class="dropdown-item" href="https://udyogkaksh.com/profile">My Profile</a>
                                    <form method="POST" action="https://udyogkaksh.com/logout" class="w-full">
                                        <input type="hidden" name="_token" value="nqWj017M3r3wYHcQbVsEWonYBPkrfwybLGjP8zQD" autocomplete="off">                                    <button class="dropdown-item" href="">Logout</button>
                                    </form>
                                </li>
                            </div>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End Navbar -->
    </div>
    <style>
        /* Layout Styles */
        .main-container {
            display: flex;
            height: 100vh;
        }

        .right-content {
            top: 140px;
            position: absolute;
            width: 100%;
            left: 0%;
            padding: 20px;
            background: #fff;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
            margin-right: 30px;
        }

        /* Button Styles */
        .btn {
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 12px;
            transition: all 0.3s ease-in-out;
            font-weight: bold;
            
            
        }
        .btn:hover { transform: scale(1.05); }
        .btn-view { background: #b9f6ca; color: #008000; }
        .btn-members { background: #ccff90; color: #006600; }
        .btn-edit { background: #b2ebf2; color: #0277bd; }
        .btn-disable { background: #ffcc80; color: #ff6f00; }

        /* Table Styling */
        .even-row { background-color: #f9f9f9; }
        .odd-row { background-color: #ffffff; }
        th { background-color: #f1f1f1; font-size: 14px; }
        table {
            position:absolute;
            max-width: 1250px;
        }

        /* Floating Button Container */
        .floating-buttons {
            position: absolute;
            top: 200px;
           left:75%;
            z-index: 1000;
            display: flex;
            gap: 10px;
  
          
        }

    </style>
</head>
<body class="bg-gray-100">

<!-- Floating Buttons (Now Separate from Box) -->
<div class="floating-buttons">
    <a href="add-user.php">
       <!-- Button Module -->
<button class="btn bg-white text-black border border-gray-400 hover:bg-gray-200">
    Add Regional Associate
</button>

    </a>
    <select onchange="applyFilter(this.value)" class="btn bg-white-200 text-blue">
        <option value="active" <?= $filter === 'active' ? 'selected' : '' ?>>Enabled</option>
        <option value="deleted" <?= $filter === 'deleted' ? 'selected' : '' ?>>Disabled</option>
        <option value="" <?= !$filter ? 'selected' : '' ?>>All</option>
    </select>
</div>

<!-- Main Content -->
<div class="main-container">
    <div class="right-content">
        <div class="bg-blue-600 text-white p-4 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold">Regional Associate</h2>
            <p>A list of all the Regional Associate.</p>
        </div>

        <div class="flex justify-between mt-4">
            <input type="text" id="searchInput" class="border p-2 w-1/3 rounded-lg" placeholder="Search...">
        </div>

        <table class="table-auto w-full mt-4 bg-white shadow-md rounded-lg">
            <thead>
                <tr class="text-center">
                    <th class="px-4 py-2 w-12">SR NO.</th>
                    <th class="px-4 py-2 w-40">NAME</th>
                    <th class="px-4 py-2 w-60">EMAIL</th>
                    <th class="px-4 py-2 w-32">MOBILE NO.</th>
                    <th class="px-4 py-2 w-40">REFERRAL CODE</th>
                    <th class="px-4 py-2 w-40">REFERRAL BY</th>
                    <th class="px-4 py-2 w-60">ACTIONS</th>
                </tr>
            </thead>
            <tbody id="usersTable">
                <?php 
                $count = 1;
                while ($row = $result->fetch_assoc()) { 
                    $rowClass = ($count % 2 == 0) ? "even-row" : "odd-row"; 
                ?>
                    <tr id="user-row-<?= $row['id'] ?>" class="text-center <?= $rowClass ?>">
                        <td class="px-4 py-2"><?= $count++ ?></td>
                        <td class="px-4 py-2"><?= $row['name'] ?></td>
                        <td class="px-4 py-2"><?= $row['email'] ?></td>
                        <td class="px-4 py-2"><?= $row['mobile'] ?></td>
                        <td class="px-4 py-2"><?= $row['referral_code'] ?></td>
                        <td class="px-4 py-2"><?= $row['referral_by'] ? $row['referral_by'] : 'N/A' ?></td>
                        <td class="px-4 py-2 flex justify-center gap-2">
                            <button onclick="viewUser(<?= $row['id'] ?>)" class="btn btn-view">View</button>
                            <button class="btn btn-members">Members</button>
                            <a href="edit-user.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                            <button id="toggle-btn-<?= $row['id'] ?>" onclick="toggleStatus(<?= $row['id'] ?>)" 
                                    class="btn btn-disable">
                                <?= $row['activity'] ? 'Disable' : 'Enable' ?>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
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

    function toggleStatus(id) {
        $.get('toggle-status.php', { id: id }, function(response) {
            Swal.fire("Updated!", "User status has been changed.", "success").then(() => location.reload());
        });
    }

    function applyFilter(filter) {
        const url = new URL(window.location.href);
        url.searchParams.set('filter', filter);
        window.location.href = url.toString();
    }

    document.getElementById('searchInput').addEventListener('keyup', function() {
        var searchQuery = this.value.toLowerCase();
        document.querySelectorAll('#usersTable tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(searchQuery) ? '' : 'none';
        });
    });
</script>

</body>
</html>
