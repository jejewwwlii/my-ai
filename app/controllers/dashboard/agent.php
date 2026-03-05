<?php

require_once __DIR__ . '/../../services/AgentService.php';
require_once __DIR__ . '/../../services/LLMService.php';

class agent {

    public function ask()
    {
        header('Content-Type: application/json; charset=utf-8');

        $llm = new LLMService();
        if (!$llm->isConfigured()) {
            echo json_encode([
                "status" => false,
                "answer" => "AI belum dikonfigurasi. Isi app/config/openai.local.php (api_key) atau set ENV OPENAI_API_KEY.",
                "debug"  => null
            ]);
            return;
        }

        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        if ($message === '') {
            echo json_encode(["status"=>false, "message"=>"Pesan kosong"]);
            return;
        }
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Untuk UPS: session UkridaID biasanya = NIM
        $nim = $_SESSION['UkridaID'] ?? null;

        $svc = new AgentService();
        $res = $svc->run($message, $nim);

        echo json_encode([
            "status" => (bool)($res['ok'] ?? false),
            "answer" => $res['answer'] ?? 'Maaf, terjadi kendala.',
            // debug opsional saat pengembangan
            "debug"  => $res['debug'] ?? null
        ], JSON_UNESCAPED_UNICODE);
    }
}