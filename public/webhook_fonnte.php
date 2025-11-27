<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/init.php';
header('Content-Type: application/json');

// fungsi kirim fonnte
function sendFonnte($from_number, $reply_msg) {
    // === 9. Kirim balasan otomatis ke WhatsApp lewat Fonnte ===
    $fonnteToken = 'bG1F5A821Gwg981DVGvR';
    
    $ch = curl_init('https://api.fonnte.com/send');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Authorization: ' . $fonnteToken],
        CURLOPT_POSTFIELDS => [
            'target' => $from_number,
            'message' => $reply_msg
        ]
    ]);
    curl_exec($ch);
    curl_close($ch);
}

// === 1. GET request untuk test koneksi ===
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['status' => 'Webhook active']);
    exit;
}

// === 2. Hanya izinkan POST ===
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// === 3. Ambil payload dari Fonnte ===
$payload = file_get_contents('php://input');
file_put_contents(__DIR__ . '/../fonnte_payload.log', date('Y-m-d H:i:s') . " - " . $payload . "\n", FILE_APPEND);

$data = json_decode($payload, true);

if (!$data || !isset($data['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing payload']);
    exit;
}

$from = $data['sender'] ?? $data['from'] ?? '';
$message = trim($data['message'] ?? '');

if ($message === '') {
    echo json_encode(['error' => 'Empty message']);
    exit;
}

// === 4. Simpan pesan asli ke tabel chat_log ===
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->prepare("INSERT INTO chat_log (pesan_asli, hasil_parsing, id_pasien) VALUES (?, ?, ?)");
    $stmt->execute([$message, json_encode($data, JSON_UNESCAPED_UNICODE), null]);
} catch (PDOException $e) {
    error_log("DB error (chat_log): " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error while logging message']);
    exit;
}

// Prompt untuk pertanyaan tentang cara mengirim laporan
if (stripos($message, 'bagaimana cara mengirim laporan') !== false || stripos($message, 'laporan pasien') !== false) {
    $reply = "*Cara Mengirim Laporan Pasien*\n\n"
           . "Hallo, untuk mengirim laporan pasien, Anda hanya perlu mencantumkan informasi berikut:\n\n"
           . "1. Nama Pasien\n"
           . "2. Jenis Kelamin\n"
           . "3. Umur\n"
           . "4. Keluhan\n\n"
           . "Contoh format laporan:\n"
           . "Nama Pasien: Fiktor Lobbu\n"
           . "Jenis Kelamin: Laki-laki\n"
           . "Umur: 22\n"
           . "Keluhan: Demam tinggi dan pusing\n\n"
           . "Apakah Anda masih memiliki pertanyaan atau ingin mengirim laporan pasien?";
    sendFonnte($from, $reply);
    exit;  // Keluar setelah memberikan balasan
}

// Balasan jika pesan berisi ucapan terima kasih
else if (stripos($message, 'terimakasih') !== false) {
    $reply = "Terima kasih semoga membantu! Jika ada pertanyaan lagi mengenai UGD, saya siap membantu Anda.";
    sendFonnte($from, $reply);
    exit;  // Keluar setelah memberikan balasan
}

// === 5. Kirim ke Gemini untuk ekstraksi informasi + analisa triase ===
$apiKey = 'AIzaSyAas9az_I19hNT8uJKatomE_4o2QSrXRSs';
$endpoint = "https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent?key={$apiKey}";

$geminiPayload = [
    "contents" => [[
        "parts" => [[
            "text" => "Kamu adalah asisten medis IGD. Analisis pesan berikut yang dikirim tenaga kesehatan:\n\n\"$message\"\n\n" . 
                "Tugasmu adalah mengekstrak informasi pasien dan menentukan tingkat kegawatdaruratan (triase IGD).\n" . 
                "Klasifikasi triase:\n" .
                "- MERAH: kondisi sangat gawat, butuh tindakan segera (contoh: tidak sadar, sesak berat, pendarahan hebat, henti napas, syok).\n" .
                "- KUNING: cedera sedang, masih sadar tapi butuh perawatan (contoh: patah tulang, luka dalam, demam tinggi).\n" .
                "- HIJAU: luka ringan atau kondisi stabil (contoh: flu, batuk, luka kecil, pusing ringan).\n" .
                "- HITAM: sudah meninggal atau tidak ada tanda kehidupan.\n\n" . 
                "Gunakan pemahaman medis dasar dan konteks bahasa Indonesia/Manado sehari-hari (contoh: 'nda sadar diri' = tidak sadar).\n" .
                "Jawab hanya dengan JSON valid:\n" . 
                "{\"nama_pasien\":\"...\",\"jenis_kelamin\":\"...\",\"umur\":0,\"keluhan\":\"...\",\"kondisi\":\"...\"}"
        ]]
    ]]
];

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($geminiPayload)
]);
$response = curl_exec($ch);
curl_close($ch);

