<?php
/**
 * Student Model
 * 
 * Handles student data and operations.
 */

class Student extends Model {
    protected $table = 'students';
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'date_of_birth',
        'address', 'emergency_contact', 'status', 'instructor_id'
    ];
    
    /**
     * Find active students
     */
    public function findActive() {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Find students by instructor
     */
    public function findByInstructor($instructorId) {
        $sql = "SELECT * FROM {$this->table} WHERE instructor_id = ? AND status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$instructorId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get student with instructor
     */
    public function getWithInstructor($id) {
        $sql = "SELECT s.*, 
                       i.first_name as instructor_first_name, 
                       i.last_name as instructor_last_name,
                       i.email as instructor_email
                FROM {$this->table} s
                LEFT JOIN instructors i ON s.instructor_id = i.id
                WHERE s.id = ? AND s.status != 'deleted'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get student statistics
     */
    public function getStats($id) {
        $sql = "SELECT 
                    COUNT(DISTINCT l.id) as total_lessons,
                    COUNT(DISTINCT CASE WHEN l.status = 'completed' THEN l.id END) as completed_lessons,
                    COUNT(DISTINCT CASE WHEN l.status = 'scheduled' THEN l.id END) as scheduled_lessons,
                    COUNT(DISTINCT i.id) as total_invoices,
                    COUNT(DISTINCT CASE WHEN i.status = 'paid' THEN i.id END) as paid_invoices,
                    SUM(CASE WHEN i.status = 'paid' THEN i.amount ELSE 0 END) as total_paid,
                    SUM(CASE WHEN i.status = 'unpaid' THEN i.amount ELSE 0 END) as total_unpaid
                FROM {$this->table} s
                LEFT JOIN lessons l ON s.id = l.student_id
                LEFT JOIN invoices i ON s.id = i.student_id
                WHERE s.id = ? AND s.status != 'deleted'
                GROUP BY s.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Search students
     */
    public function search($term) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status != 'deleted' 
                AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)
                ORDER BY first_name";
        
        $searchTerm = "%{$term}%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get students with pagination
     */
    public function getPaginated($page = 1, $perPage = 10, $search = '') {
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE status != 'deleted'";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        $sql = "SELECT * FROM {$this->table} {$whereClause} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM {$this->table} {$whereClause}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = $countStmt->fetchColumn();
        
        return [
            'data' => $data,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => ceil($total / $perPage)
        ];
    }
}
