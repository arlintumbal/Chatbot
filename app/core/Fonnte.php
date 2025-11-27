<?php
class FonnteAPI {
    private $token;

    public function __construct() {
        // Ambil token dari .env
        $this->token = getenv('FONNTE_TOKEN') ?: 'ewRuhV8jWqDKTPaBe5ge';
    }

    public function sendMessage($target, $message) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: " . $this->token,
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode([
                "target" => $target,
                "message" => $message
            ])
        ]);

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            return ['status' => 'error', 'message' => curl_error($curl)];
        }

        curl_close($curl);
        return json_decode($response, true);
    }
}
