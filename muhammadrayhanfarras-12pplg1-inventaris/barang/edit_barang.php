<?php
include '../config/db.php'; 
include '../partials/header.php'; 


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: list_barang.php?status=error_id_missing');
    exit();
}

$id_barang = (int)$_GET['id'];
$errors = [];


try {
    $stmt_kategori = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
    $kategori_list = $stmt_kategori->fetchAll();
} catch (PDOException $e) {
    die("Error mengambil data kategori: " . $e->getMessage());
}


try {
    $stmt_barang = $pdo->prepare("SELECT * FROM barang WHERE id_barang = :id_barang");
    $stmt_barang->execute([':id_barang' => $id_barang]);
    $data = $stmt_barang->fetch();

    if (!$data) {
        
        header('Location: list_barang.php?status=error_not_found');
        exit();
    }
} catch (PDOException $e) {
    die("Error mengambil data barang: " . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $new_data = [
        'nama_barang' => trim($_POST['nama_barang']),
        'id_kategori' => (int)$_POST['id_kategori'],
        'jumlah_stok' => trim($_POST['jumlah_stok']),
        'harga_barang' => trim($_POST['harga_barang']),
        'tanggal_masuk' => trim($_POST['tanggal_masuk']),
        'id_barang' => $id_barang 
    ];

    
    if (empty($new_data['nama_barang'])) {
        $errors['nama_barang'] = "Nama Barang tidak boleh kosong.";
    }

    if (!filter_var($new_data['jumlah_stok'], FILTER_VALIDATE_INT) || $new_data['jumlah_stok'] < 0) {
        $errors['jumlah_stok'] = "Stok harus berupa angka bilangan bulat positif.";
    }

    if (!filter_var($new_data['harga_barang'], FILTER_VALIDATE_FLOAT) || $new_data['harga_barang'] < 0) {
        $errors['harga_barang'] = "Harga harus berupa angka dan tidak boleh negatif.";
    }

    if ($new_data['id_kategori'] <= 0) {
        $errors['id_kategori'] = "Kategori barang harus dipilih.";
    }
    
    $date_format = 'Y-m-d';
    if (!DateTime::createFromFormat($date_format, $new_data['tanggal_masuk'])) {
        $errors['tanggal_masuk'] = "Format tanggal tidak valid.";
    }
    
   
    if (!empty($errors)) {
        $data = $new_data;
    }

    
    if (empty($errors)) {
        try {
            $sql = "UPDATE barang SET 
                        nama_barang = :nama_barang, 
                        id_kategori = :id_kategori, 
                        jumlah_stok = :jumlah_stok, 
                        harga_barang = :harga_barang, 
                        tanggal_masuk = :tanggal_masuk 
                    WHERE 
                        id_barang = :id_barang";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nama_barang' => $new_data['nama_barang'],
                ':id_kategori' => $new_data['id_kategori'],
                ':jumlah_stok' => (int)$new_data['jumlah_stok'],
                ':harga_barang' => (float)$new_data['harga_barang'],
                ':tanggal_masuk' => $new_data['tanggal_masuk'],
                ':id_barang' => $new_data['id_barang']
            ]);

            
            header('Location: list_barang.php?status=success_update');
            exit();

        } catch (PDOException $e) {
            $errors['db'] = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <div class="card mx-auto" style="max-width: 700px;">
        <div class="card-header bg-warning text-dark">
            <h4>✏️ Edit Barang: <?= htmlspecialchars($data['nama_barang'] ?? 'Tidak Ditemukan') ?></h4>
        </div>
        <div class="card-body">
            
            <?php if (isset($errors['db'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($errors['db']) ?>
                </div>
            <?php endif; ?>

            <form id="form-barang" method="POST">
                
                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control <?= isset($errors['nama_barang']) ? 'is-invalid' : '' ?>" 
                           id="nama_barang" name="nama_barang" 
                           value="<?= htmlspecialchars($data['nama_barang']) ?>" required>
                    <?php if (isset($errors['nama_barang'])): ?>
                        <span class="error-message"><?= htmlspecialchars($errors['nama_barang']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="id_kategori" class="form-label">Kategori Barang</label>
                    <select class="form-select <?= isset($errors['id_kategori']) ? 'is-invalid' : '' ?>" 
                            id="id_kategori" name="id_kategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($kategori_list as $kategori): ?>
                            <option value="<?= $kategori['id_kategori'] ?>"
                                <?= $data['id_kategori'] == $kategori['id_kategori'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kategori['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['id_kategori'])): ?>
                        <span class="error-message"><?= htmlspecialchars($errors['id_kategori']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jumlah_stok" class="form-label">Jumlah Stok</label>
                        <input type="number" class="form-control <?= isset($errors['jumlah_stok']) ? 'is-invalid' : '' ?>" 
                               id="jumlah_stok" name="jumlah_stok" min="0" 
                               value="<?= htmlspecialchars($data['jumlah_stok']) ?>" required>
                        <?php if (isset($errors['jumlah_stok'])): ?>
                            <span class="error-message"><?= htmlspecialchars($errors['jumlah_stok']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="harga_barang" class="form-label">Harga Barang (Rp)</label>
                        <input type="text" class="form-control <?= isset($errors['harga_barang']) ? 'is-invalid' : '' ?>" 
                               id="harga_barang" name="harga_barang" 
                               value="<?= htmlspecialchars($data['harga_barang']) ?>" required>
                        <?php if (isset($errors['harga_barang'])): ?>
                            <span class="error-message"><?= htmlspecialchars($errors['harga_barang']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control <?= isset($errors['tanggal_masuk']) ? 'is-invalid' : '' ?>" 
                           id="tanggal_masuk" name="tanggal_masuk" 
                           value="<?= htmlspecialchars($data['tanggal_masuk']) ?>" required>
                    <?php if (isset($errors['tanggal_masuk'])): ?>
                        <span class="error-message"><?= htmlspecialchars($errors['tanggal_masuk']) ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-warning text-dark me-2">Perbarui Barang</button>
                <a href="list_barang.php" class="btn btn-secondary">Kembali ke Daftar</a>
            </form>
        </div>
    </div>
</div>

<?php 
include '../partials/footer.php'; 
?>