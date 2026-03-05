<?php

class search {

    public function index()
    {
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

        if (!$keyword) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => false,
                "message" => "No keyword provided"
            ]);
            return;
        }

        // Query Elasticsearch
        $query = [
            "query" => [
                "multi_match" => [
                    "query"  => $keyword,
                    "fields" => ["title^2", "content"]
                ]
            ]
        ];

        // Inisialisasi CURL
        $ch = curl_init("http://localhost:9200/laporan_kampus/_search");

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($query));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        curl_setopt($ch, CURLOPT_USERPWD, "elastic:*h1wrXW5mgbZwkaPYE-q");

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => false,
                "error" => curl_error($ch)
            ]);
            curl_close($ch);
            return;
        }

        curl_close($ch);

        $data = json_decode($response, true);

        $results = [];

        if (isset($data['hits']['hits'])) {
            foreach ($data['hits']['hits'] as $hit) {
                $results[] = [
                    "title"   => $hit['_source']['title'] ?? '',
                    "content" => $hit['_source']['content'] ?? '',
                    "score"   => $hit['_score'] ?? 0
                ];
            }
        }

        header('Content-Type: application/json');
        echo json_encode([
            "status"  => true,
            "total"   => $data['hits']['total']['value'] ?? 0,
            "results" => $results
        ]);
    }
}