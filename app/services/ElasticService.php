<?php

class ElasticService
{
    private $baseUrl = "http://localhost:9200";
    private $username = "elastic";
    private $password = "6H-GNk=5t*j8kejSssdl";

    public function index($index, $id, $data)
    {
        $ch = curl_init($this->baseUrl . "/$index/_doc/$id");

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_USERPWD, $this->username . ":" . $this->password);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $err = curl_error($ch);
            curl_close($ch);
            return ['error' => $err];
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 400) {
            return ['error' => 'HTTP ' . $httpCode, 'response' => $response];
        }

        $decoded = json_decode($response, true);
        return $decoded === null ? ['raw' => $response] : $decoded;
    }

    public function search($index, $queryBody)
    {
        $ch = curl_init($this->baseUrl . "/$index/_search");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($queryBody));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_USERPWD, $this->username . ":" . $this->password);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $err = curl_error($ch);
            curl_close($ch);
            return ['error' => $err];
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 400) {
            return ['error' => 'HTTP ' . $httpCode, 'response' => $response];
        }

        return json_decode($response, true);
    }
}