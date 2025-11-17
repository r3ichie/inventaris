<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include 'config/db.php'; 
include 'partials/header.php'; 


$stats = [
    'total_barang' => 0,
    'total_kategori' => 0,
    'total_stok' => 0,
];

try {
    
    $stmt_barang = $pdo->query("SELECT COUNT(id_barang) AS total FROM barang");
    $stats['total_barang'] = $stmt_barang->fetchColumn();

    
    $stmt_kategori = $pdo->query("SELECT COUNT(id_kategori) AS total FROM kategori");
    $stats['total_kategori'] = $stmt_kategori->fetchColumn();

   
    $stmt_stok = $pdo->query("SELECT IFNULL(SUM(jumlah_stok), 0) AS total FROM barang"); 
    $stats['total_stok'] = $stmt_stok->fetchColumn(); 

} catch (PDOException $e) {
    
    $error_msg = "Gagal mengambil statistik: " . $e->getMessage();
}
?>

<div class="container">
    <h2 class="mb-4">👋 Selamat Datang di Sistem Inventaris Gudang</h2>

    <?php if (isset($error_msg)): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error_msg) ?>
        </div>
    <?php endif; ?>

    <div class="row mb-5">
        
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Jenis Barang</div>
                <div class="card-body">
                    <h1 class="card-title"><?= number_format($stats['total_barang']) ?></h1>
                    <p class="card-text">Jumlah produk unik yang terdaftar.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Kategori</div>
                <div class="card-body">
                    <h1 class="card-title"><?= number_format($stats['total_kategori']) ?></h1>
                    <p class="card-text">Jumlah kategori yang tersedia.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Total Stok Keseluruhan</div>
                <div class="card-body">
                    <h1 class="card-title"><?= number_format($stats['total_stok']) ?></h1>
                    <p class="card-text">Total unit fisik dari semua barang.</p>
                </div>
            </div>
        </div>

    </div>
    
    <h3 class="mb-3">Aksi Cepat</h3>
    <div class="row">
        
        <div class="col-md-6 mb-3">
            <a href="barang/list_barang.php" class="card text-decoration-none shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <h4 class="text-primary mb-0">Lihat Daftar Barang</h4>
                    <span style="font-size: 2rem;">👉</span>
                </div>
            </a>
        </div>

        <div class="col-md-6 mb-3">
            <a href="barang/add_barang.php" class="card text-decoration-none shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <h4 class="text-success mb-0">Tambah Barang Baru</h4>
                    <span style="font-size: 2rem;">➕</span>
                </div>
            </a>
        </div>

        <div class="col-md-6 mb-3">
            <a href="kategori/list_kategori.php" class="card text-decoration-none shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <h4 class="text-info mb-0">Kelola Kategori</h4>
                    <span style="font-size: 2rem;">🗂️</span>
                </div>
            </a>
        </div>
        
    </div>
</div>

<?php 
include 'partials/footer.php'; 
?>