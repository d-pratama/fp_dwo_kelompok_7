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
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Produk Performance</title>
    <link rel="icon" href="img/laptop.png">

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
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

            <li class="nav-item active">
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

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <div class="input-group ml-3" style="font-size:15pt;color:black;font-weight:500">
                        Product Performance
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
                                            Total Produk
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT COUNT(*) AS total FROM dimproduct");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-box fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Kategori
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT COUNT(DISTINCT CategoryName) AS total FROM dimproduct");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-tags fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Sub-Kategori
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT COUNT(DISTINCT SubcategoryName) AS total FROM dimproduct");
                                            echo number_format(mysqli_fetch_assoc($q)['total']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-list fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Average Unit Price
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-900">
                                            <?php
                                            $q = mysqli_query($mysqli, "SELECT AVG(UnitPrice) AS avg_unit_price FROM factsales");
                                            $r = mysqli_fetch_assoc($q);
                                            echo "$" . number_format($r['avg_unit_price'], 2);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary" id="barTitle">
                                10 Produk Teratas Berdasarkan Total Kuantitas
                            </h6>

                            <div class="d-flex">
                                <select id="filterCategory" class="form-control mr-2">
                                    <option value="">Semua Kategori</option>
                                    <?php
                                    $cat = mysqli_query($mysqli, "SELECT DISTINCT CategoryName FROM dimproduct ORDER BY CategoryName");
                                    while ($c = mysqli_fetch_assoc($cat)) {
                                        echo "<option value='{$c['CategoryName']}'>{$c['CategoryName']}</option>";
                                    }
                                    ?>
                                </select>

                                <select id="filterSub" class="form-control mr-2">
                                    <option value="">Semua Sub-Kategori</option>
                                </select>

                                <button id="btnReset" class="btn btn-secondary">Reset</button>
                            </div>
                        </div>

                        <div class="card-body" style="height:320px;">
                            <canvas id="barTopQty" style="max-height:300px;"></canvas>
                        </div>


                    </div>

                    <div class="card shadow mb-4">
                        <div class="card shadow mb-0">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-success">
                                    Distribusi Kategori Berdasarkan Total Kuantitas
                                </h6>
                            </div>

                            <div class="card-body d-flex justify-content-center align-items-center" style="height:420px;">
                                <canvas id="donutCategory"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-warning">Detail Produk (Jumlah Terjual & Total Penjualan)</h6>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered" id="tableProduct">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Sub-Kategori</th>
                                        <th>Kategori</th>
                                        <th>Jumlah Terjual</th>
                                        <th>Total Penjualan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $result = mysqli_query($mysqli, "
                                        SELECT 
                                            p.ProductID,
                                            p.ProductName,
                                            p.SubcategoryName,
                                            p.CategoryName,
                                            SUM(f.OrderQty) AS qty,
                                            SUM(f.TotalDue) AS total
                                        FROM factsales f
                                        JOIN dimproduct p ON f.ProductID = p.ProductID
                                        GROUP BY p.ProductID, p.ProductName, p.SubcategoryName, p.CategoryName
                                        ORDER BY qty DESC;
                                    ");

                                    $rows = [];
                                    $hier = [];
                                    $topProducts = [];
                                    $catTotals = [];

                                    while ($r = mysqli_fetch_assoc($result)) {
                                        $rows[] = $r;

                                        if (!isset($catTotals[$r['CategoryName']])) {
                                            $catTotals[$r['CategoryName']] = 0;
                                        }
                                        $catTotals[$r['CategoryName']] += $r['qty'];

                                        $topProducts[$r['ProductName']] = $r['qty'];

                                        $hier[$r['CategoryName']][$r['SubcategoryName']][$r['ProductName']] = $r['qty'] ?? 0;

                                        echo "
                                        <tr>
                                            <td>{$r['ProductName']}</td>
                                            <td>{$r['SubcategoryName']}</td>
                                            <td>{$r['CategoryName']}</td>
                                            <td>{$r['qty']}</td>
                                            <td>" . number_format($r['total']) . "</td>
                                        </tr>";
                                    }

                                    arsort($topProducts);
                                    $top10Names = array_slice(array_keys($topProducts), 0, 10);
                                    $top10Qty   = array_slice(array_values($topProducts), 0, 10);
                                    ?>
                                </tbody>
                            </table>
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

    <?php
    $jsHierarchy = json_encode($hier);
    $jsCatNames = json_encode(array_keys($catTotals));
    $jsCatVals = json_encode(array_values($catTotals));
    $jsTopNames = json_encode($top10Names);
    $jsTopQty = json_encode($top10Qty);
    $jsAllRows = json_encode($rows);
    ?>

    <script>
        let allRows = <?= $jsAllRows ?>;
        let hierarchy = <?= $jsHierarchy ?>;

        let ctx = document.getElementById("barTopQty").getContext("2d");

        let bar = new Chart(ctx, {
            type: "bar",
            data: {
                labels: <?= $jsTopNames ?>,
                datasets: [{
                    label: "Total Kuantitas",
                    data: <?= $jsTopQty ?>,
                    backgroundColor: "#4e73df"
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        const categoryDropdown = document.getElementById("filterCategory");
        const subDropdown = document.getElementById("filterSub");
        const btnReset = document.getElementById("btnReset");

        categoryDropdown.addEventListener("change", function() {
            let selectedCategory = this.value;

            subDropdown.innerHTML = "<option value=''>Semua Sub-Kategori</option>";

            if (selectedCategory === "") {
                updateTop10Chart(allRows);
                return;
            }

            let uniqueSubs = new Set();

            allRows.forEach(row => {
                if (row.CategoryName === selectedCategory) {
                    uniqueSubs.add(row.SubcategoryName);
                }
            });

            uniqueSubs.forEach(sub => {
                subDropdown.innerHTML += `<option value="${sub}">${sub}</option>`;
            });

            let filteredRows = allRows.filter(r => r.CategoryName === selectedCategory);
            updateTop10Chart(filteredRows);
            updateTitle();
        });

        subDropdown.addEventListener("change", function() {
            let selectedCategory = categoryDropdown.value;
            let selectedSub = this.value;

            let filteredRows = allRows;

            if (selectedCategory !== "") {
                filteredRows = filteredRows.filter(r => r.CategoryName === selectedCategory);
            }
            if (selectedSub !== "") {
                filteredRows = filteredRows.filter(r => r.SubcategoryName === selectedSub);
            }

            updateTop10Chart(filteredRows);
            updateTitle();
        });

        btnReset.addEventListener("click", function() {
            categoryDropdown.value = "";
            subDropdown.innerHTML = "<option value=''>Semua Sub-Kategori</option>";
            updateTop10Chart(allRows);
            updateTitle();
        });

        function updateTop10Chart(rows) {
            let list = {};

            rows.forEach(r => {
                list[r.ProductName] = r.qty;
            });

            let sorted = Object.entries(list).sort((a, b) => b[1] - a[1]);
            let top10 = sorted.slice(0, 10);

            bar.data.labels = top10.map(t => t[0]);
            bar.data.datasets[0].data = top10.map(t => t[1]);
            bar.update();
        }

        let donut = new Chart(document.getElementById("donutCategory"), {
            type: "doughnut",
            data: {
                labels: <?= $jsCatNames ?>,
                datasets: [{
                    data: <?= $jsCatVals ?>,
                    backgroundColor: [
                        "#4e73df", "#1cc88a", "#36b9cc",
                        "#f6c23e", "#e74a3b", "#858796"
                    ]
                }]
            },
            options: {
                onClick: function(evt, items) {
                    if (!items.length) return;

                    let category = this.data.labels[items[0].index];

                    let table = $("#tableProduct").DataTable();
                    table.column(2).search(category).draw();

                    let filtered = allRows.filter(r => r.CategoryName === category);
                    updateTop10Chart(filtered);
                }
            }
        });

        $(document).ready(function() {
            $("#tableProduct").DataTable({
                pageLength: 10
            });
        });

        function updateTitle() {
            let cat = categoryDropdown.value;
            let sub = subDropdown.value;

            if (cat === "" && sub === "") {
                barTitle.innerText = "10 Produk Teratas Berdasarkan Total Kuantitas";
            } else if (cat !== "" && sub === "") {
                barTitle.innerText =
                    `Produk Teratas Berdasarkan Total Kuantitas pada Kategori ${cat}`;
            } else if (cat !== "" && sub !== "") {
                barTitle.innerText =
                    `Produk Teratas Berdasarkan Total Kuantitas pada Sub-Kategori ${sub}`;
            }
        }
    </script>

</body>

</html>