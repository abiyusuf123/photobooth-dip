
<?php

$host = "sql313.infinityfree.com";
$dbname = "if0_43372962_photobooth";
$username = "if0_43372962";
$password = "AfETJ2rUmKFtecg";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Koneksi database gagal.");
}

?>
