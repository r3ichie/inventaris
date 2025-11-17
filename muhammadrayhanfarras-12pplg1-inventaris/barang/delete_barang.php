<?php

include '../config/db.php'; 


if (!isset($_GET['id']) || empty($_GET['id'])) {
    
    header('Location: list_barang.php?status=error_id_missing');
    exit();
}


$id_barang = (int)$_GET['id'];


try {
   
    $sql = "DELETE FROM barang WHERE id_barang = :id_barang";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_barang' => $id_barang]);

    
    if ($stmt->rowCount() > 0) {
       
        header('Location: list_barang.php?status=success_delete');
    } else {
       
        header('Location: list_barang.php?status=error_not_found');
    }
    
    exit();

} catch (PDOException $e) {
   
    $error_msg = urlencode("Gagal menghapus barang: " . $e->getMessage());
    header('Location: list_barang.php?status=error_db&message=' . $error_msg);
    exit();
}
?>