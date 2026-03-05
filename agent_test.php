<?php
require 'c:/xampp/htdocs/testukridaai/app/services/AgentService.php';

 = new AgentService();
 = ->run('hello', '123');

echo  provider= . ->llm->getProvider() . \n;
echo model= . ->llm->getModel() . \n;
var_dump();
