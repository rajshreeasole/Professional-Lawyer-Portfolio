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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="nqWj017M3r3wYHcQbVsEWonYBPkrfwybLGjP8zQD">

    <title>Udyogkaksh</title>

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
    <title>Manage Emails - UdyogKaksh</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    /* Centered Card */
    .center-box {
        position: absolute;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 50px;
        max-width: 500px;
        margin: 120px auto 0;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        text-align: center;
        position: relative;
    }

    /* Blue Header */
    .header {
        background-color: #1572e8;
        color: white;
        padding: 15px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        font-size: 20px;
        font-weight: bold;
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
    .form-control {
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        border: 2px solid #ccc;
        outline: none;
    }

    /* Save Button */
    .btn-submit {
        width: 100%;
        background-color: #6c5ce7;
        color: white;
        border: none;
        padding: 12px;
        font-size: 18px;
        margin-top: 10px;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background-color: #4834d4;
    }

    /* Table Container */
    .table-container {
        margin-top: 190px;
        max-width: 1300px;
        margin: auto;
        margin-left:4%;
    }

    /* Blue Table Header */
    .table-header {
        background-color: #1572e8;
        color: white;
        font-size: 20px;
        font-weight: bold;
        padding: 15px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        text-align: center;
    }

    /* Table Styling */
    .styled-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .styled-table th, .styled-table td {
        padding: 15px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    .styled-table tr:nth-child(even) {
        background-color: #f3f3f3;
    }

    /* Delete Button */
    .btn-delete {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-delete:hover {
        background-color: #a71d2a;
    }
</style>
</head>
<body class="container mt-5">

<!-- Manage Email Box -->
<div class="center-box">
    <!-- Header -->
    <div class="header">Add Email Address</div>

    <!-- Success/Error Message Inside the Box -->
    <div id="messageBox" class="message-box 
        <?php echo !empty($message) ? (strpos($message, '✅') !== false ? 'success' : 'error') : ''; ?>"
        style="<?php echo !empty($message) ? 'display: block;' : ''; ?>">
        <?php echo $message; ?>
    </div>

    <!-- Email Submission Form -->
    <form method="POST">
        <label class="fw-bold mt-2">Add Email Address</label>
        <input type="email" name="for_email" class="form-control" placeholder="Enter a valid Email Address" required>
        <button type="submit" class="btn-submit">Save Email</button>
    </form>
</div>

<!-- Email List Table -->
<div class="table-container mt-5">
    <div class="table-header">Email List</div>
    <table class="styled-table">
        <thead>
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

                
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        
        <div class="form-container">
            <div class="form-card">
                <div class="form-header">
                    <h4>Add Email Address</h4>
                </div>
                <div class="form-body">
                            
                    <form action="https://udyogkaksh.com/for_email" method="POST" class="custom-form">
    <input type="hidden" name="_token" value="nqWj017M3r3wYHcQbVsEWonYBPkrfwybLGjP8zQD" autocomplete="off">    <div class="form-group">
        <label for="for_email">Add Email Address</label>
        <input type="email" name="for_email" id="for_email" class="form-control "
               value="" required>
                    <div class="form-hint">Enter a valid Email Address</div>
            </div>
    <div class="form-action">
        <button type="submit" class="btn-submit">Save Email</button>
    </div>
</form>

                </div>
            </div>
        </div>
        <div class="px-5">
            
<div class="table-card">
        <div class="table-header">
            <h4>Email List</h4>
        </div>
        <div class="table-body">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Email Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                                            <tr>
                            <td>yashpal.punekar@gmail.com</td>
                            <td>
                                <form action="https://udyogkaksh.com/for_email/1" method="POST" class="delete-form">
                                    <input type="hidden" name="_token" value="nqWj017M3r3wYHcQbVsEWonYBPkrfwybLGjP8zQD" autocomplete="off">                                    <input type="hidden" name="_method" value="DELETE">                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                                            <tr>
                            <td>himajdeshmukh@gmail.com</td>
                            <td>
                                <form action="https://udyogkaksh.com/for_email/3" method="POST" class="delete-form">
                                    <input type="hidden" name="_token" value="nqWj017M3r3wYHcQbVsEWonYBPkrfwybLGjP8zQD" autocomplete="off">                                    <input type="hidden" name="_method" value="DELETE">                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                                    </tbody>
            </table>
        </div>
    </div>
        </div>
        <style>
    /* Table Card Style */
    .table-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
        /*margin-left: 140px;*/
        overflow: hidden;
        width: auto;
    }

    /* Table Header */
    .table-header {
        background-color: #1572e8;
        padding: 15px;
        color: #fff;
        text-align: center;
    }

    /* Table Body */
    .table-body {
        padding: 20px;
    }

    /* Styled Table */
    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 16px;
        text-align: left;
    }

    .styled-table thead tr {
        background-color: #1572e8;
        color: #ffffff;
    }

    .styled-table th, .styled-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
    }

    .styled-table tr:nth-child(even) {
        background-color: #f3f3f3;
    }

    .styled-table tr:hover {
        background-color: #e9f5ff;
    }

    /* Delete Button */
    .btn-delete {
        padding: 8px 12px;
        background-color: #dc3545;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-delete:hover {
        background-color: #a71d2a;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .table-card, .form-card {
            max-width: 90%;
        }

        .styled-table th, .styled-table td {
            font-size: 14px;
        }
    }

    @media (max-width: 576px) {
        .table-card, .form-card {
            max-width: 100%;
        }

        .styled-table th, .styled-table td {
            font-size: 13px;
        }
    }
