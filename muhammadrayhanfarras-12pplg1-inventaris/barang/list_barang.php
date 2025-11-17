<?php
include '../config/db.php'; 
include '../partials/header.php'; 


$search_query = $_GET['search'] ?? '';
$filter_kategori = $_GET['kategori'] ?? ''; 
$messages = [];


try {
    $stmt_kategori = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
    $kategori_list = $stmt_kategori->fetchAll();
} catch (PDOException $e) {
    die("Error mengambil data kategori: " . $e->getMessage());
}


$sql = "SELECT 
            b.id_barang, b.nama_barang, b.jumlah_stok, b.harga_barang, b.tanggal_masuk,
            k.nama_kategori
        FROM 
            barang b
        JOIN 
            kategori k ON b.id_kategori = k.id_kategori
        WHERE 
            1=1"; 

$params = [];


if (!empty($search_query)) {
    $sql .= " AND b.nama_barang LIKE :search_query";
    
    $params[':search_query'] = '%' . $search_query . '%'; 
}


if (!empty($filter_kategori)) {
    $sql .= " AND b.id_kategori = :filter_kategori";
    $params[':filter_kategori'] = $filter_kategori;
}


$sql .= " ORDER BY b.id_barang DESC";


try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $barang_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $messages[] = ['type' => 'danger', 'text' => "Gagal mengambil data barang: " . $e->getMessage()];
}


if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success_add') {
        $messages[] = ['type' => 'success', 'text' => 'Barang baru berhasil ditambahkan!'];
    } elseif ($_GET['status'] == 'success_update') {
        $messages[] = ['type' => 'success', 'text' => 'Data barang berhasil diperbarui!'];
    } elseif ($_GET['status'] == 'success_delete') {
        $messages[] = ['type' => 'warning', 'text' => 'Barang berhasil dihapus.'];
    } elseif (strpos($_GET['status'], 'error') !== false) {
        $messages[] = ['type' => 'danger', 'text' => 'Terjadi kesalahan. Silakan coba lagi.'];
    }
}
?>

<div class="container">
    <h2 class="mb-4">📦 Daftar Barang Inventaris</h2>

    <?php foreach ($messages as $msg): ?>
        <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($msg['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endforeach; ?>
    
    <div class="d-flex justify-content-end mb-3">
        <a href="add_barang.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Barang Baru
        </a>
    </div>

    <div class="card mb-4 p-3">
        <form method="GET" action="list_barang.php" class="row g-3 align-items-center">
            
            <div class="col-md-6">
                <label for="search" class="visually-hidden">Cari Barang</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Cari berdasarkan Nama Barang..." value="<?= htmlspecialchars($search_query) ?>">
            </div>

            <div class="col-md-4">
                <label for="kategori" class="visually-hidden">Filter Kategori</label>
                <select class="form-select" id="kategori" name="kategori">
                    <option value="">-- Semua Kategori --</option>
                    <?php foreach ($kategori_list as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>"
                                <?= $filter_kategori == $kategori['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kategori['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-grid gap-2">
                <button type="submit" class="btn btn-info text-white">Filter</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-body">
            <?php if (empty($barang_list)): ?>
                <div class="alert alert-info text-center" role="alert">
                    Tidak ada data barang yang ditemukan sesuai kriteria.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga (Rp)</th>
                                <th>Tgl Masuk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($barang_list as $barang): ?>
                                <tr>
                                    <td><?= htmlspecialchars($barang['id_barang']) ?></td>
                                    <td><?= htmlspecialchars($barang['nama_barang']) ?></td>
                                    <td><?= htmlspecialchars($barang['nama_kategori']) ?></td>
                                    <td><?= htmlspecialchars($barang['jumlah_stok']) ?></td>
                                    <td>Rp <?= number_format($barang['harga_barang'], 2, ',', '.') ?></td>
                                    <td><?= date('d-m-Y', strtotime($barang['tanggal_masuk'])) ?></td>
                                    <td>
                                        <a href="edit_barang.php?id=<?= $barang['id_barang'] ?>" 
                                           class="btn btn-warning btn-sm btn-action">Edit</a>
                                        <a href="delete_barang.php?id=<?= $barang['id_barang'] ?>" 
                                           class="btn btn-danger btn-sm btn-action"
                                           onclick="return confirmDelete('<?= htmlspecialchars($barang['nama_barang']) ?>')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 

include '../partials/footer.php'; 
?>