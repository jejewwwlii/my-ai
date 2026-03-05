<?php
require 'app/init.php';
require 'app/services/ElasticService.php';
require 'app/models/ReportModel.php';

$model = new ReportModel();
$elastic = new ElasticService();

$data = $model->getAllKnowledge();

foreach ($data as $row) {

    $doc = [
        "problem" => $row['problem'],
        "solution" => $row['solution'],
        "category" => $row['category']
    ];

    $elastic->index("knowledge_index", $row['id'], $doc);
}

echo "SYNC SELESAI";