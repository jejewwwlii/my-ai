<?php
require 'c:/xampp/htdocs/testukridaai/app/services/LLMService.php';
$s = new LLMService();
var_dump($s->isConfigured());
$res = $s->createResponse(['input' => 'hello']);
var_dump($res);
