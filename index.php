    <?php
    session_start();
    include 'config.php';
    requireLogin();

    $query_total = "SELECT COUNT(*) as total FROM tb_sample";
    $result_total = mysqli_query($conn, $query_total);
    $data_total = mysqli_fetch_assoc($result_total);
    $total_sample = $data_total['total'];

    $query_lulus = "SELECT COUNT(*) as total FROM tb_sample WHERE hasil_test = 'LULUS'";
    $result_lulus = mysqli_query($conn, $query_lulus);
    $data_lulus = mysqli_fetch_assoc($result_lulus);
    $total_lulus = $data_lulus['total'];

    $query_gagal = "SELECT COUNT(*) as total FROM tb_sample WHERE hasil_test = 'GAGAL'";
    $result_gagal = mysqli_query($conn, $query_gagal);
    $data_gagal = mysqli_fetch_assoc($result_gagal);
    $total_gagal = $data_gagal['total'];

    $query_review = "SELECT COUNT(*) as total FROM tb_sample WHERE hasil_test = 'REVIEW'";
    $result_review = mysqli_query($conn, $query_review);    
    $data_review = mysqli_fetch_assoc($result_review);
    $total_review = $data_review['total'];

    $query_avg_air = "SELECT AVG(kadar_air) as avg_air FROM tb_sample";
    $result_avg_air = mysqli_query($conn, $query_avg_air);
    $data_avg_air = mysqli_fetch_assoc($result_avg_air);
    $avg_air = $data_avg_air['avg_air'] ?? 0;

    $query_avg_pri = "SELECT AVG(pri) as avg_pri FROM tb_sample";
    $result_avg_pri = mysqli_query($conn, $query_avg_pri);
    $data_avg_pri = mysqli_fetch_assoc($result_avg_pri);
    $avg_pri = $data_avg_pri['avg_pri'] ?? 0;

    $query_avg_po = "SELECT AVG(po) as avg_po FROM tb_sample";
    $result_avg_po = mysqli_query($conn, $query_avg_po);
    $data_avg_po = mysqli_fetch_assoc($result_avg_po);
    $avg_po = $data_avg_po['avg_po'] ?? 0;

    $query_avg_fiskositas = "SELECT AVG(fiskositas) as avg_fiskositas FROM tb_sample";
    $result_avg_fiskositas = mysqli_query($conn, $query_avg_fiskositas);
    $data_avg_fiskositas = mysqli_fetch_assoc($result_avg_fiskositas);
    $avg_fiskositas = $data_avg_fiskositas['avg_fiskositas'] ?? 0;

    $query_avg_kotoran = "SELECT AVG(kotoran) as avg_kotoran FROM tb_sample";
    $result_avg_kotoran = mysqli_query($conn, $query_avg_kotoran);
    $data_avg_kotoran = mysqli_fetch_assoc($result_avg_kotoran);
    $avg_kotoran = $data_avg_kotoran['avg_kotoran'] ?? 0;

    $query_avg_abu = "SELECT AVG(abu) as avg_abu FROM tb_sample";
    $result_avg_abu = mysqli_query($conn, $query_avg_abu);
    $data_avg_abu = mysqli_fetch_assoc($result_avg_abu);
    $avg_abu = $data_avg_abu['avg_abu'] ?? 0;

    $query_avg_nitrogen = "SELECT AVG(nitrogen) as avg_nitrogen FROM tb_sample";
    $result_avg_nitrogen = mysqli_query($conn, $query_avg_nitrogen);
    $data_avg_nitrogen = mysqli_fetch_assoc($result_avg_nitrogen);
    $avg_nitrogen = $data_avg_nitrogen['avg_nitrogen'] ?? 0;

    // Standar minimal parameter laboratorium
    $maxs_kadar_air = 0.035;
    $min_pri = 40;
    $min_po = 30;
    $min_fiskositas = 60;
    $maxs_kotoran = 0.16;
    $maxs_abu = 1;
    $maxs_nitrogen = 0.6;

    $query_chart_daily = "SELECT DATE(tanggal_test) as tanggal, COUNT(*) as jumlah 
                        FROM tb_sample 
                        WHERE tanggal_test >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                        GROUP BY DATE(tanggal_test)
                        ORDER BY tanggal_test ASC";
    $result_chart_daily = mysqli_query($conn, $query_chart_daily);

    $labels_daily = [];
    $data_daily = [];
    while($row = mysqli_fetch_assoc($result_chart_daily)) {
        $day_name = date('l', strtotime($row['tanggal']));
        $labels_daily[] = $day_name;
        $data_daily[] = $row['jumlah'];
    }

    $query_recent = "SELECT * FROM tb_sample ORDER BY id_sample DESC LIMIT 5";
    $result_recent = mysqli_query($conn, $query_recent);
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Informasi Sample - Lab Karet PTPN I Unit 7</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link rel="stylesheet" href="style.css">
        <style>
            body { background-color: #f4f6f9; }
            .sidebar {
                background: #004d40;
                min-height: 100vh;
                color: white;
                padding: 20px;
                position: fixed;
                width: 250px;
            }
            .sidebar a {
                color: white;
                text-decoration: none;
                padding: 10px 15px;
                display: block;
                border-radius: 5px;
                margin-bottom: 5px;
            }
            .sidebar a:hover, .sidebar a.active {
                background: #00695c;
            }
            .main-content {
                margin-left: 270px;
                padding: 20px;
            }
            .card {
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                border: none;
            }
            .header {
                background: white;
                padding: 15px 20px;
                border-radius: 10px;
                margin-bottom: 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .stats-container {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            }
            .stat-card {
                background: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 10px;
            }
            .bg-primary { background: #007bff; }
            .bg-success { background: #28a745; }
            .bg-danger { background: #dc3545; }
            .bg-warning { background: #ffc107; }
            .bg-info { background: #17a2b8; }
            .bg-secondary { background: #6c757d; }
            .bg-dark { background: #343a40; }
            .charts-container {
                margin-bottom: 30px;
            }
            .chart-container {
                position: relative;
                height: 350px;
                width: 100%;
            }
            .table-responsive {
                margin-top: 20px;
            }
            .table th {
                background-color: #004d40;
                color: white;
            }
            .recent-data {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-leaf"></i> PTPN I Regional 7</h3>
                <p>Unit Pematang Kiwah</p>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="index.php" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="input.php" class="nav-link">
                        <i class="fas fa-plus-circle"></i> Input Sample
                    </a>
                </li>
                <li class="nav-item">
                    <a href="data.php" class="nav-link">
                        <i class="fas fa-table"></i> Data Sample
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <div class="main-content">
            <div class="card mt-4">
        <div class="card-header">
            <h5>Grafik Minimal Parameter Sample Karet</h5>
        </div>

        <div class="card-body">
            <canvas id="grafikSample"></canvas>
        </div>
    </div>
            <header class="header">
                <h2><i class="fas fa-info-circle"></i> Informasi Sample Laboratorium PTPN I Unit 7</h2>
                <div class="user-info">
                    <span><i class="fas fa-user"></i> <?php echo $_SESSION['nama_lengkap']; ?></span>
                    <span><i class="fas fa-calendar"></i> <?php echo date('d F Y'); ?></span>
                </div>
            </header>

            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_sample; ?></h3>
                        <p>Total Sample</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_lulus; ?></h3>
                        <p>Sample Lulus</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_gagal; ?></h3>
                        <p>Sample Gagal</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_review; ?></h3>
                        <p>Perlu Review</p>
                    </div>
                </div>
            </div>

            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-tint"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_air, 2); ?>%</h3>
                        <p>Rata-rata Kadar Air</p>
                        <small>Standar Maksimal: <?php echo $maxs_kadar_air; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_pri, 2); ?></h3>
                        <p>Rata-rata PRI</p>
                        <small>Standar Minimal: <?php echo $min_pri; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_po, 2); ?></h3>
                        <p>Rata-rata PO</p>
                        <small>Standar Minimal: <?php echo $min_po; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-vial"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_fiskositas, 2); ?></h3>
                        <p>Rata-rata fiskositas</p>
                        <small>Standar Minimal: <?php echo $min_fiskositas; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-trash-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_kotoran, 2); ?>%</h3>
                        <p>Rata-rata Kotoran</p>
                        <small>Standar Maksimal: <?php echo $maxs_kotoran; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-secondary">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_abu, 2); ?>%</h3>
                        <p>Rata-rata Abu</p>
                        <small>Standar Maksimal: <?php echo $maxs_abu; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-dark">
                        <i class="fas fa-atom"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($avg_nitrogen, 2); ?>%</h3>
                        <p>Rata-rata Nitrogen</p>
                        <small>Standar Maksimal: <?php echo $maxs_nitrogen; ?></small>
                    </div>
                </div>
            </div>

            <div class="charts-container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-bar"></i> Data Harian</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Hari</th>
                                                <th>Tanggal</th>
                                                <th>Jumlah Input</th>
                                            </tr>
                                        </thead>
                                        <script>

                     var ctx = document.getElementById('grafikSample').getContext('2d');
                        var grafikSample = new Chart(ctx, {

                           type: 'bar',
                           data: {
                           labels: [
                           'Kadar Air',
                           'PRI',
                           'PO',
                           'Fiskositas',
                           'Kotoran',
                           'Abu',
                           'Nitrogen'
                 ],
                     datasets: [{
                                 label: 'Nilai Minimal Parameter',

                                 data : [
                          0.8,
                          40,
                          30,
                          60,
                          0.16,
                          1,
                          0.6
                             ],

                                  borderWidth: 1
                                  }]
                                                },
                        options: {
                             responsive: true,
                                      scales: {
                             y: {
                        beginAtZero: true
                                           }
                                      }
                                  }
                              });

                                  </script>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            $query_daily_table = "SELECT DATE(tanggal_test) as tanggal, COUNT(*) as jumlah 
                                                                FROM tb_sample 
                                                                WHERE tanggal_test >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                                                                GROUP BY DATE(tanggal_test)
                                                                ORDER BY tanggal_test ASC";
                                            $result_daily_table = mysqli_query($conn, $query_daily_table);
                                            
                                            if (mysqli_num_rows($result_daily_table) > 0) {
                                                while($row = mysqli_fetch_assoc($result_daily_table)) {
                                                    $day_name = date('l', strtotime($row['tanggal']));
                                                    $date_format = date('d/m/Y', strtotime($row['tanggal']));
                                                    echo "<tr>
                                                            <td>{$no}</td>
                                                            <td>{$day_name}</td>
                                                            <td>{$date_format}</td>
                                                            <td><strong>{$row['jumlah']}</strong></td>
                                                        </tr>";
                                                    $no++;
                                                }
                                            } else {
                                                echo "<tr><td colspan='4' class='text-center'>Belum ada data</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="chart-container">
                                    <canvas id="chartDaily"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
