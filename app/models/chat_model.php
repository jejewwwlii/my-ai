<?php
class chat_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getChatList() {
        $sql = "SELECT c1.*, 
                       (SELECT COUNT(*) FROM chat_history c2 WHERE c2.sender = c1.sender AND c2.recipient = 'Admin' AND c2.is_read = 0) as unread_count
                FROM chat_history c1
                INNER JOIN (
                    SELECT LEAST(sender, recipient) AS user1, GREATEST(sender, recipient) AS user2, MAX(id) as max_id
                    FROM chat_history
                    GROUP BY user1, user2
                ) c2 ON c1.id = c2.max_id
                WHERE 'Admin' IN (c1.sender, c1.recipient)
                ORDER BY c1.timestamp DESC";
        return $this->db->runDirectQuery($sql);
    }

    public function getMessagesByUsername($username, $adminUsername = 'Admin') {
        $sql = "SELECT * FROM chat_history 
            WHERE (sender = :username1 AND recipient = :admin1)
               OR (sender = :admin2 AND recipient = :username2)
            ORDER BY timestamp ASC";

        $params = [
            ':username1' => $username,
            ':admin1' => $adminUsername,
            ':admin2' => $adminUsername,
            ':username2' => $username
        ];

        error_log("DEBUG SQL: $sql");
        error_log("DEBUG PARAMS: " . print_r($params, true));

        $result = $this->db->runDirectQuery($sql, $params);
        error_log("DEBUG RESULT: " . print_r($result, true));

        return $result;
    }

    public function markMessagesAsRead($username, $adminUsername = 'Admin') {
        $sql = "UPDATE chat_history 
                SET is_read = 1
                WHERE sender = :sender AND recipient = :recipient AND is_read = 0";
        
        $params = [
            ':sender' => $username,
            ':recipient' => $adminUsername
        ];

        return $this->db->runExecuteQuery($sql, $params);
    }

    public function getTotalMessages() {
        $sql = "SELECT COUNT(*) AS total FROM (
                    SELECT DISTINCT 
                        CASE 
                            WHEN sender = 'Admin' THEN recipient
                            ELSE sender
                        END AS user_name
                    FROM chat_history
                    WHERE sender = 'Admin' OR recipient = 'Admin'
                ) AS users";

        $result = $this->db->runDirectQuery($sql);
        return $result[0]['total'] ?? 0;
    }

    public function getUnreadMessages() {
        $sql = "SELECT COUNT(DISTINCT sender) as total FROM chat_history WHERE is_read = 0 AND recipient = 'Admin'";
        $result = $this->db->runDirectQuery($sql);
        return $result[0]['total'] ?? 0;
    }

    public function isHoliday($today){
        $sql = "SELECT COUNT(*) AS total 
                FROM holiday_calendar 
                WHERE :tgl BETWEEN start_date AND end_date";

        $result = $this->db->runDirectQuery($sql, [':tgl' => $today]);
        return $result[0]['total'] > 0;
    }

    public function insertMessage($sender, $recipient, $message) {
        $sql = "INSERT INTO chat_history (message_id, sender, recipient, message, timestamp, is_read)
                VALUES (:id, :s, :r, :m, NOW(), 0)";
        return $this->db->runExecuteQuery($sql, [
            ':id' => uniqid('msg_', true),
            ':s' => $sender,
            ':r' => $recipient,
            ':m' => $message
        ]);
    }

    public function searchMahasiswaFromPresensi($keyword){
        $sql = " SELECT DISTINCT 
                p.nim  AS username,   -- ini dipakai jadi id (nim)
                p.nama AS nama        -- ini buat tampilan
            FROM presensi p
            WHERE 
                (p.nim  LIKE :nim 
                OR p.nama LIKE :nama)
            ORDER BY p.nama ASC
            LIMIT 20";

        $like = "%{$keyword}%";

        $params = [
            ':nim'  => $like,
            ':nama' => $like
        ];

        return $this->db->runDirectQuery($sql, $params);
    }




}