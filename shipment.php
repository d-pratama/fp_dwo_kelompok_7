<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>

<?php
$mysqli = new mysqli("localhost", "root", "", "fpdwo");
if ($mysqli->connect_errno) {
    die("Failed: " . $mysqli->connect_error);
}

/* AJAX: DETAIL FILTER BY SHIP METHOD */
if (isset($_GET['ship'])) {
    $name = $mysqli->real_escape_string($_GET['ship']);

    $q = $mysqli->query("
        SELECT 
            CONCAT(MIN(t.MonthName), ' ', MIN(t.Year)) AS MonthYear,
            f.OrderID,
            sm.ShipMethodName,
            SUM(f.Freight) AS Freight
        FROM factsales f
        JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
        JOIN dimtime t ON f.TimeKey = t.TimeKey
        WHERE sm.ShipMethodName = '$name'
        GROUP BY f.OrderID, sm.ShipMethodName
        ORDER BY MIN(t.Year), MIN(t.Month)
    ");

    echo "<h5>Daftar Pesanan dengan Metode: $name</h5>";
    echo "<table class='table table-bordered'>
            <thead><tr>
                <th>Bulan</th>
                <th>ID Pesanan</th>
                <th>Metode Pengiriman</th>
                <th>Biaya Pengiriman</th>
            </tr></thead><tbody>";

    while ($r = $q->fetch_assoc()) {
        echo "<tr>
                <td>{$r['MonthYear']}</td>
                <td>{$r['OrderID']}</td>
                <td>{$r['ShipMethodName']}</td>
                <td>{$r['Freight']}</td>
            </tr>";
    }

    echo "</tbody></table>";
    exit();
}

/* AJAX: LINE TREND (FILTER YEAR) */
if (isset($_GET["trendYear"])) {
    $yr = $_GET["trendYear"];

    if ($yr == "") {
        $q = $mysqli->query("
            SELECT CONCAT(t.MonthName,' ',t.Year) AS MonthYear,
                   SUM(f.Freight) AS total_freight
            FROM factsales f
            JOIN dimtime t ON f.TimeKey = t.TimeKey
            GROUP BY t.Year, t.Month, t.MonthName
            ORDER BY t.Year, t.Month
        ");
    } else {
        $q = $mysqli->query("
            SELECT CONCAT(t.MonthName,' ',t.Year) AS MonthYear,
                   SUM(f.Freight) AS total_freight
            FROM factsales f
            JOIN dimtime t ON f.TimeKey = t.TimeKey
            WHERE t.Year = $yr
            GROUP BY t.Month, t.MonthName
            ORDER BY t.Month
        ");
    }

    $labels = [];
    $values = [];

    while ($d = $q->fetch_assoc()) {
        $labels[] = $d["MonthYear"];
        $values[] = (float)$d["total_freight"];
    }

    echo json_encode(["labels" => $labels, "values" => $values]);
    exit();
}

/* AJAX: TREND PER SHIP METHOD */
if (isset($_GET["shipTrend"])) {
    $name = $mysqli->real_escape_string($_GET["shipTrend"]);

    $q = $mysqli->query("
        SELECT CONCAT(t.MonthName,' ',t.Year) AS MonthYear,
               SUM(f.Freight) AS total_freight
        FROM factsales f
        JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
        JOIN dimtime t ON f.TimeKey = t.TimeKey
        WHERE sm.ShipMethodName = '$name'
        GROUP BY t.Year, t.Month
        ORDER BY t.Year, t.Month
    ");

    $labels = [];
    $values = [];

    while ($r = $q->fetch_assoc()) {
        $labels[] = $r["MonthYear"];
        $values[] = (float)$r["total_freight"];
    }

    echo json_encode(["labels" => $labels, "values" => $values]);
    exit();
}

/* AJAX: FILTER TABEL (SHIP + YEAR) */
if (isset($_GET['shipYear'])) {
    $ship = $mysqli->real_escape_string($_GET['shipYear']);
    $year = $mysqli->real_escape_string($_GET['year']);

    $filterYear = ($year == "") ? "" : "AND t.Year = $year";

    $q = $mysqli->query("
        SELECT 
            CONCAT(MIN(t.MonthName), ' ', MIN(t.Year)) AS MonthYear,
            f.OrderID,
            sm.ShipMethodName,
            SUM(f.Freight) AS Freight
        FROM factsales f
        JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
        JOIN dimtime t ON f.TimeKey = t.TimeKey
        WHERE sm.ShipMethodName = '$ship' $filterYear
        GROUP BY f.OrderID, sm.ShipMethodName
        ORDER BY MIN(t.Year), MIN(t.Month)
    ");

    echo "<h5>Daftar Pesanan dengan Metode: $ship</h5>";
    echo "<table class='table table-bordered'>
            <thead><tr>
                <th>Bulan</th>
                <th>ID Pesanan</th>
                <th>Metode Pengiriman</th>
                <th>Biaya Pengiriman</th>
            </tr></thead><tbody>";

    while ($r = $q->fetch_assoc()) {
        echo "<tr>
                <td>{$r['MonthYear']}</td>
                <td>{$r['OrderID']}</td>
                <td>{$r['ShipMethodName']}</td>
                <td>{$r['Freight']}</td>
            </tr>";
    }

    echo "</tbody></table>";
    exit();
}

/* AJAX: DRILLDOWN YEAR → MONTH */
if (isset($_GET['drillYear'])) {
    $year = (int)$_GET['drillYear'];

    $q = $mysqli->query("
        SELECT 
            t.Month AS monthNumber,
            t.MonthName,
            SUM(f.Freight) AS total_freight
        FROM factsales f
        JOIN dimtime t ON f.TimeKey = t.TimeKey
        WHERE t.Year = $year
        GROUP BY t.Month, t.MonthName
        ORDER BY t.Month
    ");

    $labels = [];
    $values = [];
    $months = [];

    while ($r = $q->fetch_assoc()) {
        $labels[] = $r['MonthName'];
        $values[] = (float)$r['total_freight'];
        $months[] = (int)$r['monthNumber'];
    }

    echo json_encode([
        "labels" => $labels,
        "values" => $values,
        "months" => $months
    ]);
    exit();
}

/* AJAX: DRILLDOWN MONTH → DAY */
if (isset($_GET["drillMonth"]) && isset($_GET["drillYear2"])) {
    $month = (int)$_GET["drillMonth"];
    $year = (int)$_GET["drillYear2"];

    $q = $mysqli->query("
        SELECT 
            t.Day,
            SUM(f.Freight) AS total_freight
        FROM factsales f
        JOIN dimtime t ON f.TimeKey = t.TimeKey
        WHERE t.Year = $year AND t.Month = $month
        GROUP BY t.Day
        ORDER BY t.Day
    ");

    $labels = [];
    $values = [];

    while ($r = $q->fetch_assoc()) {
        $labels[] = $r['Day'];
        $values[] = (float)$r['total_freight'];
    }

    echo json_encode(["labels" => $labels, "values" => $values]);
    exit();
}

/* QUERY: BAR, AVG BAR, LINE DEFAULT */
$q1 = $mysqli->query("
    SELECT sm.ShipMethodName, SUM(f.Freight) AS total_freight
    FROM factsales f
    JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
    GROUP BY sm.ShipMethodName
    ORDER BY sm.ShipMethodName
");

$shipLabels = [];
$shipTotals = [];

while ($r = $q1->fetch_assoc()) {
    $shipLabels[] = $r["ShipMethodName"];
    $shipTotals[] = (float)$r["total_freight"];
}

$q2 = $mysqli->query("
    SELECT sm.ShipMethodName, AVG(f.Freight) AS avg_freight
    FROM factsales f
    JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
    GROUP BY sm.ShipMethodName
    ORDER BY sm.ShipMethodName
");

$avgLabels = [];
$avgValues = [];

while ($r = $q2->fetch_assoc()) {
    $avgLabels[] = $r["ShipMethodName"];
    $avgValues[] = (float)$r["avg_freight"];
}

$q3 = $mysqli->query("
    SELECT CONCAT(t.MonthName,' ',t.Year) AS MonthYear,
           SUM(f.Freight) AS total_freight
    FROM factsales f
    JOIN dimtime t ON f.TimeKey = t.TimeKey
    GROUP BY t.Year, t.Month, t.MonthName
    ORDER BY t.Year, t.Month
");

$trendLabels = [];
$trendValues = [];

while ($r = $q3->fetch_assoc()) {
    $trendLabels[] = $r["MonthYear"];
    $trendValues[] = (float)$r["total_freight"];
}

$qYear = $mysqli->query("SELECT DISTINCT Year FROM dimtime ORDER BY Year");
$yearOptions = [];

while ($y = $qYear->fetch_assoc()) {
    $yearOptions[] = $y['Year'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Shipping Performance</title>
    <link rel="icon" href="img/laptop.png">

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-shop-window" style="font-size: 2rem;"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Kelompok 7</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="bi bi-speedometer2" style="font-size: 1.5rem;"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Chart Menu</div>

            <li class="nav-item">
                <a class="nav-link" href="sales.php">
                    <i class="bi bi-graph-up-arrow" style="font-size: 1.5rem;"></i>
                    <span>Sales Overview</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="product.php">
                    <i class="bi bi-box-seam" style="font-size: 1.5rem;"></i>
                    <span>Product Performance</span>
                </a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="shipment.php">
                    <i class="bi bi-truck" style="font-size: 1.5rem;"></i>
                    <span>Shipping Performance</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="mondrian.php">
                    <i class="bi bi-bar-chart" style="font-size: 1.5rem;"></i>
                    <span>Mondrian OLAP</span>
                </a>
            </li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <div class="input-group ml-3" style="font-size:15pt;color:black;font-weight:500">
                        Shipping Performance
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

                    <div class="row">

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Jumlah Jenis Pengiriman
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT COUNT(DISTINCT ShipMethodID) AS total FROM dimshipmethod");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-truck fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Rata-rata Biaya Pengiriman
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT AVG(Freight) AS avgf FROM factsales");
                                            echo number_format(mysqli_fetch_assoc($q)['avgf'], 2);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-coins fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Pengiriman Paling Efisien
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "
                                                SELECT sm.ShipMethodName, AVG(f.Freight) AS avg_cost
                                                FROM factsales f
                                                JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
                                                GROUP BY sm.ShipMethodName
                                                ORDER BY avg_cost ASC
                                                LIMIT 1
                                            ");
                                            $row = mysqli_fetch_assoc($q);
                                            echo $row['ShipMethodName'];
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-arrow-down fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Pengiriman Terlaris
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "
                                                SELECT sm.ShipMethodName, COUNT(f.ShipMethodID) AS total_used
                                                FROM factsales f
                                                JOIN dimshipmethod sm ON f.ShipMethodID = sm.ShipMethodID
                                                GROUP BY sm.ShipMethodName
                                                ORDER BY total_used DESC
                                                LIMIT 1
                                            ");
                                            $row = mysqli_fetch_assoc($q);
                                            echo $row['ShipMethodName'] . "<br><small>" . number_format($row['total_used']) . " pesanan</small>";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-line fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-xl-6 mb-4">
                            <div class="card shadow">
                                <div class="card-header"><b>Total Biaya Pengiriman per Metode</b></div>
                                <div class="card-body"><canvas id="barChart"></canvas></div>
                            </div>
                        </div>

                        <div class="col-xl-6 mb-4">
                            <div class="card shadow">
                                <div class="card-header"><b>Rata-rata Biaya Pengiriman per Metode (Efisiensi)</b></div>
                                <div class="card-body"><canvas id="avgBarChart"></canvas></div>
                            </div>
                        </div>

                        <div class="col-xl-12 mb-4">
                            <div class="card shadow">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <b>Tren Biaya Pengiriman per Bulan</b>
                                    <select id="trendYearFilter" class="form-control" style="width:150px;">
                                        <option value="">Semua Tahun</option>
                                        <?php foreach ($yearOptions as $yr) echo "<option value='$yr'>$yr</option>"; ?>
                                    </select>
                                </div>
                                <div class="card-body"><canvas id="lineTrendChart"></canvas></div>
                            </div>
                        </div>

                        <div class="col-xl-12 mb-4">
                            <div class="card shadow">
                                <div class="card-header"><b>Hasil Filter</b></div>
                                <div class="card-body">
                                    <div id="result"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="text-center">
                            <span>Copyright &copy; Kelompok 7</span>
                        </div>
                    </div>
                </footer>

            </div>
        </div>

        <script>
            const barChart = new Chart(document.getElementById("barChart"), {
                type: "bar",
                data: {
                    labels: <?= json_encode($shipLabels) ?>,
                    datasets: [{
                        label: "Total Biaya Pengiriman",
                        data: <?= json_encode($shipTotals) ?>,
                        backgroundColor: 'rgba(54,162,235,0.7)'
                    }]
                }
            });

            new Chart(document.getElementById("avgBarChart"), {
                type: "bar",
                data: {
                    labels: <?= json_encode($avgLabels) ?>,
                    datasets: [{
                        label: "Rata-rata Biaya Pengiriman",
                        data: <?= json_encode($avgValues) ?>,
                        backgroundColor: 'rgba(255,99,132,0.7)'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });

            let currentLevel = "year";
            let selectedYear = null;
            let monthNumbers = [];

            const lineTrendChart = new Chart(document.getElementById("lineTrendChart"), {
                type: "line",
                data: {
                    labels: <?= json_encode($trendLabels) ?>,
                    datasets: [{
                        label: "Biaya Pengiriman per Bulan",
                        data: <?= json_encode($trendValues) ?>,
                        borderColor: 'rgba(75,192,192,1)',
                        tension: 0.1
                    }]
                }
            });

            $("#trendYearFilter").change(function() {
                let yr = $(this).val();
                $.get("shipment.php", {
                    trendYear: yr
                }, function(res) {
                    let data = JSON.parse(res);
                    lineTrendChart.data.labels = data.labels;
                    lineTrendChart.data.datasets[0].data = data.values;
                    lineTrendChart.update();
                });
            });

            let lastShipClicked = null;

            document.getElementById("barChart").onclick = function(evt) {
                const active = barChart.getElementsAtEventForMode(evt, 'nearest', {
                    intersect: true
                }, true);
                if (!active.length) return;

                const index = active[0].index;
                const shipName = barChart.data.labels[index];

                lastShipClicked = shipName;

                $.get("shipment.php", {
                    ship: shipName
                }, function(html) {
                    $("#result").html(html);
                });

                $.get("shipment.php", {
                    shipTrend: shipName
                }, function(res) {
                    let d = JSON.parse(res);
                    lineTrendChart.data.labels = d.labels;
                    lineTrendChart.data.datasets[0].data = d.values;
                    lineTrendChart.update();
                });
            };

            $("#trendYearFilter").change(function() {
                if (!lastShipClicked) return;

                let yr = $(this).val();
                $.get("shipment.php", {
                    shipYear: lastShipClicked,
                    year: yr
                }, function(html) {
                    $("#result").html(html);
                });
            });

            $(document).ready(function() {
                $(document).on("DOMNodeInserted", "#result table", function() {
                    if ($.fn.DataTable.isDataTable("#tableProduct")) {
                        $("#tableProduct").DataTable().destroy();
                    }
                    $("#result table").attr("id", "tableProduct");
                    $("#tableProduct").DataTable({
                        pageLength: 10
                    });
                });
            });

            document.getElementById("lineTrendChart").onclick = function(evt) {
                const points = lineTrendChart.getElementsAtEventForMode(evt, "nearest", {
                    intersect: true
                }, true);
                if (!points.length) return;

                const index = points[0].index;

                if (currentLevel === "year") {
                    let label = lineTrendChart.data.labels[index];
                    selectedYear = label.split(" ")[1];

                    $.get("shipment.php", {
                        drillYear: selectedYear
                    }, function(res) {
                        let d = JSON.parse(res);
                        monthNumbers = d.months;

                        lineTrendChart.data.labels = d.labels;
                        lineTrendChart.data.datasets[0].data = d.values;
                        lineTrendChart.data.datasets[0].label =
                            "Biaya per Bulan (" + selectedYear + ")";

                        currentLevel = "month";
                        lineTrendChart.update();
                    });
                } else if (currentLevel === "month") {
                    let monthNumber = monthNumbers[index];

                    $.get("shipment.php", {
                        drillMonth: monthNumber,
                        drillYear2: selectedYear
                    }, function(res) {
                        let d = JSON.parse(res);

                        lineTrendChart.data.labels = d.labels;
                        lineTrendChart.data.datasets[0].data = d.values;
                        lineTrendChart.data.datasets[0].label =
                            "Biaya per Hari (" + monthNumber + "/" + selectedYear + ")";

                        currentLevel = "day";
                        lineTrendChart.update();
                    });
                }
            };
        </script>

</body>

</html>