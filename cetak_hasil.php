<?php
// cetak_hasil.php
include 'config.php';

// =============================
// FUNGSI UNTUK CEK STATUS BERKAS
// =============================
function getStatusBerkas($akte, $ijazah, $kk) {
    $total = $akte + $ijazah + $kk;
    
    if ($total == 3) {
        return [
            'status' => 'Selesai',
            'badge_class' => 'badge-success',
            'icon' => '✓',
            'message' => 'Semua berkas lengkap. KTP siap dicetak.'
        ];
    } elseif ($total > 0 && $total < 3) {
        return [
            'status' => 'Validasi',
            'badge_class' => 'badge-warning',
            'icon' => '⚠',
            'message' => 'Berkas belum lengkap. Sedang dalam proses validasi.'
        ];
    } else {
        return [
            'status' => 'Pending',
            'badge_class' => 'badge-danger',
            'icon' => '✕',
            'message' => 'Tolong lampirkan berkas terkait.'
        ];
    }
}

// =============================
// AMBIL DATA DENGAN JOIN
// =============================
$query = "SELECT 
            p.no_daftar,
            p.nama_pendaftar,
            p.tgl_daftar,
            COALESCE(pg.hari_datang, '-') as hari_datang,
            COALESCE(pg.tanggal_datang, '-') as tanggal_datang,
            COALESCE(pg.berkas_akte, 0) as berkas_akte,
            COALESCE(pg.berkas_ijazah, 0) as berkas_ijazah,
            COALESCE(pg.berkas_kk, 0) as berkas_kk,
            COALESCE(pg.pengambilan, '-') as pengambilan,
            COALESCE(pg.keterangan, '-') as keterangan
          FROM pendaftaran p
          LEFT JOIN pengurusan pg ON p.no_daftar = pg.no_daftar
          ORDER BY p.tgl_daftar DESC";

