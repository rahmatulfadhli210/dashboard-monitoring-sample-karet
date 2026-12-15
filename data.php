<?php
session_start();
include 'config.php';
requireLogin();

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM tb_sample WHERE id_sample = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: data.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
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

    $query = "UPDATE tb_sample SET 
              no_palet=?, id_estate=?, id_lab=?, tanggal_sample=?, tanggal_test=?, 
              berat_sample=?, kadar_air=?, pri=?, po=?, fiskositas=?, 
              kotoran=?, abu=?, nitrogen=?, hasil_test=?, tester=?, keterangan=? 
              WHERE id_sample=?";
    $stmt = mysqli_prepare($conn, $query);
    
    mysqli_stmt_bind_param($stmt, "sssssssssssssssss", 
        $no_palet, $id_estate, $id_lab, $tanggal_sample, $tanggal_test,
        $berat_sample, $kadar_air, $pri, $po, $fiskositas, $kotoran, $abu, $nitrogen,
        $hasil_test, $tester, $keterangan, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Data berhasil diupdate!";
    } else {
        $error = "Gagal update data!";
    }
}

$query = "SELECT tb_sample.*, tb_estate.nama_estate, tb_laboratorium.nama_lab 
          FROM tb_sample 
          JOIN tb_estate ON tb_sample.id_estate = tb_estate.id_estate 
          JOIN tb_laboratorium ON tb_sample.id_lab = tb_laboratorium.id_lab 
          ORDER BY tb_sample.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sample - Lab Karet PTPN I</title>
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
                <a href="input.php"><i class="fas fa-plus-circle"></i> Input Sample</a>
            </li>
            <li class="nav-item">
                <a href="data.php" class="active"><i class="fas fa-table"></i> Data Sample</a>
            </li>
            <li class="nav-item">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </nav>

    <div class="main-content">
        <div class="header">
            <h2><i class="fas fa-table"></i> Data Sample Karet</h2>
            <div class="user-info">
                <span><i class="fas fa-user"></i> <?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> Semua Data Sample</h5>
                <a href="input.php" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Input Baru
                </a>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Palet</th>
                            <th>Perkebunan</th>
                            <th>Laboratorium</th>
                            <th>Tanggal Test</th>
                            <th>Kadar Air</th>
                            <th>PRI</th>
                            <th>PO</th>
                            <th>Fiskositas</th>
                            <th>Kotoran</th>
                            <th>Abu</th>
                            <th>Nitrogen</th>
                            <th>Hasil</th>
                            <th>Tester</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $badge = $row['hasil_test'] == 'LULUS' ? 'success' : ($row['hasil_test'] == 'GAGAL' ? 'danger' : 'warning');
                                echo "<tr>
                                        <td>{$no}</td>
                                        <td><strong>{$row['no_palet']}</strong></td>
                                        <td>{$row['nama_estate']}</td>
                                        <td>{$row['nama_lab']}</td>
                                        <td>{$row['tanggal_test']}</td>
                                        <td>{$row['kadar_air']}%</td>
                                        <td>{$row['pri']}</td>
                                        <td>{$row['po']}</td>
                                        <td>{$row['fiskositas']}</td>
                                        <td>{$row['kotoran']}%</td>
                                        <td>{$row['abu']}%</td>
                                        <td>{$row['nitrogen']}%</td>
                                        <td><span class='badge bg-{$badge}'>{$row['hasil_test']}</span></td>
                                        <td>{$row['tester']}</td>
                                        <td>
                                            <a href='edit.php?id={$row['id_sample']}' class='btn btn-sm btn-warning'>
                                                <i class='fas fa-edit'></i> Edit
                                            </a>
                                            <a href='data.php?delete={$row['id_sample']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>
                                                <i class='fas fa-trash'></i> Delete
                                            </a>
                                        </td>
                                      </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='15' class='text-center'>Belum ada data sample</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>