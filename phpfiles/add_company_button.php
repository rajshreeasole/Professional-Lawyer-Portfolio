
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="FPFYY7IbdWbZwjkl5nqtmsnm6vf2veGxGUSgVymT">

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
                                        <input type="hidden" name="_token" value="FPFYY7IbdWbZwjkl5nqtmsnm6vf2veGxGUSgVymT" autocomplete="off">                                    <button class="dropdown-item" href="">Logout</button>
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
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
        /* Base styles */
        

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f7f7f7;
            margin-top: 350px;
        }

        .form-wrapper {
            width: 70%;
            max-width: 800px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            box-sizing: border-box;
        }

        .form {
            display: flex;
            flex-direction: column;

        }

        .form-content {
            width: 100%;
        }

        .title {
            margin-bottom: 16px;
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
        }

        .form-label {
            display: flex;
            flex-direction: column;
            margin-bottom: 16px;
        }

        .label-text {
            font-size: 0.875rem;
            color: #333;
        }

        .required {
            color: red;
        }

        .form-input {
            margin-top: 8px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.875rem;
            width: 100%;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: green;
            outline: none;
            box-shadow: 0 0 0 2px rgba(108, 99, 255, 0.2);
        }

        .error-message {
            color: red;
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .submit-button {
            margin-top: 16px;
            padding: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #fff;
            background-color:#6861ce;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-button:hover {
            background-color: #5751a1;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>

    <div class="container">

        <div class="form-wrapper" style="max-height: 80vh; overflow-y: auto;">
                        <form method="POST" action="https://udyogkaksh.com/add-product-company-" enctype="multipart/form-data" class="form">
                <input type="hidden" name="registered_as" value="product_company">
                <input type="hidden" name="parent_id" value="1">
                <input type="hidden" name="_token" value="FPFYY7IbdWbZwjkl5nqtmsnm6vf2veGxGUSgVymT" autocomplete="off">                <div class="form-content">
                    <h1 class="title">Add Product Company</h1>
                    <label class="form-label">
                        <span class="label-text">Company Name<span class="required">*</span></span>
                        <input id="company_name" name="company_name" class="form-input" value="" />
                                            </label>
                    
                    <label class="form-label">
                        <span class="label-text">Company Logo<span class="required">*</span></span>
                        <input id="company_logo" type="file" name="company_logo" class="form-input" value="" />
                                            </label>
                    
                    <label class="form-label">
                        <span class="label-text">Email Address<span class="required">*</span></span>
                        <input name="email" id="email" class="form-input" value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Contact Person Name<span class="required">*</span></span>
                        <input name="contact_person" id="contact_person" type="text" class="form-input"
                            value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Company Description<span class="required">*</span></span>
                        <textarea name="company_description" id="company_description" class="form-input"></textarea>
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Mobile No.<span class="required">*</span></span>
                        <input name="mobile_no" id="mobile" type="number" class="form-input"
                            value="" />
                                            </label>

                    <div class="form-group">
                        <label for="state">State <span class="required">*</span></label>
                        <select id="state" name="state" class="form-input">
                            <option value="">Select State</option>
                                                            <option value="Maharashtra" >
                                    Maharashtra</option>
                                                            <option value="Madhya Pradesh" >
                                    Madhya Pradesh</option>
                                                            <option value="Gujarat" >
                                    Gujarat</option>
                                                    </select>
                    </div>

                    <div class="form-group">
                        <label for="district">District <span class="required">*</span></label>
                        <select id="district" name="district" class="form-input">
                            <option value="">Select District</option>
                            <!-- Existing district logic -->
                        </select>
                    </div>

                    <div class="form-group" id="taluka-group">
                        <label for="taluka">Taluka <span class="required">*</span></label>
                        <select id="taluka" name="taluka" class="form-input">
                            <option value="">Select Taluka</option>
                            <!-- Existing taluka logic -->
                        </select>
                    </div>

                    <div class="form-group" id="pincode-group">
                        <label for="pincode">Pincode <span class="required">*</span></label>
                        <input type="text" name="pincode" id="pincode" class="form-input"
                            value="" />
                    </div>

                    <div class="form-group" id="referred_by-group">
                        <label for="referred_by">Referred By</label>
                        <input id="referred_by" name="referred_by" class="form-input" value="1" />
                    </div>

                    <label class="form-label">
                        <span class="label-text">Address<span class="required">*</span></span>
                        <input name="address" id="address" class="form-input" value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Bank Account Name<span class="required">*</span></span>
                        <input name="account_name" id="account_name" class="form-input"
                            value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Bank Account Number<span class="required">*</span></span>
                        <input name="account_number" id="account_number" class="form-input"
                            value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Bank Name<span class="required">*</span></span>
                        <input name="bank" id="bank" class="form-input" value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Bank Branch Name<span class="required">*</span></span>
                        <input name="branch" id="branch" class="form-input" value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Bank IFSC Code<span class="required">*</span></span>
                        <input name="ifsc" id="ifsc" class="form-input" value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">PAN Card Number<span class="required">*</span></span>
                        <input name="pan" id="pan" class="form-input" value="" />
                                            </label>
                    <label class="form-label">
                        <span class="label-text">Company GST Number<span class=""></span></span>
                        <input name="gst_number" id="gst_number" class="form-input" value="" />
                                            </label>
                    <!--<label class="form-label">-->
                    <!--    <span class="label-text">Password<span class="required">*</span></span>-->
                    <!--    <input id="password" name="password" class="form-input" placeholder="***************"-->
                    <!--        type="password" />-->
                    <!--    -->
                    <!--</label>-->
                    <!--<label class="form-label">-->
                    <!--    <span class="label-text">Confirm password<span class="required">*</span></span>-->
                    <!--    <input id="password_confirmation" name="password_confirmation" class="form-input"-->
                    <!--        placeholder="***************" type="password" />-->
                    <!--    -->
                    <!--</label>-->
                    <button type="submit" class="submit-button">Save</button>
                </div>
            </form>

        </div>
    </div>



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            function fetchPincode() {
                var state = $('#state').val();
                var district = $('#district').val();
                var taluka = $('#taluka').val();

                $.ajax({
                    url: '/get-pincode',
                    type: 'GET',
                    data: {
                        state: state,
                        district: district,
                        taluka: taluka
                    },
                    dataType: 'json',
                    success: function(data) {
                        $('#pincode').val(data || '');
                    }
                });
            }

            function fetchReferralCode() {
                var state = $('#state').val();
                var district = $('#district').val();
                var taluka = $('#taluka').val();

                $.ajax({
                    url: '/get-referral-code-',
                    type: 'GET',
                    data: {
                        state: state,
                        district: district,
                        taluka: taluka
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data) {
                            $('#referred_by').val(data.referral_code);
                            $('input[name="parent_id"]').val(data.user_id);
                        } else {
                            $('#referred_by').val('');
                            $('input[name="parent_id"]').val('');
                            $('#referred_by-group').append(
                                '<span class="error-message">Referral not available now</span>');
                        }
                    }
                });
            }


            // Fetch districts based on selected state
            $('#state').change(function() {
                var state = $(this).val();
                if (state) {
                    $.ajax({
                        url: '/get-districts/' + state,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#district').empty();
                            $('#district').append('<option value="">Select District</option>');
                            $.each(data, function(key, value) {
                                $('#district').append('<option value="' + value + '">' +
                                    value + '</option>');
                            });
                            $('#taluka').empty().append(
                                '<option value="">Select Taluka</option>');
                            $('#pincode').val('');
                            // fetchReferralCode();
                        }
                    });
                }
            });

            // Fetch talukas based on selected district
            $('#district').change(function() {
                var district = $(this).val();
                if (district) {
                    $.ajax({
                        url: '/get-talukas/' + district,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#taluka').empty();
                            $('#taluka').append('<option value="">Select Taluka</option>');
                            $.each(data, function(key, value) {
                                $('#taluka').append('<option value="' + value + '">' +
                                    value + '</option>');
                            });
                            fetchPincode();
                            fetchReferralCode();
                        }
                    });
                }
            });

            // Fetch pincode based on selected taluka
            $('#taluka').change(function() {
                fetchPincode();
                fetchReferralCode();
            });
        });
    </script>
            
            <!--   Core JS Files   -->
<script src="https://udyogkaksh.com/./assets/js/core/popper.min.js"></script>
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
</script>
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
<script src="https://udyogkaksh.com/./assets/js/material-dashboard.min.js?v=3.0.0"></script>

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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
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
