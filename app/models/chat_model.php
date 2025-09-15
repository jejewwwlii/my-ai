<?php
class chat_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
    }

    public function saveMessage($data){
        $sql = "INSERT INTO chat";
        return $this->db->runInsertQuery($sql, $data);
    }

    public function getChatList() {
        $sql = "SELECT c1.* FROM chat_history c1
                INNER JOIN (
                    SELECT 
                        LEAST(sender, recipient) AS user1, 
                        GREATEST(sender, recipient) AS user2, 
                        MAX(id) as max_id
                    FROM chat_history
                    GROUP BY user1, user2
                ) c2 ON c1.id = c2.max_id
                ORDER BY c1.timestamp DESC";
        return $this->db->runSelectQuery($sql);
    }

    public function getMessagesByUsername($username, $adminUsername = 'Admin'){
        $sql = "SELECT * FROM chat_history 
                WHERE (sender = :username AND recipient = :admin) 
                   OR (sender = :admin AND recipient = :username) 
                ORDER BY timestamp ASC";
        $cond = ['username' => $username, 'admin' => $adminUsername];
        return $this->db->runSelectQuery($sql, $cond);
    }

    public function markMessagesAsRead($username, $adminUsername = 'Admin') {
        $sql = "UPDATE chat_history SET is_read = 1 
                WHERE sender = :username AND recipient = :admin AND is_read = 0";        $data = ['is_read' => 1];
        $cond = ['username' => $username, 'admin' => $adminUsername];
        return $this->db->runUpdateQuery($sql, $data, $cond);
    }

    public function getTotalMessages() {
        $sql = "SELECT COUNT(id) as total FROM chat";
        $result = $this->db->runSelectQuery($sql);
        return $result['total'] ?? 0;
    }

    public function getUnreadMessages() {
        $sql = "SELECT COUNT(id) as total FROM chat WHERE is_read = 0 AND sender = 'user'";
        $result = $this->db->runSelectQuery($sql);
        return $result['total'] ?? 0;
    }

}
