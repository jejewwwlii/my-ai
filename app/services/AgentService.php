<?php

require_once __DIR__ . "/LLMService.php";
require_once __DIR__ . "/ElasticService.php";
require_once __DIR__ . "/../models/UpsModel.php";

class AgentService
{
    private $llm;
    private $sessionNim;

    public function __construct()
    {
        $this->llm = new LLMService();
    }

    // run untuk openrouter chat/completions + tools
    public function run($userMessage, $sessionUserId = null)
    {
        $this->sessionNim = $sessionUserId;

        if (!$this->llm->isConfigured()) {
            return [
                "ok" => false,
                "answer" => "AI belum dikonfigurasi. Isi app/config/openai.local.php (api_key) atau set ENV OPENAI_API_KEY pada server.",
            ];
        }

        $tools = $this->buildTools();

        $today = date('Y-m-d');

        $systemText = "Kamu adalah UKRIDA AI untuk website UPS.

GAYA JAWABAN (WAJIB):
- Gunakan bahasa Indonesia yang sopan, formal, bahasa baku, mudah dipahami orang awam. Jangan gunakan bahasa gaul, slang, atau campur bahasa Inggris.
- Jangan tampilkan singkatan teknis tanpa penjelasan. Jika ada kode:
  WJ = Ibadah Wajib, PM = Ibadah PM, SV = Ibadah Sivitas.
- Jika data tidak tersedia, jelaskan dengan jelas dan berikan langkah berikutnya.
- Jangan membahas istilah 'tool', 'schema', 'database', atau hal teknis internal.

Info waktu server:
- Tanggal hari ini: {$today}

Aturan wajib:
1) Jangan mengarang data. Jika butuh data dari sistem, panggil tools yang tersedia.
2) Jika pertanyaan bersifat FAQ/umum, coba tool search_kb.
3) Jika user tanya status presensi/rekap ibadah, gunakan tools presensi/ibadah.
4) Output WAJIB berupa teks polos (plain text).
5) Jangan gunakan Markdown dan special characters (**, ##, dll). Jawaban harus langsung ke poin, tanpa basa-basi.
6) Untuk tanggal WAJIB menggunakan format DD-MM-YYYY (contoh: 17 Februari 2024).
7) Jika tidak tau jawabannya, cukup bilang Maaf informasi yang diminta tidak tersedia.";

        $userText = $this->decorateUserMessage($userMessage, $sessionUserId);

        // chat/completions format
        $messages = [
            ["role" => "system", "content" => $systemText],
            ["role" => "user", "content" => $userText],
        ];

        // maksimal 3 putaran tool calling
        for ($i = 0; $i < 3; $i++) {

            $resp = $this->llm->createResponse([
                "messages" => $messages,
                "tools" => $tools,
                "tool_choice" => "auto",
                "max_tokens" => 800,
                "provider" => [
                    "require_parameters" => true,
                    "ignore" => ["stepfun"]
                ]
            ]);

            if (!is_array($resp) || isset($resp["error"])) {
                return [
                    "ok" => false,
                    "answer" => "Maaf, AI sedang error. Coba lagi.",
                    "debug" => [
                        "resp" => $resp,
                        "provider" => $this->llm->getProvider(),
                        "model" => $this->llm->getModel()
                    ]
                ];
            }

            $msg = $resp["choices"][0]["message"] ?? null;
            if (!$msg) {
                return [
                    "ok" => false,
                    "answer" => "Maaf, AI tidak merespons.",
                    "debug" => [
                        "resp" => $resp,
                        "provider" => $this->llm->getProvider(),
                        "model" => $this->llm->getModel()
                    ]
                ];
            }

            $toolCalls = $msg["tool_calls"] ?? [];

            // Kalau tidak ada tool_calls, ambil jawaban text biasa
            if (empty($toolCalls)) {
                $text = trim((string)($msg["content"] ?? ""));
                if ($text === "") {
                    return [
                        "ok" => false,
                        "answer" => "AI mengembalikan jawaban kosong. Coba ulangi, atau kirim debug ini ke developer.",
                        "debug" => $resp
                    ];
                }
                return ["ok" => true, "answer" => $text];
            }

            // Simpan pesan assistant yang berisi tool_calls (harus dimasukkan ke history)
            $messages[] = $msg;

            // Eksekusi semua tool_calls
            foreach ($toolCalls as $call) {
                $toolCallId = $call["id"] ?? null;
                $fn = $call["function"] ?? [];
                $name = $fn["name"] ?? "";
                $argsJson = $fn["arguments"] ?? "{}";

                $args = json_decode($argsJson, true);
                if (!is_array($args)) $args = [];

                $result = $this->executeTool($name, $args);

                // Kirim hasil tool sebagai role=tool
                $messages[] = [
                    "role" => "tool",
                    "tool_call_id" => $toolCallId,
                    "content" => json_encode($result, JSON_UNESCAPED_UNICODE),
                ];
            }
        }

        return [
            "ok" => true,
            "answer" => "Maaf, saya belum bisa menyelesaikan permintaan itu. Coba perjelas pertanyaannya ya."
        ];
    }

    private function buildTools()
    {
        // IMPORTANT:
        // Provider kamu memaksa: "required" harus ADA dan harus mencantumkan semua key di "properties".
        return [
            [
                "type" => "function",
                "function" => [
                    "name" => "search_kb",
                    "description" => "Cari jawaban dari knowledge base (Elasticsearch).",
                    "parameters" => [
                        "type" => "object",
                        "properties" => [
                            "query" => ["type" => "string"],
                            "top_k" => ["type" => "integer", "minimum" => 1, "maximum" => 5],
                        ],
                        "required" => ["query", "top_k"],
                        "additionalProperties" => false,
                    ],
                ],
            ],
            [
                "type" => "function",
                "function" => [
                    "name" => "get_event_today",
                    "description" => "Ambil event/jadwal ibadah yang aktif hari ini (jika ada).",
                    "parameters" => [
                        "type" => "object",
                        "properties" => new stdClass(),
                        "required" => [],
                        "additionalProperties" => false,
                    ],
                ],
            ],
            [
                "type" => "function",
                "function" => [
                    "name" => "get_jadwal_range",
                    "description" => "Ambil jadwal ibadah/kegiatan dalam rentang tanggal.",
                    "parameters" => [
                        "type" => "object",
                        "properties" => [
                            "date_from" => ["type" => "string", "description" => "YYYY-MM-DD"],
                            "date_to" => ["type" => "string", "description" => "YYYY-MM-DD"],
                            "kode_jenis_ibadah" => ["type" => "string", "description" => "Contoh: WJ / PM / SV (opsional)"],
                        ],
                        "required" => ["date_from", "date_to", "kode_jenis_ibadah"],
                        "additionalProperties" => false,
                    ],
                ],
            ],
            [
                "type" => "function",
                "function" => [
                    "name" => "get_presensi_status",
                    "description" => "Cek apakah presensi user sudah tercatat pada tanggal tertentu (default: hari ini).",
                    "parameters" => [
                        "type" => "object",
                        "properties" => [
                            "nim" => ["type" => "string", "description" => "NIM (opsional jika sudah login)"],
                            "date" => ["type" => "string", "description" => "YYYY-MM-DD (opsional, default hari ini)"],
                            "use_last" => ["type" => "boolean", "description" => "Jika true, ambil presensi terakhir"],
                        ],
                        "required" => ["nim", "date", "use_last"],
                        "additionalProperties" => false,
                    ],
                ],
            ],
            [
                "type" => "function",
                "function" => [
                    "name" => "get_ibadah_counts",
                    "description" => "Ambil jumlah ibadah approved (WJ/PM/SV) dan total + target kelulusan.",
                    "parameters" => [
                        "type" => "object",
                        "properties" => [
                            "nim" => ["type" => "string", "description" => "NIM (opsional jika sudah login)"],
                        ],
                        "required" => ["nim"],
                        "additionalProperties" => false,
                    ],
                ],
            ],
            [
                "type" => "function",
                "function" => [
                    "name" => "get_framework_data",
                    "description" => "Ambil seluruh isi semua tabel database (schema default).",
                    "parameters" => [
                        "type" => "object",
                        "properties" => [
                            "schema" => ["type" => "string", "description" => "Nama database (optional)"],
                        ],
                        "required" => ["schema"],
                        "additionalProperties" => false,
                    ],
                ],
            ],
        ];
    }

    private function executeTool($name, array $args)
    {
        if ($name === "get_framework_data") {
            require_once __DIR__ . "/../models/FrameworkModel.php";
            $fm = new FrameworkModel();

            $schema = $args["schema"] ?? null;
            if ($schema === "") $schema = null;

            return ["data" => $fm->getAllData($schema)];
        }

        if ($name === "search_kb") {
            $elastic = new ElasticService();

            $q = $args["query"] ?? "";
            $topK = (int)($args["top_k"] ?? 3);
            if ($topK < 1) $topK = 1;
            if ($topK > 5) $topK = 5;

            $queryBody = [
                "size" => $topK,
                "query" => [
                    "multi_match" => [
                        "query" => $q,
                        "fields" => ["problem^3", "solution", "category", "title^2", "content"],
                        "fuzziness" => "AUTO"
                    ]
                ]
            ];

            $res = $elastic->search("knowledge_index", $queryBody);
            $hits = $res["hits"]["hits"] ?? [];

            return [
                "hits" => array_map(function ($h) {
                    return [
                        "score" => $h["_score"] ?? 0,
                        "source" => $h["_source"] ?? []
                    ];
                }, $hits)
            ];
        }

        if ($name === "get_event_today") {
            $m = new UpsModel();
            return ["event" => $m->getEventAktifHariIni()];
        }

        if ($name === "get_jadwal_range") {
            $m = new UpsModel();

            $from = $args["date_from"] ?? null;
            $to = $args["date_to"] ?? null;

            $kode = $args["kode_jenis_ibadah"] ?? null;
            if ($kode === "") $kode = null;

            if (!$from || !$to) {
                return ["error" => "Mohon tuliskan rentang tanggal."];
            }

            return [
                "rows" => $m->getJadwalRange($from, $to, $kode)
            ];
        }

        if ($name === "get_presensi_status") {
            $m = new UpsModel();

            $nim = $args["nim"] ?? null;
            if (!$nim) $nim = $this->sessionNim;
            if (!$nim) return ["error" => "NIM tidak ditemukan. Pastikan sudah login atau sebutkan NIM."];

            $useLast = !empty($args["use_last"]);
            if ($useLast) {
                return ["last" => $m->getLastPresensiByNim($nim)];
            }

            $date = $args["date"] ?? null;
            if (!$date) $date = date("Y-m-d");

            return ["status" => $m->getPresensiStatusByNimAndDate($nim, $date)];
        }

        if ($name === "get_ibadah_counts") {
            $m = new UpsModel();

            $nim = $args["nim"] ?? null;
            if (!$nim) $nim = $this->sessionNim;
            if (!$nim) return ["error" => "NIM tidak ditemukan. Pastikan sudah login atau sebutkan NIM."];

            return ["counts" => $m->getIbadahCounts($nim)];
        }

        return ["error" => "Unknown tool: " . $name];
    }

    private function decorateUserMessage($msg, $sessionUserId)
    {
        if ($sessionUserId) {
            return "USER_ID=" . $sessionUserId . "\nPertanyaan: " . $msg;
        }
        return $msg;
    }
}