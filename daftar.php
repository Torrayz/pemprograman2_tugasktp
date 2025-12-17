<?php
// daftar.php
include 'config.php';

// =============================
// PROSES SIMPAN DATA BARU
// =============================
if (isset($_POST['simpan'])) {
    $no_daftar      = mysqli_real_escape_string($koneksi, $_POST['no_daftar']);
    $nama_pendaftar = mysqli_real_escape_string($koneksi, $_POST['nama_pendaftar']);
    $tgl_daftar     = mysqli_real_escape_string($koneksi, $_POST['tgl_daftar']);

    $sql = "INSERT INTO pendaftaran (no_daftar, nama_pendaftar, tgl_daftar)
            VALUES ('$no_daftar', '$nama_pendaftar', '$tgl_daftar')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: daftar.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// =============================
// PROSES HAPUS DATA
// =============================
if (isset($_GET['hapus'])) {
    $no = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $sql = "DELETE FROM pendaftaran WHERE no_daftar = '$no'";
    mysqli_query($koneksi, $sql);
    header("Location: daftar.php");
    exit;
}

// =============================
// AMBIL DATA UNTUK EDIT
// =============================
$edit_mode = false;
$edit_data = null;

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $no = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $result = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE no_daftar = '$no'");
    $edit_data = mysqli_fetch_assoc($result);
}

// =============================
// PROSES UPDATE DATA
// =============================
if (isset($_POST['update'])) {
    $no_daftar      = mysqli_real_escape_string($koneksi, $_POST['no_daftar']);
    $nama_pendaftar = mysqli_real_escape_string($koneksi, $_POST['nama_pendaftar']);
    $tgl_daftar     = mysqli_real_escape_string($koneksi, $_POST['tgl_daftar']);

    $sql = "UPDATE pendaftaran SET 
                nama_pendaftar = '$nama_pendaftar',
                tgl_daftar = '$tgl_daftar'
            WHERE no_daftar = '$no_daftar'";

    mysqli_query($koneksi, $sql);
    header("Location: daftar.php");
    exit;
}

// =============================
// AMBIL SEMUA DATA UNTUK TABEL
// =============================
$data = mysqli_query($koneksi, "SELECT * FROM pendaftaran ORDER BY tgl_daftar DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengajuan KTP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }

        .header h2 {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header h2 small {
            display: block;
            font-size: 16px;
            color: #666;
            font-weight: normal;
            margin-top: 8px;
        }

        .menu {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .menu a {
            text-decoration: none;
            color: #667eea;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .menu a:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }

        .card h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card h3::before {
            content: '';
            width: 4px;
            height: 24px;
            background: #667eea;
            border-radius: 2px;
        }

        .form-table {
            width: 100%;
            max-width: 500px;
        }

        .form-table td {
            padding: 12px 0;
        }

        .form-table td:first-child {
            width: 150px;
            color: #555;
            font-weight: 500;
        }

        input[type="text"], 
        input[type="date"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus, 
        input[type="date"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        input[readonly] {
            background: #f5f5f5;
            cursor: not-allowed;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        button.btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        button.btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        a.btn {
            background: #f0f0f0;
            color: #666;
            margin-left: 10px;
        }

        a.btn:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            overflow: hidden;
            border-radius: 8px;
        }

        .data-table th, 
        .data-table td {
            padding: 15px;
            text-align: left;
        }

        .data-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .data-table tbody tr:hover {
            background: #f8f9ff;
            transform: scale(1.01);
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            color: #555;
        }

        .action-links a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .action-links a:first-child {
            color: #667eea;
            background: #e8ecff;
        }

        .action-links a:first-child:hover {
            background: #667eea;
            color: white;
        }

        .action-links a:last-child {
            color: #f44336;
            background: #ffebee;
        }

        .action-links a:last-child:hover {
            background: #f44336;
            color: white;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .header, .card {
                padding: 20px;
            }

            .menu {
                flex-wrap: wrap;
            }

            .data-table {
                font-size: 13px;
            }

            .data-table th, 
            .data-table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>
            Pengajuan Pembuatan KTP
            <small>Disdukcapil Kota Tangerang</small>
        </h2>
        
        <div class="menu">
            <a href="index.php">🏠 Home</a>
            <a href="daftar.php">📝 Daftar</a>
            <a href="pengurusan.php">⚙️ Pengurusan</a>
            <a href="#">🖨️ Cetak Hasil</a>
        </div>
    </div>

    <div class="card">
        <h3><?php echo $edit_mode ? "Edit Data Pendaftar" : "Input Pendaftaran"; ?></h3>

        <form method="post">
            <table class="form-table">
                <tr>
                    <td>No. Daftar</td>
                    <td>
                        <input type="text" name="no_daftar" 
                               value="<?php echo $edit_mode ? $edit_data['no_daftar'] : ''; ?>" 
                               <?php echo $edit_mode ? 'readonly' : ''; ?> required>
                    </td>
                </tr>
                <tr>
                    <td>Nama Pendaftar</td>
                    <td>
                        <input type="text" name="nama_pendaftar" 
                               value="<?php echo $edit_mode ? $edit_data['nama_pendaftar'] : ''; ?>" 
                               required>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Daftar</td>
                    <td>
                        <input type="date" name="tgl_daftar" 
                               value="<?php echo $edit_mode ? $edit_data['tgl_daftar'] : ''; ?>" 
                               required>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <?php if ($edit_mode) { ?>
                            <button type="submit" name="update" class="btn">✓ Update</button>
                            <a href="daftar.php" class="btn">✕ Batal</a>
                        <?php } else { ?>
                            <button type="submit" name="simpan" class="btn">💾 Simpan</button>
                        <?php } ?>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <div class="card">
        <h3>Data Pendaftar</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama Pendaftar</th>
                    <th>Tanggal Daftar</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $row['no_daftar']; ?></td>
                        <td><?php echo $row['nama_pendaftar']; ?></td>
                        <td><?php echo $row['tgl_daftar']; ?></td>
                        <td class="action-links">
                            <a href="daftar.php?edit=<?php echo $row['no_daftar']; ?>">✏️ Edit</a>
                            <a href="daftar.php?hapus=<?php echo $row['no_daftar']; ?>" 
                               onclick="return confirm('Yakin hapus data ini?');">🗑️ Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>