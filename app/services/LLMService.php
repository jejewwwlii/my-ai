<?php

class LLMService
{
    private $apiKey;
    // private $baseUrl = "https://openrouter.ai/api/v1/responses";    

    private $baseUrl = "https://openrouter.ai/api/v1/chat/completions";
    
    private $model;

    public function __construct()
    {
        // 1) coba dari ENV dulu
        $this->apiKey = getenv("OPENAI_API_KEY") ?: null;
        $this->model  = getenv("OPENAI_MODEL") ?: null;

        // 2) fallback dari file app/config/openai.local.php
        $cfgPath = __DIR__ . "/../config/openai.local.php";
        if ((!$this->apiKey || !$this->model) && file_exists($cfgPath)) {
            $cfg = require $cfgPath;
            if (!$this->apiKey && !empty($cfg["api_key"])) $this->apiKey = $cfg["api_key"];
            if (!$this->model  && !empty($cfg["model"]))   $this->model  = $cfg["model"];
        }

        if (!$this->model) $this->model = "gpt-4.1-mini";
    }

    public function createResponse(array $payload)
    {
        $payload["model"] = $payload["model"] ?? $this->model;

        if (!isset($payload["max_tokens"])) {
            $payload["max_tokens"] = 800; 
        }

        if (isset($payload["input"])) {
            $in = $payload["input"];
            if (is_array($in)) $payload["messages"] = $in;
            else $payload["prompt"] = $in;
            unset($payload["input"]);
        }

        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . '/llm-debug-' . time() . '.json';
        @file_put_contents($logFile, json_encode($payload, JSON_PRETTY_PRINT));

        $ch = curl_init($this->baseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->apiKey
        ]);

        // timeout biar gak ngegantung
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);

        $raw = curl_exec($ch);

        if (curl_errno($ch)) {
            $err = curl_error($ch);
            curl_close($ch);
            return ["error" => $err];
        }

        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $json = json_decode($raw, true);

        if ($code >= 400) {
            return ["error" => "HTTP ".$code, "response" => $json ?: $raw];
        }

        return $json ?: ["error" => "Invalid JSON", "raw" => $raw];
    }

    public function extractOutputText(array $resp)
    {
        if (!empty($resp["output_text"]) && is_string($resp["output_text"])) {
            return trim($resp["output_text"]);
        }

        $output = $resp["output"] ?? null;
        if (!is_array($output)) return "";

        $texts = [];
        foreach ($output as $item) {

            if (($item["type"] ?? "") === "output_text" && isset($item["text"])) {
                $texts[] = $item["text"];
                continue;
            }

            if (($item["type"] ?? "") !== "message") continue;

            $content = $item["content"] ?? [];
            if (is_string($content)) {
                $texts[] = $content;
                continue;
            }
            if (!is_array($content)) continue;

            foreach ($content as $c) {
                $t = $c["type"] ?? "";
                if ($t === "output_text" || $t === "text" || $t === "input_text") {
                    if (isset($c["text"])) $texts[] = $c["text"];
                    elseif (isset($c["content"])) $texts[] = $c["content"];
                } elseif (isset($c["text"])) {
                    $texts[] = $c["text"];
                }
            }
        }

        return trim(implode("\n", $texts));
    }

    public function isConfigured()
    {
        return is_string($this->apiKey) && trim($this->apiKey) !== "";
    }

    public function getProvider()
    {
        return "openrouter";
    }

    /**
     * Return the name of the model currently configured for the LLM.
     *
     * This is used by callers (for example, AgentService) to include
     * diagnostic information in debug output. Previously the method was
     * missing which resulted in a fatal error.
     */
    public function getModel()
    {
        return $this->model;
    }
}