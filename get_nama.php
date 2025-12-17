<?php
// get_nama.php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['no_daftar'])) {
    $no_daftar = mysqli_real_escape_string($koneksi, $_GET['no_daftar']);
    
    $sql = "SELECT nama_pendaftar FROM pendaftaran WHERE no_daftar = '$no_daftar'";
    $result = mysqli_query($koneksi, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode([
            'success' => true,
            'nama_pendaftar' => $row['nama_pendaftar']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No. Daftar tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No. Daftar tidak disediakan'
    ]);
}
?>