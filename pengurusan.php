<?php
// pengurusan.php
include 'config.php';

// =============================
// PROSES SIMPAN DATA BARU
// =============================
if (isset($_POST['simpan'])) {
    $no_daftar      = mysqli_real_escape_string($koneksi, $_POST['no_daftar']);
    $nama_pemohon   = mysqli_real_escape_string($koneksi, $_POST['nama_pemohon']);
    $hari_datang    = mysqli_real_escape_string($koneksi, $_POST['hari_datang']);
    $tanggal_datang = mysqli_real_escape_string($koneksi, $_POST['tanggal_datang']);
    $berkas_akte    = isset($_POST['berkas_akte']) ? 1 : 0;
    $berkas_ijazah  = isset($_POST['berkas_ijazah']) ? 1 : 0;
    $berkas_kk      = isset($_POST['berkas_kk']) ? 1 : 0;
    $pengambilan    = mysqli_real_escape_string($koneksi, $_POST['pengambilan']);
    $keterangan     = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $sql = "INSERT INTO pengurusan (no_daftar, nama_pemohon, hari_datang, tanggal_datang, berkas_akte, berkas_ijazah, berkas_kk, pengambilan, keterangan)
            VALUES ('$no_daftar', '$nama_pemohon', '$hari_datang', '$tanggal_datang', '$berkas_akte', '$berkas_ijazah', '$berkas_kk', '$pengambilan', '$keterangan')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: pengurusan.php");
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
    $sql = "DELETE FROM pengurusan WHERE no_daftar = '$no'";
    mysqli_query($koneksi, $sql);
    header("Location: pengurusan.php");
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
    $result = mysqli_query($koneksi, "SELECT * FROM pengurusan WHERE no_daftar = '$no'");
    $edit_data = mysqli_fetch_assoc($result);
}

// =============================
// PROSES UPDATE DATA
// =============================
if (isset($_POST['update'])) {
    $no_daftar      = mysqli_real_escape_string($koneksi, $_POST['no_daftar']);
    $nama_pemohon   = mysqli_real_escape_string($koneksi, $_POST['nama_pemohon']);
    $hari_datang    = mysqli_real_escape_string($koneksi, $_POST['hari_datang']);
    $tanggal_datang = mysqli_real_escape_string($koneksi, $_POST['tanggal_datang']);
    $berkas_akte    = isset($_POST['berkas_akte']) ? 1 : 0;
    $berkas_ijazah  = isset($_POST['berkas_ijazah']) ? 1 : 0;
    $berkas_kk      = isset($_POST['berkas_kk']) ? 1 : 0;
    $pengambilan    = mysqli_real_escape_string($koneksi, $_POST['pengambilan']);
    $keterangan     = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $sql = "UPDATE pengurusan SET 
                nama_pemohon = '$nama_pemohon',
                hari_datang = '$hari_datang',
                tanggal_datang = '$tanggal_datang',
                berkas_akte = '$berkas_akte',
                berkas_ijazah = '$berkas_ijazah',
                berkas_kk = '$berkas_kk',
                pengambilan = '$pengambilan',
                keterangan = '$keterangan'
            WHERE no_daftar = '$no_daftar'";

    mysqli_query($koneksi, $sql);
    header("Location: pengurusan.php");
    exit;
}