$data = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Hasil KTP</title>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            border-radius: 12px;
            color: white;
            text-align: center;
        }

        .stat-card .number {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-card .label {
            font-size: 14px;
            opacity: 0.9;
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
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .data-table tbody tr:hover {
            background: #f8f9ff;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            color: #555;
            font-size: 14px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-warning {
            background: #fff3e0;
            color: #f57c00;
        }

        .badge-danger {
            background: #ffebee;
            color: #c62828;
        }

        .check-icon {
            color: #4caf50;
            font-size: 18px;
            font-weight: bold;
        }

        .cross-icon {
            color: #f44336;
            font-size: 18px;
        }

        .print-btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #667eea;
            color: white;
        }

        .detail-row {
            display: none;
            background: #f8f9ff;
        }

        .detail-row td {
            padding: 20px !important;
        }

        .detail-content {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail-item {
            display: flex;
            gap: 10px;
        }

        .detail-item strong {
            min-width: 150px;
            color: #667eea;
        }

        .toggle-detail {
            cursor: pointer;
            color: #667eea;
            font-weight: 600;
        }

        .toggle-detail:hover {
            text-decoration: underline;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .menu, .filter-section, .print-btn, .toggle-detail {
                display: none !important;
            }
            
            .header, .card {
                box-shadow: none !important;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .data-table {
                font-size: 12px;
            }

            .data-table th, 
            .data-table td {
                padding: 10px 8px;
            }

            .detail-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>
            Cetak Hasil Pengajuan KTP
            <small>Dinas Kependudukan dan Pencatatan Sipil Kota Tangerang</small>
        </h2>
        
        <div class="menu">
            <a href="index.php">🏠 Home</a>
            <a href="daftar.php">📝 Daftar</a>
            <a href="pengurusan.php">⚙️ Pengurusan</a>
            <a href="cetak_hasil.php">🖨️ Cetak Hasil</a>
        </div>
    </div>

    <?php
    // Hitung statistik
    mysqli_data_seek($data, 0);
    $total = mysqli_num_rows($data);
    $selesai = 0;
    $validasi = 0;
    $pending = 0;

    while ($row = mysqli_fetch_assoc($data)) {
        $status = getStatusBerkas($row['berkas_akte'], $row['berkas_ijazah'], $row['berkas_kk']);
        if ($status['status'] == 'Selesai') $selesai++;
        elseif ($status['status'] == 'Validasi') $validasi++;
        else $pending++;
    }
    mysqli_data_seek($data, 0);
    ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="number"><?php echo $total; ?></div>
            <div class="label">Total Pengajuan</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);">
            <div class="number"><?php echo $selesai; ?></div>
            <div class="label">Selesai</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);">
            <div class="number"><?php echo $validasi; ?></div>
            <div class="label">Validasi</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);">
            <div class="number"><?php echo $pending; ?></div>
            <div class="label">Pending</div>
        </div>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>Data Hasil Pengajuan KTP</h3>
            <button onclick="window.print()" class="print-btn">
                🖨️ Cetak Laporan
            </button>
        </div>

        <div class="filter-section">
            <button class="filter-btn active" onclick="filterData('all')">Semua</button>
            <button class="filter-btn" onclick="filterData('selesai')">Selesai</button>
            <button class="filter-btn" onclick="filterData('validasi')">Validasi</button>
            <button class="filter-btn" onclick="filterData('pending')">Pending</button>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama Pendaftar</th>
                    <th>Tgl. Daftar</th>
                    <th>Berkas</th>
                    <th>Status Proses</th>
                    <th>Keterangan</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($row = mysqli_fetch_assoc($data)) { 
                    $status = getStatusBerkas($row['berkas_akte'], $row['berkas_ijazah'], $row['berkas_kk']);
                ?>
                    <tr data-status="<?php echo strtolower($status['status']); ?>">
                        <td><?php echo $row['no_daftar']; ?></td>
                        <td><strong><?php echo $row['nama_pendaftar']; ?></strong></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tgl_daftar'])); ?></td>
                        <td>
                            <div style="display: flex; gap: 10px;">
                                <span title="Akte"><?php echo $row['berkas_akte'] ? '<span class="check-icon">✓</span>' : '<span class="cross-icon">✕</span>'; ?></span>
                                <span title="Ijazah"><?php echo $row['berkas_ijazah'] ? '<span class="check-icon">✓</span>' : '<span class="cross-icon">✕</span>'; ?></span>
                                <span title="KK"><?php echo $row['berkas_kk'] ? '<span class="check-icon">✓</span>' : '<span class="cross-icon">✕</span>'; ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?php echo $status['badge_class']; ?>">
                                <?php echo $status['icon']; ?> <?php echo $status['status']; ?>
                            </span>
                        </td>
                        <td style="font-size: 13px;"><?php echo $status['message']; ?></td>
                        <td>
                            <span class="toggle-detail" onclick="toggleDetail(<?php echo $no; ?>)">
                                📋 Lihat Detail
                            </span>
                        </td>
                    </tr>
                    <tr class="detail-row" id="detail-<?php echo $no; ?>">
                        <td colspan="7">
                            <div class="detail-content">
                                <div class="detail-item">
                                    <strong>No. Pendaftaran:</strong>
                                    <span><?php echo $row['no_daftar']; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Nama Lengkap:</strong>
                                    <span><?php echo $row['nama_pendaftar']; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Tanggal Daftar:</strong>
                                    <span><?php echo date('d F Y', strtotime($row['tgl_daftar'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Hari Datang:</strong>
                                    <span><?php echo $row['hari_datang']; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Tanggal Datang:</strong>
                                    <span><?php echo $row['tanggal_datang'] != '-' ? date('d F Y', strtotime($row['tanggal_datang'])) : '-'; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Metode Pengambilan:</strong>
                                    <span><?php echo ucfirst($row['pengambilan']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Akte Kelahiran:</strong>
                                    <span><?php echo $row['berkas_akte'] ? '✓ Sudah diserahkan' : '✕ Belum diserahkan'; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Ijazah:</strong>
                                    <span><?php echo $row['berkas_ijazah'] ? '✓ Sudah diserahkan' : '✕ Belum diserahkan'; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Kartu Keluarga:</strong>
                                    <span><?php echo $row['berkas_kk'] ? '✓ Sudah diserahkan' : '✕ Belum diserahkan'; ?></span>
                                </div>
                                <div class="detail-item">
                                    <strong>Status Proses:</strong>
                                    <span class="badge <?php echo $status['badge_class']; ?>">
                                        <?php echo $status['icon']; ?> <?php echo $status['status']; ?>
                                    </span>
                                </div>
                                <div class="detail-item" style="grid-column: 1 / -1;">
                                    <strong>Keterangan:</strong>
                                    <span><?php echo $row['keterangan']; ?></span>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php 
                    $no++;
                } 
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function toggleDetail(id) {
        const detailRow = document.getElementById('detail-' + id);
        if (detailRow.style.display === 'table-row') {
            detailRow.style.display = 'none';
        } else {
            detailRow.style.display = 'table-row';
        }
    }

    function filterData(status) {
        const rows = document.querySelectorAll('.data-table tbody tr:not(.detail-row)');
        const buttons = document.querySelectorAll('.filter-btn');
        
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = 'table-row';
            } else {
                if (row.dataset.status === status) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            }
            // Hide detail row when filtering
            const nextRow = row.nextElementSibling;
            if (nextRow && nextRow.classList.contains('detail-row')) {
                nextRow.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>