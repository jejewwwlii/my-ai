<?php

class ReportModel
{
    private $db;

    public function __construct()
    {
        $config = DATABASE['default'];

        $this->db = new mysqli(
            $config['DB_HOST'],
            $config['DB_USER'],
            $config['DB_PASS'],
            $config['DB_NAME']
        );
    }

    public function saveReport($reportText, $solutionId = null, $score = null)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO user_reports (report_text, matched_solution_id, similarity_score)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sii", $reportText, $solutionId, $score);
        $stmt->execute();
    }

    public function getAllKnowledge()
    {
        $result = $this->db->query("SELECT * FROM knowledge_base");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}