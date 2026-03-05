<?php

require_once __DIR__ . '/../../services/ElasticService.php';

class report {

    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            "status" => true,
            "message" => "Gunakan endpoint /submit"
        ]);
    }

    public function submit()
    {
        header('Content-Type: application/json; charset=utf-8');

        $report = isset($_POST['report']) ? trim($_POST['report']) : '';

        if ($report === '') {
            echo json_encode([
                "status" => false,
                "message" => "Report kosong"
            ]);
            return;
        }

        $elastic = new ElasticService();
        $allResults = [];

        // Query ke knowledge_index (problem, solution, category)
        $queryBody1 = [
            "size" => 3,
            "query" => [
                "multi_match" => [
                    "query" => $report,
                    "fields" => ["problem^3", "solution", "category"],
                    "fuzziness" => "AUTO"
                ]
            ]
        ];

        $result1 = $elastic->search("knowledge_index", $queryBody1);
        if (is_array($result1) && !isset($result1['error'])) {
            $hits1 = $result1['hits']['hits'] ?? [];
            foreach ($hits1 as $hit) {
                $allResults[] = [
                    'source' => 'knowledge_index',
                    'data' => $hit
                ];
            }
        }

        // Query ke laporan_kampus (title, content)
        $queryBody2 = [
            "size" => 3,
            "query" => [
                "multi_match" => [
                    "query" => $report,
                    "fields" => ["title^3", "content"],
                    "fuzziness" => "AUTO"
                ]
            ]
        ];

        $result2 = $elastic->search("laporan_kampus", $queryBody2);
        if (is_array($result2) && !isset($result2['error'])) {
            $hits2 = $result2['hits']['hits'] ?? [];
            foreach ($hits2 as $hit) {
                $allResults[] = [
                    'source' => 'laporan_kampus',
                    'data' => $hit
                ];
            }
        }

        // Jika tidak ada hasil dari kedua index
        if (count($allResults) === 0) {
            echo json_encode([
                "status" => true,
                "solution" => "Maaf, kami tidak menemukan jawaban yang sesuai. Laporan kamu sudah kami catat."
            ]);
            return;
        }

        // Sort berdasarkan score terbaik
        usort($allResults, function($a, $b) {
            $scoreA = $a['data']['_score'] ?? 0;
            $scoreB = $b['data']['_score'] ?? 0;
            return $scoreB <=> $scoreA;
        });

        // Return hasil terbaik
        $best = $allResults[0];
        $src = $best['data']['_source'] ?? [];
        $source = $best['source'];

        // Format jawaban sesuai dengan source
        $solution = '';
        $matched = '';

        if ($source === 'knowledge_index') {
            $solution = $src['solution'] ?? 'Solusi tidak tersedia.';
            $matched = $src['problem'] ?? '';
        } else if ($source === 'laporan_kampus') {
            $solution = $src['content'] ?? 'Konten tidak tersedia.';
            $matched = $src['title'] ?? '';
        }

        echo json_encode([
            "status"   => true,
            "solution" => $solution,
            "matched"  => $matched,
            "score"    => $best['data']['_score'] ?? 0,
            "source"   => $source
        ]);
    }
}