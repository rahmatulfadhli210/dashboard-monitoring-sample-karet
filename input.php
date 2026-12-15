<?php
session_start();
include 'config.php';
requireLogin();

$error = "";
$success = "";

if (isset($_POST['simpan'])) {
    $no_palet = $_POST['no_palet'];
    $id_estate = $_POST['id_estate'];
    $id_lab = $_POST['id_lab'];
    $tanggal_sample = $_POST['tanggal_sample'];
    $tanggal_test = $_POST['tanggal_test'];
    $berat_sample = $_POST['berat_sample'];
    $kadar_air = $_POST['kadar_air'];
    $pri = $_POST['pri'];
    $po = $_POST['po'];
    $fiskositas = $_POST['fiskositas'];
    $kotoran = $_POST['kotoran'];
    $abu = $_POST['abu'];
    $nitrogen = $_POST['nitrogen'];
    $hasil_test = $_POST['hasil_test'];
    $tester = $_POST['tester'];
    $keterangan = $_POST['keterangan'];

    $check = "SELECT * FROM tb_sample WHERE no_palet = ?";
    $stmt = mysqli_prepare($conn, $check);
    mysqli_stmt_bind_param($stmt, "s", $no_palet);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $error = "No Palet sudah ada!";
    } else {
        $query = "INSERT INTO tb_sample 
                  (no_palet, id_estate, id_lab, tanggal_sample, tanggal_test, 
                   berat_sample, kadar_air, pri, po, fiskositas, kotoran, abu, nitrogen, 
                   hasil_test, tester, keterangan) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssssssssssss", 
            $no_palet, $id_estate, $id_lab, $tanggal_sample, $tanggal_test,
            $berat_sample, $kadar_air, $pri, $po, $fiskositas, $kotoran, $abu, $nitrogen,
            $hasil_test, $tester, $keterangan);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Data berhasil disimpan!";
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Sample - Lab Karet PTPN I</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .section-title {
            background: #004d40;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 20px 0 15px 0;
            font-size: 16px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 10px 15px;
            font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #00695c;
            box-shadow: 0 0 0 0.2rem rgba(0,105,92,0.25);
        }
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
        }
        .btn-back:hover {
            background: #5a6268;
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
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="input.php" class="active"><i class="fas fa-plus-circle"></i> Input Sample</a>
            </li>
            <li class="nav-item">
                <a href="data.php"><i class="fas fa-table"></i> Data Sample</a>
            </li>
            <li class="nav-item">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </nav>

    <div class="main-content">
        <div class="header">
            <h2><i class="fas fa-plus-circle"></i> Input Data Sample Karet</h2>
            <div class="user-info">
                <span><i class="fas fa-user"></i> <?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i> Informasi Dasar
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Palet</label>
                            <input type="text" name="no_palet" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Perkebunan (Estate)</label>
                            <select name="id_estate" class="form-select" required>
                                <option value="">-- Pilih Perkebunan --</option>
                                <option value="1">PEWAH</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Laboratorium</label>
                            <select name="id_lab" class="form-select" required>
                                <option value="">-- Pilih Laboratorium --</option>
                                <option value="1">Laboratorium PEWAH</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Sample</label>
                            <input type="date" name="tanggal_sample" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Test</label>
                            <input type="date" name="tanggal_test" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Berat Sample (gram)</label>
                            <input type="number" step="0.01" name="berat_sample" class="form-control" required>
                        </div>
                    </div>
                    <div class="section-title">
                        <i class="fas fa-flask"></i> Parameter Kimia
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kadar Air (%)</label>
                            <input type="number" step="0.01" name="kadar_air" class="form-control" required>
                        </div>
                    </div>
                    <div class="section-title">
                        <i class="fas fa-cubes"></i> Parameter Fisik
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">PRI (Physical Rubber Index)</label>
                            <input type="number" step="0.01" name="pri" class="form-control" required>
                            <small class="text-muted">Input angka saja</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">PO (Plasticity)</label>
                            <input type="number" step="0.01" name="po" class="form-control" required>
                            <small class="text-muted">Input angka saja</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fiskositas (Viscosity)</label>
                            <input type="number" step="0.01" name="fiskositas" class="form-control" required>
                            <small class="text-muted">Input angka saja</small>
                        </div>
                    </div>
                    <div class="section-title">
                        <i class="fas fa-trash-alt"></i> Parameter Impuritas
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kotoran (%)</label>
                            <input type="number" step="0.01" name="kotoran" class="form-control" required>
                            <small class="text-muted">Input persen</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Abu (%)</label>
                            <input type="number" step="0.01" name="abu" class="form-control" required>
                            <small class="text-muted">Input persen</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nitrogen (%)</label>
                            <input type="number" step="0.01" name="nitrogen" class="form-control" required>
                            <small class="text-muted">Input persen</small>
                        </div>
                    </div>
                    <div class="section-title">
                        <i class="fas fa-clipboard-check"></i> Hasil & Tester
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hasil Test</label>
                            <select name="hasil_test" class="form-select" required>
                                <option value="LULUS">LULUS</option>
                                <option value="GAGAL">GAGAL</option>
                                <option value="REVIEW">REVIEW</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tester</label>
                            <input type="text" name="tester" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="simpan" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>