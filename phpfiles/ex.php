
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

                                    <a class="dropdown-item" href="udyogkaksh3.html">My Profile</a>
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
        .second {
            margin-left: 20px;
            margin-right: 20px;
            margin-bottom: 30px;
        }
    </style>




<style>
    .form-container { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;
    position: absolute;
top:200px;
left:35%;
 }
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


            
            <!--   Core JS Files   -->
<!-- <script src="https://udyogkaksh.com/./assets/js/core/popper.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/core/bootstrap.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="https://udyogkaksh.com/./assets/js/plugins/chartjs.min.js"></script> -->
<!-- <script>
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
<script src="https://udyogkaksh.com/./assets/js/material-dashboard.min.js?v=3.0.0"></script>

        </div>
        

                        <!-- <script>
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
        </script> -->



<!-- 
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


        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous">
        </script>
        <script src="https://udyogkaksh.com/assets/js/charts-bar.js"></script>
        <script src="https://udyogkaksh.com/assets/js/charts-lines.js"></script>
        <script src="https://udyogkaksh.com/assets/js/charts-pie.js"></script>
        <script src="https://udyogkaksh.com/assets/js/focus-trap.js"></script>
        <script src="https://udyogkaksh.com/assets/js/init-alpine.js"></script> 

        
        <!--   Core JS Files   -->
        <!-- <script src="https://udyogkaksh.com/assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="https://udyogkaksh.com/assets/js/core/popper.min.js"></script>
        <script src="https://udyogkaksh.com/assets/js/core/bootstrap.min.js"></script> -->

        <!-- jQuery Scrollbar -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script> -->

        <!-- Chart JS -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/chart.js/chart.min.js"></script> -->

        <!-- jQuery Sparkline -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script> -->

        <!-- Chart Circle -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/chart-circle/circles.min.js"></script> -->

        <!-- Datatables -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/datatables/datatables.min.js"></script> -->

        <!-- Bootstrap Notify -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script> -->

        <!-- jQuery Vector Maps -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
        <script src="https://udyogkaksh.com/assets/js/plugin/jsvectormap/world.js"></script> -->

        <!-- Sweet Alert -->
        <!-- <script src="https://udyogkaksh.com/assets/js/plugin/sweetalert/sweetalert.min.js"></script> -->

        <!-- Kaiadmin JS -->
        <!-- <script src="https://udyogkaksh.com/assets/js/kaiadmin.min.js"></script> -->

        <!-- Kaiadmin DEMO methods, don't include it in your project! -->
        <!-- <script src="https://udyogkaksh.com/assets/js/setting-demo.js"></script>
        <script src="https://udyogkaksh.com/assets/js/demo.js"></script> --> -->

        <!-- Github buttons -->
        <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>
