<?php
header('Content-Type: application/json');

// Baca data mentah dari Fonnte
$input = file_get_contents('php://input');
file_put_contents(__DIR__ . '/webhook_log.txt', $input . PHP_EOL, FILE_APPEND);

// Kirim respons sukses ke Fonnte
echo json_encode(['status' => 'received']);