</style>
        <style> -->
            <!-- /* Form Container */ -->
            <!-- .form-container {
                display: flex;
                justify-content: center;
                align-items: center;
                /* min-height: 100vh; */
                background-color: #f8f9fa;
                padding: 125px;
            } -->
        
            <!-- /* Card Style */
            .form-card {
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                max-width: 400px;
                width: 100%;
            } -->
<!--         
            /* Header Style */
            .form-header {
                background-color: #1572e8;
                padding: 15px;
                color: #fff;
                text-align: center;
            }
        
            /* Form Body */
            .form-body {
                padding: 20px;
            }
        
            /* Form Group */
            .form-group {
                margin-bottom: 20px;
            }
        
            /* Label */
            .form-group label {
                display: block;
                font-weight: bold;
                margin-bottom: 8px;
            } -->
<!--         
            /* Input Field */
            .form-control {
                width: 100%;
                padding: 10px;
                font-size: 16px;
                border-radius: 5px;
                border: 1px solid #ccc;
                transition: border-color 0.3s ease;
            }
        
            .form-control:focus {
                border-color: #1b5aad;
                outline: none;
            }
        
            /* Error State */
            .error {
                border-color: #dc3545;
            }
         -->
            <!-- /* Error Message */
            .error-message {
                color: #dc3545;
                font-size: 14px;
                margin-top: 5px;
            }
        
            /* Form Hint */
            .form-hint {
                font-size: 14px;
                color: #6c757d;
                margin-top: 5px;
            }
        
            /* Button */
            .btn-submit {
                width: 100%;
                padding: 12px;
                background-color:#6861ce;
                color: #fff;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }
        
            .btn-submit:hover {
                background-color: #3b3592;
            }
        
            /* Success Alert */
            .alert-success {
                background-color: #d4edda;
                color: #155724;
                padding: 10px;
                border-radius: 5px;
                margin-bottom: 15px;
            }

             /* Responsive Design */
             @media (max-width: 768px) {
                .form-container {
                    padding: 40px;
                    margin-top: 90px;
                    /* margin-bottom: 120px; */
                }

                .form-card {
                    max-width: 90%;
                }

                .form-header h4 {
                    font-size: 20px;
                }

                .form-control {
                    font-size: 14px;
                    padding: 8px;
                }

                .btn-submit {
                    padding: 10px;
                    font-size: 14px;
                }
            }

            @media (max-width: 576px) {
                .form-container {
                    padding: 20px;
                    margin-top: 90px;
                    /* margin-bottom: 120px; */
                }

                .form-header h4 {
                    font-size: 18px;
                }

                .form-control {
                    font-size: 13px;
                    padding: 7px;
                }

                .btn-submit {
                    padding: 8px;
                    font-size: 13px;
                }
            }
        </style> -->
            
            <!--   Core JS Files   -->
<!-- <script src="https://udyogkaksh.com/./assets/js/core/popper.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/core/bootstrap.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/plugins/chartjs.min.js"></script>
<script>
    var ctx = document.getElementById("chart-bars").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: ["M", "T", "W", "T", "F", "S", "S"],
            datasets: [{
                label: "Sales",
                tension: 0.4,
                borderWidth: 0,
                borderRadius: 4,
                borderSkipped: false,
                backgroundColor: "rgba(255, 255, 255, .8)",
                data: [50, 20, 10, 22, 50, 10, 40],
                maxBarThickness: 6
            }, ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        suggestedMin: 0,
                        suggestedMax: 500,
                        beginAtZero: true,
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Roboto",
                            style: 'normal',
                            lineHeight: 2
                        },
                        color: "#fff"
                    },
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Roboto",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
        },
    });


    var ctx2 = document.getElementById("chart-line").getContext("2d");

    new Chart(ctx2, {
        type: "line",
        data: {
            labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                label: "Mobile apps",
                tension: 0,
                borderWidth: 0,
                pointRadius: 5,
                pointBackgroundColor: "rgba(255, 255, 255, .8)",
                pointBorderColor: "transparent",
                borderColor: "rgba(255, 255, 255, .8)",
                borderColor: "rgba(255, 255, 255, .8)",
                borderWidth: 4,
                backgroundColor: "transparent",
                fill: true,
                data: [50, 40, 300, 320, 500, 350, 200, 230, 500],
                maxBarThickness: 6

            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Roboto",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Roboto",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
        },
    });

    var ctx3 = document.getElementById("chart-line-tasks").getContext("2d");

    new Chart(ctx3, {
        type: "line",
        data: {
            labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                label: "Mobile apps",
                tension: 0,
                borderWidth: 0,
                pointRadius: 5,
                pointBackgroundColor: "rgba(255, 255, 255, .8)",
                pointBorderColor: "transparent",
                borderColor: "rgba(255, 255, 255, .8)",
                borderWidth: 4,
                backgroundColor: "transparent",
                fill: true,
                data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
                maxBarThickness: 6

            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        display: true,
                        padding: 10,
                        color: '#f8f9fa',
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Roboto",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Roboto",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
        },
    });
