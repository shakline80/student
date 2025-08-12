<?php
/**
 * Message Model
 * Handles message-related database operations
 */

class Message extends Model {
    protected $table = "messages";
    protected $fillable = [
        "sender_id", "receiver_id", "subject", "message", 
        "message_type", "status", "read_at", "created_at", "updated_at"
    ];
    
    /**
     * Get user messages
     */
    public function getUserMessages($userId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE sender_id = ? OR receiver_id = ? 
                ORDER BY created_at DESC";
        return $this->raw($sql, [$userId, $userId]);
    }
    
    /**
     * Get unread messages
     */
    public function getUnreadMessages($userId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE receiver_id = ? AND status = 'unread' 
                ORDER BY created_at DESC";
        return $this->raw($sql, [$userId]);
    }
    
    /**
     * Mark as read
     */
    public function markAsRead($id) {
        return $this->update($id, [
            "status" => "read", 
            "read_at" => date("Y-m-d H:i:s")
        ]);
    }
    
    /**
     * Get conversation
     */
    public function getConversation($user1Id, $user2Id) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE (sender_id = ? AND receiver_id = ?) 
                OR (sender_id = ? AND receiver_id = ?) 
                ORDER BY created_at ASC";
        return $this->raw($sql, [$user1Id, $user2Id, $user2Id, $user1Id]);
    }
}
