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
    <title>Sales Overview</title>
    <link rel="icon" href="img/laptop.png">

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

            <li class="nav-item active">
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

            <li class="nav-item">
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
                        Sales Overview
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
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Nilai Penjualan</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT SUM(TotalDue) AS total FROM factsales");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Jumlah Pesanan</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT COUNT(DISTINCT OrderID) AS total FROM factsales");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-shopping-cart fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Jumlah Pelanggan</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT COUNT(DISTINCT CustomerID) AS total FROM factsales");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jumlah Produk Terjual</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT SUM(OrderQty) AS total FROM factsales");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-boxes fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-12 mb-4">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Pesanan Berdasarkan Bulan</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartMonthly" style="max-height:300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-success">Pendapatan Berdasarkan Wilayah</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartTerritory" style="max-height:300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-warning">Penjualan Berdasarkan Toko</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartStore" style="max-height:300px;"></canvas>
                                </div>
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

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <?php
    // MONTHLY ORDERS
    $q = mysqli_query($mysqli, "
    SELECT t.Year, t.Month, COUNT(DISTINCT fs.OrderID) AS TotalOrders
    FROM factsales fs
    JOIN dimtime t ON fs.TimeKey = t.TimeKey
    GROUP BY t.Year, t.Month
    ORDER BY t.Year, t.Month
");
    $months = [];
    $orders = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $months[] = $r['Year'] . "-" . $r['Month'];
        $orders[] = (int)$r['TotalOrders'];
    }

    // TERRITORY RAW DATA
    $q = mysqli_query($mysqli, "
    SELECT t.Year, t.Month, dt.TerritoryGroup, dt.TerritoryName, SUM(fs.TotalDue) AS revenue
    FROM factsales fs
    JOIN dimtime t ON fs.TimeKey=t.TimeKey
    JOIN dimterritory dt ON fs.TerritoryID=dt.TerritoryID
    GROUP BY t.Year, t.Month, dt.TerritoryGroup, dt.TerritoryName
");
    $territoryRaw = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $territoryRaw[] = $r;
    }

    // STORE RAW DATA
    $q = mysqli_query($mysqli, "
    SELECT t.Year, t.Month, dc.StoreName, SUM(fs.TotalDue) AS revenue
    FROM factsales fs
    JOIN dimtime t ON fs.TimeKey=t.TimeKey
    JOIN dimstorecustomer dc ON fs.CustomerID = dc.CustomerID
    GROUP BY t.Year, t.Month, dc.StoreName
");
    $storeRaw = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $storeRaw[] = $r;
    }
    ?>

    <script>
        const namaBulan = {
            "1": "Januari",
            "2": "Februari",
            "3": "Maret",
            "4": "April",
            "5": "Mei",
            "6": "Juni",
            "7": "Juli",
            "8": "Agustus",
            "9": "September",
            "10": "Oktober",
            "11": "November",
            "12": "Desember"
        };

        const rawMonths = <?= json_encode($months) ?>;
        const rawOrders = <?= json_encode($orders) ?>;
        const territoryRaw = <?= json_encode($territoryRaw) ?>;
        const storeRaw = <?= json_encode($storeRaw) ?>;

        let yearData = {};
        let monthData = {};

        rawMonths.forEach((row, i) => {
            let [year, month] = row.split("-");
            let val = rawOrders[i];

            if (!yearData[year]) yearData[year] = 0;
            if (!monthData[year]) monthData[year] = {};

            yearData[year] += val;
            monthData[year][month] = val;
        });

        const yearLabels = Object.keys(yearData);
        const yearValues = Object.values(yearData);

        let monthlyMode = "year";
        let selectedYear = null;
        let selectedMonth = null;

        let chartMonthly = new Chart(document.getElementById("chartMonthly").getContext("2d"), {
            type: "line",
            data: {
                labels: yearLabels,
                datasets: [{
                    label: "Total Orders per Tahun",
                    data: yearValues,
                    borderColor: "#4e73df",
                    tension: 0.25,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                onClick: (evt, elements) => {
                    if (!elements.length) return;
                    let index = elements[0].index;

                    if (monthlyMode === "year") {
                        selectedYear = yearLabels[index];
                        selectedMonth = null;
                        drilldownYear(selectedYear);
                    } else if (monthlyMode === "month") {
                        selectedMonth = Object.keys(monthData[selectedYear])[index];
                        applyCrossFilter();
                    }
                }
            }
        });

        function drilldownYear(year) {
            monthlyMode = "month";

            chartMonthly.data.labels = Object.keys(monthData[year]).map(m => namaBulan[m]);
            chartMonthly.data.datasets[0].data = Object.values(monthData[year]);
            chartMonthly.data.datasets[0].label = "Pesanan pada Tahun " + year;
            chartMonthly.update();

            showBackButton("chartMonthly", resetMonthlyChart);
            applyCrossFilter();
        }

        function resetMonthlyChart() {
            monthlyMode = "year";
            selectedYear = null;
            selectedMonth = null;

            chartMonthly.data.labels = yearLabels;
            chartMonthly.data.datasets[0].data = yearValues;
            chartMonthly.data.datasets[0].label = "Total Pesanan per Tahun";
            chartMonthly.update();

            applyCrossFilter();
        }

        function computeTerritoryData(filterYear = null, filterMonth = null) {
            let groupMap = {};

            territoryRaw.forEach(row => {
                if (filterYear && row.Year != filterYear) return;
                if (filterMonth && row.Month != filterMonth) return;

                let group = row.TerritoryGroup;
                let country = row.TerritoryName;
                let revenue = Number(row.revenue);

                if (!groupMap[group]) groupMap[group] = {};
                if (!groupMap[group][country]) groupMap[group][country] = 0;

                groupMap[group][country] += revenue;
            });

            return groupMap;
        }

        let terrMode = "group";
        let currentGroupMap = computeTerritoryData();

        function buildTerritoryChart(groupMap) {
            let continents = Object.keys(groupMap);
            let continentTotals = continents.map(g =>
                Object.values(groupMap[g]).reduce((a, b) => a + b, 0)
            );

            return new Chart(document.getElementById("chartTerritory"), {
                type: "bar",
                data: {
                    labels: continents,
                    datasets: [{
                        label: "Pendapatan Berdasarkan Wilayah",
                        data: continentTotals,
                        backgroundColor: "#1cc88a"
                    }]
                },
                options: {
                    onClick: (evt, items) => {
                        if (!items.length || terrMode !== "group") return;
                        let idx = items[0].index;
                        drilldownTerritory(continents[idx]);
                    }
                }
            });
        }

        let chartTerritory = buildTerritoryChart(currentGroupMap);

        function drilldownTerritory(continent) {
            terrMode = "territory";

            let countries = Object.keys(currentGroupMap[continent]);
            let values = Object.values(currentGroupMap[continent]);

            chartTerritory.data.labels = countries;
            chartTerritory.data.datasets[0].data = values;
            chartTerritory.data.datasets[0].label = "Pendapatan – " + continent;
            chartTerritory.update();

            showBackButton("chartTerritory", resetTerritoryChart);
        }

        function resetTerritoryChart() {
            terrMode = "group";
            currentGroupMap = computeTerritoryData(selectedYear, selectedMonth);

            chartTerritory.destroy();
            chartTerritory = buildTerritoryChart(currentGroupMap);
        }

        function computeStoreData(filterYear = null, filterMonth = null) {
            let map = {};

            storeRaw.forEach(row => {
                if (filterYear && row.Year != filterYear) return;
                if (filterMonth && row.Month != filterMonth) return;

                let store = row.StoreName;
                let revenue = Number(row.revenue);

                if (!map[store]) map[store] = 0;
                map[store] += revenue;
            });

            let sorted = Object.entries(map)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 5);

            return {
                labels: sorted.map(x => x[0]),
                values: sorted.map(x => x[1])
            };
        }

        let storeProcessed = computeStoreData();

        let chartStore = new Chart(document.getElementById("chartStore"), {
            type: "pie",
            data: {
                labels: storeProcessed.labels,
                datasets: [{
                    data: storeProcessed.values,
                    backgroundColor: [
                        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e',
                        '#e74a3b', '#858796', '#5a5c69', '#20c997',
                        '#17a2b8', '#6f42c1'
                    ]
                }]
            }
        });

        function applyCrossFilter() {
            currentGroupMap = computeTerritoryData(selectedYear, selectedMonth);

            chartTerritory.destroy();
            chartTerritory = buildTerritoryChart(currentGroupMap);

            let updatedStore = computeStoreData(selectedYear, selectedMonth);

            chartStore.data.labels = updatedStore.labels;
            chartStore.data.datasets[0].data = updatedStore.values;
            chartStore.update();
        }

        function showBackButton(chartId, callback) {
            let canvas = document.getElementById(chartId);
            let parent = canvas.parentNode;
            let btnId = chartId + "_back";

            if (!document.getElementById(btnId)) {
                let btn = document.createElement("button");
                btn.id = btnId;
                btn.className = "btn btn-warning btn-sm mt-2";
                btn.innerText = "⬅ Kembali";

                btn.onclick = function() {
                    callback();
                    btn.style.display = "none";
                };

                parent.appendChild(btn);
            } else {
                document.getElementById(btnId).style.display = "block";
            }
        }
    </script>

</body>

</html>