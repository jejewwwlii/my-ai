<?php

class UniversityModel
{
    private $db;

    public function __construct()
    {
        $config = DATABASE['default'];
        $this->db = new mysqli($config['DB_HOST'], $config['DB_USER'], $config['DB_PASS'], $config['DB_NAME']);
    }

    public function getScheduleForUser($userId)
    {
        if (!$userId) return [];

        $stmt = $this->db->prepare("SELECT title, description, date, poster FROM jadwal WHERE user_id = ?");
        $stmt->bind_param("s", $userId);
        $stmt->execute();
        $res = $stmt->get_result();

        $rows = [];
        while ($row = $res->fetch_assoc()) $rows[] = $row;
        return $rows;
    }
}