</script>
<script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
            damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
</script> -->
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
<!-- <script src="https://udyogkaksh.com/./assets/js/material-dashboard.min.js?v=3.0.0"></script>

        </div>
        

                        <script>
            var config = {
                cUrl: "https://api.countrystatecity.in/v1/countries",
                ckey: "NHhvOEcyWk50N2Vna3VFTE00bFp3MjFKR0ZEOUhkZlg4RTk1MlJlaA==",
            };

            var countrySelect = document.querySelector(".country"),
                stateSelect = document.querySelector(".state"),
                citySelect = document.querySelector(".city");

            function loadCountries() {
                let apiEndPoint = config.cUrl;

                fetch(apiEndPoint, {
                        headers: {
                            "X-CSCAPI-KEY": config.ckey
                        }
                    })
                    .then((Response) => Response.json())
                    .then((data) => {
                        data.forEach((country) => {
                            const option = document.createElement("option");
                            option.value = country.iso2;
                            option.textContent = country.name;
                            countrySelect.appendChild(option);
                        });
                    })
                    .catch((error) => console.error("Error loading countries:", error));

                stateSelect.disabled = true;
                citySelect.disabled = true;
                stateSelect.style.pointerEvents = "none";
                citySelect.style.pointerEvents = "none";
            }

            function loadStates() {
                stateSelect.disabled = false;
                citySelect.disabled = true;
                stateSelect.style.pointerEvents = "auto";
                citySelect.style.pointerEvents = "none";
                const selectedCountryCode = countrySelect.value;

                stateSelect.innerHTML = '<option value="">Select State</option>';
                fetch(`${config.cUrl}/${selectedCountryCode}/states`, {
                        headers: {
                            "X-CSCAPI-KEY": config.ckey
                        },
                    })
                    .then((response) => response.json())
                    .then((data) => {
                        data.forEach((state) => {
                            const option = document.createElement("option");
                            option.value = state.iso2;
                            option.textContent = state.name;
                            stateSelect.appendChild(option);
                        });
                        document.getElementById('country_name').value = countrySelect.options[countrySelect.selectedIndex]
                            .text;
                    })
                    .catch((error) => console.error("Error loading State:", error));
            }

            function loadCities() {
                citySelect.disabled = false;
                citySelect.style.pointerEvents = "auto";

                const selectedCountryCode = countrySelect.value;
                const selectedStateCode = stateSelect.value;

                citySelect.innerHTML = '<option value="">Select City</option>';

                fetch(
                        `${config.cUrl}/${selectedCountryCode}/states/${selectedStateCode}/cities`, {
                            headers: {
                                "X-CSCAPI-KEY": config.ckey
                            }
                        }
                    )
                    .then((response) => response.json())
                    .then((data) => {
                        data.forEach((city) => {
                            const option = document.createElement("option");
                            option.value = city.iso2;
                            option.textContent = city.name;
                            citySelect.appendChild(option);
                        });
                        document.getElementById('state_name').value = stateSelect.options[stateSelect.selectedIndex].text;
                    })
                    .catch((error) => console.error("Error loading Cities :", error));
            }

            citySelect.addEventListener('change', () => {
                document.getElementById('city_name').value = citySelect.options[citySelect.selectedIndex].text;
            });

            window.onload = loadCountries;
        </script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> -->
        <!-- Include JSZip for PDF export -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
        <!-- Include pdfmake for PDF export -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.js"></script>
        <!-- Include vfs_fonts for PDF export -->
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous">
        </script>
        <script src="https://udyogkaksh.com/assets/js/charts-bar.js"></script>
        <script src="https://udyogkaksh.com/assets/js/charts-lines.js"></script>
        <script src="https://udyogkaksh.com/assets/js/charts-pie.js"></script>
        <script src="https://udyogkaksh.com/assets/js/focus-trap.js"></script>
        <script src="https://udyogkaksh.com/assets/js/init-alpine.js"></script>

        
        <!--   Core JS Files   -->
        <script src="https://udyogkaksh.com/assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="https://udyogkaksh.com/assets/js/core/popper.min.js"></script>
        <script src="https://udyogkaksh.com/assets/js/core/bootstrap.min.js"></script>

        <!-- jQuery Scrollbar -->
        <script src="https://udyogkaksh.com/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

        <!-- Chart JS -->
        <script src="https://udyogkaksh.com/assets/js/plugin/chart.js/chart.min.js"></script>

        <!-- jQuery Sparkline -->
        <script src="https://udyogkaksh.com/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

        <!-- Chart Circle -->
        <script src="https://udyogkaksh.com/assets/js/plugin/chart-circle/circles.min.js"></script>

        <!-- Datatables -->
        <script src="https://udyogkaksh.com/assets/js/plugin/datatables/datatables.min.js"></script>

        <!-- Bootstrap Notify -->
        <script src="https://udyogkaksh.com/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

        <!-- jQuery Vector Maps -->
        <script src="https://udyogkaksh.com/assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
        <script src="https://udyogkaksh.com/assets/js/plugin/jsvectormap/world.js"></script>

        <!-- Sweet Alert -->
        <script src="https://udyogkaksh.com/assets/js/plugin/sweetalert/sweetalert.min.js"></script>

        <!-- Kaiadmin JS -->
        <script src="https://udyogkaksh.com/assets/js/kaiadmin.min.js"></script>

        <!-- Kaiadmin DEMO methods, don't include it in your project! -->
        <script src="https://udyogkaksh.com/assets/js/setting-demo.js"></script>
        <script src="https://udyogkaksh.com/assets/js/demo.js"></script>

        <!-- Github buttons -->
        <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>