// =============================
// AMBIL SEMUA DATA UNTUK TABEL
// =============================
$data = mysqli_query($koneksi, "SELECT * FROM pengurusan ORDER BY tanggal_datang DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengurusan KTP</title>
    <script>
        // Auto-fill nama pemohon berdasarkan no_daftar
        function autoFillNama() {
            const noDaftar = document.getElementById('no_daftar').value;
            
            if (noDaftar.length > 0) {
                // AJAX request untuk ambil nama dari database
                fetch('get_nama.php?no_daftar=' + encodeURIComponent(noDaftar))
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('nama_pemohon').value = data.nama_pendaftar;
                        } else {
                            document.getElementById('nama_pemohon').value = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            } else {
                document.getElementById('nama_pemohon').value = '';
            }
        }
    </script>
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
            max-width: 1400px;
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

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 0;
        }

        .tab {
            padding: 15px 30px;
            background: white;
            border: none;
            border-radius: 15px 15px 0 0;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
        }

        .tab.active {
            background: white;
            color: #667eea;
            box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 0 15px 15px 15px;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"], 
        input[type="date"],
        select,
        textarea {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus, 
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        input[readonly] {
            background: #f5f5f5;
            cursor: not-allowed;
        }

        .checkbox-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #667eea;
        }

        .checkbox-item label {
            cursor: pointer;
            font-weight: 500;
            color: #555;
        }

        .radio-group {
            display: flex;
            gap: 20px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-item input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #667eea;
        }

        .radio-item label {
            cursor: pointer;
            font-weight: 500;
            color: #555;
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

        .check-icon {
            color: #4caf50;
            font-size: 20px;
            font-weight: bold;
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
            .form-grid {
                grid-template-columns: 1fr;
            }

            .tabs {
                flex-wrap: wrap;
            }

            .checkbox-group,
            .radio-group {
                flex-direction: column;
                align-items: flex-start;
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
            Pengurusan KTP
            <small>Disdukcapil Kota Tangerang</small>
        </h2>
        
        <div class="menu">
            <a href="index.php">🏠 Home</a>
            <a href="daftar.php">📝 Daftar</a>
            <a href="pengurusan.php">⚙️ Pengurusan</a>
            <a href="cetak_hasil.php">🖨️ Cetak Hasil</a>
        </div>
    </div>

    <!-- <div class="tabs">
        <button class="tab active">Section 1</button>
        <button class="tab">Section 2</button>
    </div> -->

    <div class="card">
        <h3><?php echo $edit_mode ? "Edit Data Pengurusan" : "Input Data Pengurusan"; ?></h3>

        <form method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label>No. Daftar</label>
                    <input type="text" name="no_daftar" id="no_daftar"
                           value="<?php echo $edit_mode ? $edit_data['no_daftar'] : ''; ?>" 
                           <?php echo $edit_mode ? 'readonly' : 'onkeyup="autoFillNama()" onchange="autoFillNama()"'; ?> 
                           required>
                </div>

                <div class="form-group">
                    <label>Nama Pemohon</label>
                    <input type="text" name="nama_pemohon" id="nama_pemohon"
                           value="<?php echo $edit_mode ? $edit_data['nama_pemohon'] : ''; ?>" 
                           readonly style="background: #f5f5f5;">
                </div>

                <div class="form-group">
                    <label>Hari Datang</label>
                    <input type="text" name="hari_datang" 
                           value="<?php echo $edit_mode ? $edit_data['hari_datang'] : ''; ?>" 
                           placeholder="Contoh: Senin" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Datang</label>
                    <input type="date" name="tanggal_datang" 
                           value="<?php echo $edit_mode ? $edit_data['tanggal_datang'] : ''; ?>" 
                           required>
                </div>

                <div class="form-group full-width">
                    <label>Berkas yang Diserahkan</label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="berkas_akte" id="akte"
                                   <?php echo ($edit_mode && $edit_data['berkas_akte']) ? 'checked' : ''; ?>>
                            <label for="akte">Akte Kelahiran</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="berkas_ijazah" id="ijazah"
                                   <?php echo ($edit_mode && $edit_data['berkas_ijazah']) ? 'checked' : ''; ?>>
                            <label for="ijazah">Ijazah</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="berkas_kk" id="kk"
                                   <?php echo ($edit_mode && $edit_data['berkas_kk']) ? 'checked' : ''; ?>>
                            <label for="kk">Kartu Keluarga (KK)</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Pengambilan</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" name="pengambilan" id="sendiri" value="sendiri"
                                   <?php echo ($edit_mode && $edit_data['pengambilan'] == 'sendiri') ? 'checked' : (!$edit_mode ? 'checked' : ''); ?>>
                            <label for="sendiri">Sendiri</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="pengambilan" id="kuasa" value="kuasa"
                                   <?php echo ($edit_mode && $edit_data['pengambilan'] == 'kuasa') ? 'checked' : ''; ?>>
                            <label for="kuasa">Kuasa</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Tambahkan keterangan jika ada"><?php echo $edit_mode ? $edit_data['keterangan'] : ''; ?></textarea>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <?php if ($edit_mode) { ?>
                    <button type="submit" name="update" class="btn">✓ Update</button>
                    <a href="pengurusan.php" class="btn">✕ Batal</a>
                <?php } else { ?>
                    <button type="submit" name="simpan" class="btn">💾 Simpan</button>
                <?php } ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Data Pemohon</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama Pemohon</th>
                    <th>Pengambilan</th>
                    <th>Akte</th>
                    <th>Ijazah</th>
                    <th>KK</th>
                    <th>Keterangan</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $row['no_daftar']; ?></td>
                        <td><?php echo $row['nama_pemohon']; ?></td>
                        <td><?php echo ucfirst($row['pengambilan']); ?></td>
                        <td><?php echo $row['berkas_akte'] ? '<span class="check-icon">✓</span>' : '-'; ?></td>
                        <td><?php echo $row['berkas_ijazah'] ? '<span class="check-icon">✓</span>' : '-'; ?></td>
                        <td><?php echo $row['berkas_kk'] ? '<span class="check-icon">✓</span>' : '-'; ?></td>
                        <td><?php echo $row['keterangan'] ? $row['keterangan'] : '-'; ?></td>
                        <td class="action-links">
                            <a href="pengurusan.php?edit=<?php echo $row['no_daftar']; ?>">✏️ Edit</a>
                            <a href="pengurusan.php?hapus=<?php echo $row['no_daftar']; ?>" 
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