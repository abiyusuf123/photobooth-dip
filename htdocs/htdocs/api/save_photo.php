<?php

date_default_timezone_set('Asia/Jakarta');

header("Content-Type: application/json; charset=UTF-8");

// ========================================
// 1. KONEKSI DATABASE
// ========================================

require_once __DIR__ . "/../config/database.php";

// ========================================
// 2. MENERIMA DATA DARI FRONTEND
// ========================================

$input = json_decode(
    file_get_contents("php://input"),
    true
);

if (!isset($input["image"])) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Foto tidak ditemukan."
    ]);

    exit;
}

// ========================================
// 3. VALIDASI EMAIL TUJUAN
// ========================================

$recipientEmail = trim($input["recipient_email"] ?? "");

if (empty($recipientEmail) || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Masukkan alamat email tujuan yang valid."
    ]);
    exit;
}

// ========================================
// 4. VALIDASI FORMAT FOTO
// ========================================

$image = $input["image"];

if (!preg_match('/^data:image\/png;base64,/i', $image)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Format foto harus PNG."
    ]);

    exit;
}

// Menghapus header base64
$image = substr(
    $image,
    strpos($image, ",") + 1
);

// Decode gambar
$imageData = base64_decode($image, true);

if ($imageData === false) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Data foto tidak valid."
    ]);

    exit;
}

// Maksimal ukuran foto 5 MB
if (strlen($imageData) > 5 * 1024 * 1024) {
    http_response_code(413);

    echo json_encode([
        "success" => false,
        "message" => "Ukuran foto terlalu besar."
    ]);

    exit;
}

// Validasi gambar
if (getimagesizefromstring($imageData) === false) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "File bukan gambar valid."
    ]);

    exit;
}

// ========================================
// 5. MENYIMPAN FOTO KE FOLDER UPLOADS
// ========================================

$uploadDir = dirname(__DIR__) . "/uploads/";

// Membuat folder jika belum ada
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Nama file unik
$filename = bin2hex(random_bytes(16)) . ".png";

$filePath = $uploadDir . $filename;

// Menyimpan gambar
if (file_put_contents($filePath, $imageData) === false) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Gagal menyimpan foto."
    ]);

    exit;
}

// ========================================
// 6. MENYIMPAN DATA KE MYSQL
// ========================================

try {

    $stmt = $pdo->prepare(
        "INSERT INTO photos (filename) VALUES (?)"
    );

    $stmt->execute([$filename]);

    // Mengambil ID foto
    $photoId = $pdo->lastInsertId();

} catch (PDOException $e) {

    // Hapus foto jika database gagal
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Gagal menyimpan data ke database."
    ]);

    exit;
}

// ========================================
// 7. MENGIRIM DATA KE WEBHOOK N8N
// ========================================

// Gunakan Production Webhook Cloudflare
$n8nWebhook = "https://supporting-gospel-tan-valuation.trycloudflare.com/webhook/e62b5e79-9e01-412a-aa9e-8d0c8ba9ff92";

$imageUrl = "https://photoboothabi.great-site.net/uploads/" . rawurlencode($filename);

$payload = [
    "event" => "photo_saved",
    "photo_id" => $photoId,
    "filename" => $filename,
    "recipient_email" => $recipientEmail,
    "image_url" => $imageUrl,
    "created_at" => date("Y-m-d H:i:s")
];

// Status awal pengiriman
$n8nSent = false;

// Mengirim data ke n8n menggunakan cURL
if (function_exists("curl_init")) {

    $ch = curl_init($n8nWebhook);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        json_encode($payload)
    );

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Timeout
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    // Verifikasi SSL
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    // Eksekusi request
    $n8nResponse = curl_exec($ch);

    $n8nStatus = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);

    $n8nSent = (
        $n8nResponse !== false &&
        $n8nStatus >= 200 &&
        $n8nStatus < 300
    );
}

// ========================================
// 8. RESPON KE FRONTEND
// ========================================

echo json_encode([
    "success" => true,
    "message" => "Foto berhasil disimpan!",
    "photo_id" => $photoId,
    "filename" => $filename,
    "recipient_email" => $recipientEmail,
    "n8n_sent" => $n8nSent
]);

?>