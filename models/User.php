<?php
/**
 * User Model
 * 
 * Handles user data and operations.
 */

class User extends Model {
    protected $table = 'users';
    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'role', 
        'status', 'phone', 'address', 'profile_image'
    ];
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        return $this->findBy('email', $email);
    }
    
    /**
     * Find active users
     */
    public function findActive() {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Find users by role
     */
    public function findByRole($role) {
        $sql = "SELECT * FROM {$this->table} WHERE role = ? AND status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
    
    /**
     * Update user password
     */
    public function updatePassword($id, $password) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        return $this->update($id, ['password' => $hashedPassword]);
    }
    
    /**
     * Update user status
     */
    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }
    
    /**
     * Get user with profile
     */
    public function getWithProfile($id) {
        $sql = "SELECT u.*, 
                       COUNT(DISTINCT l.id) as total_lessons,
                       COUNT(DISTINCT CASE WHEN l.status = 'completed' THEN l.id END) as completed_lessons
                FROM {$this->table} u
                LEFT JOIN lessons l ON u.id = l.student_id
                WHERE u.id = ? AND u.status != 'deleted'
                GROUP BY u.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
