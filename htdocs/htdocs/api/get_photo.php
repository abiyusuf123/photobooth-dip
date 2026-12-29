
<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";

try {
    $stmt = $pdo->query(
        "SELECT id, filename, created_at
         FROM photos
         ORDER BY created_at DESC"
    );

    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "photos" => $photos
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Gagal mengambil data foto."
    ]);
}
?>
