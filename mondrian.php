<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>

<?php
$mysqli = mysqli_connect("localhost", "root", "", "fpdwo");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Mondrian OLAP</title>
    <link rel="icon" href="img/laptop.png">

    <!-- SB Admin 2 -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Highcharts (OLAP tetap) -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- BRAND -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-shop-window" style="font-size: 2rem;"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Kelompok 7</div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- DASHBOARD -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="bi bi-speedometer2" style="font-size: 1.5rem;"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Chart Menu</div>

            <!-- SALES OVERVIEW -->
            <li class="nav-item">
                <a class="nav-link" href="sales.php">
                    <i class="bi bi-graph-up-arrow" style="font-size: 1.5rem;"></i>
                    <span>Sales Overview</span>
                </a>
            </li>

            <!-- PRODUCT PERFORMANCE -->
            <li class="nav-item">
                <a class="nav-link" href="product.php">
                    <i class="bi bi-box-seam" style="font-size: 1.5rem;"></i>
                    <span>Product Performance</span>
                </a>
            </li>

            <!-- SHIPPING PERFORMANCE -->
            <li class="nav-item">
                <a class="nav-link" href="shipment.php">
                    <i class="bi bi-truck" style="font-size: 1.5rem;"></i>
                    <span>Shipping Performance</span>
                </a>
            </li>

            <!-- MONDRIAN -->
            <li class="nav-item active">
                <a class="nav-link" href="mondrian.php">
                    <i class="bi bi-bar-chart" style="font-size: 1.5rem;"></i>
                    <span>Mondrian OLAP</span>
                </a>
            </li>

            <hr class="sidebar-divider">

        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <div class="input-group ml-3" style="font-size:15pt;color:black;font-weight:500">
                        Mondrian OLAP
                    </div>

                    <ul class="navbar-nav ml-auto">

                        <!-- User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?= isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>
                                </span>

                                <img class="img-profile rounded-circle"
                                    src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                    style="width:32px;">
                            </a>

                            <!-- Dropdown Menu -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="userDropdown">

                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                </a>

                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">


                    <!-- END SUMMARY -->

                    <!-- =================== MONDRIAN OLAP =================== -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-dark">Mondrian OLAP</h6>
                        </div>

                        <div class="card-body">
                            <iframe src="http://localhost:8080/mondrian/index.html"
                                style="width:100%; height:500px; border:none;">
                            </iframe>
                        </div>
                    </div>


                </div> <!-- container-fluid -->

            </div> <!-- content -->

            <footer class="sticky-footer bg-white">
                <div class="text-center">
                    <span>Copyright &copy; Kelompok 7</span>
                </div>
            </footer>

        </div> <!-- content-wrapper -->
    </div> <!-- wrapper -->

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>