<?php
include '../config/db.php'; 


if (!isset($_POST['action']) && !isset($_GET['delete_id'])) {
    
    header('Location: list_kategori.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $action = $_POST['action'];
    $nama_kategori = trim($_POST['nama_kategori'] ?? '');
    $kategori_id = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : null;

    
    if (empty($nama_kategori)) {
        
        header('Location: list_kategori.php?status=error_empty');
        exit();
    }

    try {
        if ($action == 'add') {
            
            $sql = "INSERT INTO kategori (nama_kategori) VALUES (?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nama_kategori]);
            
            header('Location: list_kategori.php?status=success_add');
            
        } elseif ($action == 'edit' && $kategori_id) {
            
            $sql = "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nama_kategori, $kategori_id]);
            
            header('Location: list_kategori.php?status=success_update');
        }
        exit();

    } catch (PDOException $e) {
        
        if ($e->getCode() == '23000') { 
            header('Location: list_kategori.php?status=error_duplicate');
        } else {
            
            header('Location: list_kategori.php?status=error_db_save');
        }
        exit();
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
            header('Location: list_kategori.php?status=error_db_delete');
        }
        exit();
    }
}


header('Location: list_kategori.php?status=error_invalid_action');
exit();
?>