// === 6. Log respons mentah ===
file_put_contents(
    __DIR__ . '/../gemini_result.log',
    date('Y-m-d H:i:s') . " - RAW RESPONSE: " . $response . "\n",
    FILE_APPEND
);

// === 7. Ambil dan bersihkan hasil dari Gemini ===
$parsed = json_decode($response, true);
$hasilText = $parsed['candidates'][0]['content']['parts'][0]['text'] ?? '';

file_put_contents(
    __DIR__ . '/../gemini_result.log',
    date('Y-m-d H:i:s') . " - PARSED TEXT: " . $hasilText . "\n",
    FILE_APPEND
);

$cleanText = trim(preg_replace(['/^```json\s*/i', '/```$/'], '', $hasilText));
$decoded = json_decode($cleanText, true);

file_put_contents(
    __DIR__ . '/../gemini_result.log',
    date('Y-m-d H:i:s') . " - CLEANED JSON: " . print_r($decoded, true) . "\n",
    FILE_APPEND
);

if (empty($decoded['nama_pasien']) || empty($decoded['umur']) || empty($decoded['jenis_kelamin']) || empty($decoded['keluhan'])) {
    // kirim fonnte
    $reply = "*Laporan Nakes di RS Advent Manado 2025*\n\n Mohon maaf, data tidak lengkap. Mohon kirim ulang dengan informasi yang benar. Tolong masukan nama pasien, umur, jenis kelamin dan keluhan dari pasien. Thank you :)";
    sendFonnte($from, $reply);
    exit;
}

if (!$decoded || !isset($decoded['nama_pasien'])) {
    //echo "Data tidak lengkap. Mohon kirim ulang dengan informasi yang benar.";
    // selanjutnya buat error log
    error_log("Gagal parsing Gemini: " . $cleanText);
    echo json_encode(['error' => 'Failed to parse Gemini response']);
    exit;
}

// === 8. Simpan hasil parsing ke tabel laporan_masuk ===
try {
    $stmt = $pdo->prepare("
        INSERT INTO laporan_masuk 
        (nama_pasien, jenis_kelamin, umur, keluhan, kondisi, sender, status)
        VALUES (:nama, :jk, :umur, :keluhan, :kondisi, :sender, 'Pending')
    ");
    $stmt->execute([
        ':nama'     => $decoded['nama_pasien'] ?? 'Tidak diketahui',
        ':jk'       => $decoded['jenis_kelamin'] ?? '-',
        ':umur'     => $decoded['umur'] ?? 0,
        ':keluhan'  => $decoded['keluhan'] ?? 'Tidak ada',
        ':kondisi'  => strtolower($decoded['kondisi'] ?? 'hijau'),
        ':sender'   => $from ?? ''
    ]);
} catch (Exception $e) {
    error_log("DB error (laporan_masuk): " . $e->getMessage());
    echo json_encode(['error' => 'Database error saat simpan laporan']);
    exit;
}

// === 9. Kirim balasan otomatis ke WhatsApp lewat Fonnte ===
$reply = "*Laporan pasien diterima oleh RS Advent Manado 2025*\n\n"
    . "Nama: {$decoded['nama_pasien']}\n"
    . "Jenis Kelamin: {$decoded['jenis_kelamin']}\n"
    . "umur: {$decoded['umur']} tahun\n"
    . "Keluhan: {$decoded['keluhan']}\n"
    . "*Tingkat Triase: " . strtoupper($decoded['kondisi']) . "*\n\n"
    . "Terima kasih. Tim medis akan segera menindaklanjuti laporan ini.";

// kirim fonnte
sendFonnte($from, $reply);

// === 10. Respon akhir ke Fonnte ===
echo json_encode([
    'status' => 'ok',
    'message' => 'Processed successfully',
    'parsed' => $decoded
]);
