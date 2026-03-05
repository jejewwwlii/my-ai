<?php
require 'c:/xampp/htdocs/testukridaai/app/services/LLMService.php';
 = new LLMService();
var_dump(->isConfigured());
var_dump(->createResponse(['input' => 'halo']));
