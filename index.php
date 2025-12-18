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
    <title>Dashboard</title>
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
            <li class="nav-item active">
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
            <li class="nav-item">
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
                        Tugas Akhir Data Warehouse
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

                    <h1 class="h3 mb-4 text-gray-900">Ringkasan Kinerja (Summary)</h1>

                    <div class="row">

                        <!-- 1. Total Sales -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Sales
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT SUM(TotalDue) AS total FROM factsales"
                                            );
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Total Orders -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Orders
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT COUNT(DISTINCT OrderID) AS total FROM factsales"
                                            );
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-shopping-cart fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Top Store -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Top Store (Highest Sales)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT dc.StoreName, SUM(fs.TotalDue) AS total
                                             FROM factsales fs
                                             JOIN dimstorecustomer dc ON fs.CustomerID = dc.CustomerID
                                             GROUP BY dc.StoreName
                                             ORDER BY total DESC LIMIT 1"
                                            );
                                            $r = mysqli_fetch_assoc($q);
                                            echo $r["StoreName"] . " (" . number_format($r["total"]) . ")";
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-store fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Top Product -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Produk Paling Banyak Dipesan
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT p.ProductName, SUM(fs.OrderQty) AS qty
                                             FROM factsales fs
                                             JOIN dimproduct p ON fs.ProductID = p.ProductID
                                             GROUP BY p.ProductName
                                             ORDER BY qty DESC LIMIT 1"
                                            );
                                            $r = mysqli_fetch_assoc($q);
                                            echo $r["ProductName"] . " (" . number_format($r["qty"]) . ")";
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-box fa-2x text-danger"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Best Month (Highest Orders) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Bulan Dengan Order Tertinggi
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT t.MonthName, COUNT(*) AS orders
                                             FROM factsales fs
                                             JOIN dimtime t ON fs.TimeKey = t.TimeKey
                                             GROUP BY t.MonthName
                                             ORDER BY orders DESC LIMIT 1"
                                            );
                                            $r = mysqli_fetch_assoc($q);
                                            echo $r["MonthName"] . " (" . $r["orders"] . " orders)";
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-calendar-alt fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Top Territory -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-secondary shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                            Territory Dengan Sales Tertinggi
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT dt.TerritoryName, SUM(fs.TotalDue) AS total
                                             FROM factsales fs
                                             JOIN dimterritory dt ON fs.TerritoryID = dt.TerritoryID
                                             GROUP BY dt.TerritoryName
                                             ORDER BY total DESC LIMIT 1"
                                            );
                                            $r = mysqli_fetch_assoc($q);
                                            echo $r["TerritoryName"] . " (" . number_format($r["total"]) . ")";
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-globe-asia fa-2x text-secondary"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Fastest Shipping Method -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-dark shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                            Metode Pengiriman Tercepat
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query(
                                                $mysqli,
                                                "SELECT sm.ShipMethodName, AVG(fs.DeliveryDays) AS avg_days
                                             FROM factsales fs
                                             JOIN dimshipmethod sm ON fs.ShipMethodID = sm.ShipMethodID
                                             GROUP BY sm.ShipMethodName
                                             ORDER BY avg_days ASC LIMIT 1"
                                            );
                                            $r = mysqli_fetch_assoc($q);
                                            echo $r["ShipMethodName"] . " (" . round($r["avg_days"], 2) . " hari)";
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-shipping-fast fa-2x text-dark"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card shadow h-100 py-2" style="border-left: 0.25rem solid #fd7e14;">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-uppercase mb-1"
                                            style="color: #fd7e14;">
                                            Rata-Rata Biaya Pengiriman
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT AVG(Freight) AS avg_freight FROM factsales");
                                            $r = mysqli_fetch_assoc($q);
                                            echo " " . number_format($r['avg_freight'], 2);
                                            ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-shipping-fast fa-2x" style="color: #fd7e14;"></i>
                                </div>
                            </div>
                        </div>


                    </div>
                    <!-- END SUMMARY -->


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