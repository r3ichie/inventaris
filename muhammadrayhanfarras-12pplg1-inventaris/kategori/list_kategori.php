<?php
include '../config/db.php'; 
include '../partials/header.php'; 

$errors = [];
$edit_data = ['id_kategori' => null, 'nama_kategori' => ''];
$action_mode = 'Tambah'; 




if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    try {
        $stmt_edit = $pdo->prepare("SELECT id_kategori, nama_kategori FROM kategori WHERE id_kategori = ?");
        $stmt_edit->execute([$edit_id]);
        $edit_data = $stmt_edit->fetch();
        
        if ($edit_data) {
            $action_mode = 'Edit';
        } else {
            header('Location: list_kategori.php?status=error_not_found');
            exit();
        }
    } catch (PDOException $e) {
        $errors['db'] = "Gagal mengambil data kategori untuk diedit.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $nama_kategori = trim($_POST['nama_kategori']);
    $kategori_id = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : null;
    
    
    if (empty($nama_kategori)) {
        $errors['nama_kategori'] = "Nama Kategori tidak boleh kosong.";
    }

    if (empty($errors)) {
        try {
            if ($_POST['action'] == 'add') {
                
                $sql = "INSERT INTO kategori (nama_kategori) VALUES (?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_kategori]);
                header('Location: list_kategori.php?status=success_add');
            } elseif ($_POST['action'] == 'edit' && $kategori_id) {
                
                $sql = "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_kategori, $kategori_id]);
                header('Location: list_kategori.php?status=success_update');
            }
            exit();
        } catch (PDOException $e) {
            
            if ($e->getCode() == '23000') { 
                $errors['db'] = "Nama kategori sudah ada. Mohon gunakan nama lain.";
            } else {
                $errors['db'] = "Gagal menyimpan kategori: " . $e->getMessage();
            }
        }
    }

    
    if (!empty($errors) && $_POST['action'] == 'edit') {
        $edit_data = ['id_kategori' => $kategori_id, 'nama_kategori' => $nama_kategori];
        $action_mode = 'Edit';
    } elseif (!empty($errors) && $_POST['action'] == 'add') {
        $edit_data['nama_kategori'] = $nama_kategori;
        $action_mode = 'Tambah';
    }
}


if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    try {
        $stmt_del = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt_del->execute([$delete_id]);
        
        if ($stmt_del->rowCount() > 0) {
            header('Location: list_kategori.php?status=success_delete');
        } else {
            header('Location: list_kategori.php?status=error_not_found');
        }
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { 
            header('Location: list_kategori.php?status=error_fk');
        } else {
            $errors['db'] = "Gagal menghapus kategori: " . $e->getMessage();
        }
    }
}


try {
    $stmt = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
    $kategori_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $errors['db'] = "Gagal mengambil daftar kategori: " . $e->getMessage();
}


$messages = [];
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success_add') {
        $messages[] = ['type' => 'success', 'text' => 'Kategori baru berhasil ditambahkan!'];
    } elseif ($_GET['status'] == 'success_update') {
        $messages[] = ['type' => 'success', 'text' => 'Kategori berhasil diperbarui!'];
    } elseif ($_GET['status'] == 'success_delete') {
        $messages[] = ['type' => 'warning', 'text' => 'Kategori berhasil dihapus.'];
    } elseif ($_GET['status'] == 'error_fk') {
        $messages[] = ['type' => 'danger', 'text' => 'Kategori ini tidak bisa dihapus karena masih digunakan oleh beberapa barang!'];
    } elseif (strpos($_GET['status'], 'error') !== false) {
        $messages[] = ['type' => 'danger', 'text' => 'Terjadi kesalahan. Silakan coba lagi.'];
    }
}
?>

<div class="container">
    <h2 class="mb-4">📋 Manajemen Kategori Barang</h2>

    <?php foreach ($messages as $msg): ?>
        <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($msg['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endforeach; ?>
    
    <?php if (isset($errors['db'])): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($errors['db']) ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-<?= $action_mode == 'Edit' ? 'warning text-dark' : 'primary text-white' ?>">
                    <h5><?= $action_mode ?> Kategori</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="list_kategori.php">
                        
                        <?php if ($action_mode == 'Edit'): ?>
                            <input type="hidden" name="id_kategori" value="<?= htmlspecialchars($edit_data['id_kategori']) ?>">
                            <input type="hidden" name="action" value="edit">
                        <?php else: ?>
                            <input type="hidden" name="action" value="add">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="nama_kategori" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control <?= isset($errors['nama_kategori']) ? 'is-invalid' : '' ?>" 
                                   id="nama_kategori" name="nama_kategori" 
                                   value="<?= htmlspecialchars($edit_data['nama_kategori'] ?? '') ?>" required>
                            <?php if (isset($errors['nama_kategori'])): ?>
                                <span class="error-message"><?= htmlspecialchars($errors['nama_kategori']) ?></span>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-<?= $action_mode == 'Edit' ? 'warning text-dark' : 'primary' ?> me-2">
                            <?= $action_mode ?>
                        </button>
                        <?php if ($action_mode == 'Edit'): ?>
                            <a href="list_kategori.php" class="btn btn-secondary">Batal Edit</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5>Daftar Kategori Tersedia (<?= count($kategori_list) ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($kategori_list)): ?>
                        <div class="alert alert-info text-center" role="alert">
                            Belum ada kategori yang ditambahkan.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Kategori</th>
                                        <th style="width: 150px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kategori_list as $kategori): ?>
                                        <tr <?= $kategori['id_kategori'] == $edit_data['id_kategori'] ? 'class="table-warning"' : '' ?>>
                                            <td><?= htmlspecialchars($kategori['id_kategori']) ?></td>
                                            <td><?= htmlspecialchars($kategori['nama_kategori']) ?></td>
                                            <td>
                                                <a href="list_kategori.php?edit_id=<?= $kategori['id_kategori'] ?>" 
                                                   class="btn btn-warning btn-sm btn-action">Edit</a>
                                                <a href="list_kategori.php?delete_id=<?= $kategori['id_kategori'] ?>" 
                                                   class="btn btn-danger btn-sm btn-action"
                                                   onclick="return confirmDelete('Kategori: <?= htmlspecialchars($kategori['nama_kategori']) ?>')">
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
    </div>
</div>

<?php 
include '../partials/footer.php'; 
?>