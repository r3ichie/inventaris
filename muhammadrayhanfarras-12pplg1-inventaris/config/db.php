<?php
$host = 'localhost';        
$db   = 'muhammadrayhanfarras_12pplg1_inventaris'; 
$user = 'root';             
$pass = '';                 
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";


$options = [
    
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    
    PDO::ATTR_EMULATE_PREPARES   => false,
];


try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
} catch (\PDOException $e) {
     
     
     
     http_response_code(500); 
     echo "<h1>❌ Koneksi Database Gagal!</h1>";
     echo "<p>Pastikan server MySQL Anda berjalan dan kredensial (host, db, user, pass) di file <code>config/db.php</code> sudah benar.</p>";
     echo "<p>Detail Error: " . $e->getMessage() . "</p>";
     exit(); 
}


?>