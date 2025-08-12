<?php
/**
 * Instructor Model
 * 
 * Handles instructor data and operations.
 */

class Instructor extends Model {
    protected $table = 'instructors';
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'license_number',
        'address', 'hire_date', 'status', 'specialization'
    ];
    
    /**
     * Find active instructors
     */
    public function findActive() {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Find instructor by license number
     */
    public function findByLicenseNumber($licenseNumber) {
        return $this->findBy('license_number', $licenseNumber);
    }
    
    /**
     * Get instructor with statistics
     */
    public function getWithStats($id) {
        $sql = "SELECT i.*, 
                       COUNT(DISTINCT l.id) as total_lessons,
                       COUNT(DISTINCT CASE WHEN l.status = 'completed' THEN l.id END) as completed_lessons,
                       COUNT(DISTINCT s.id) as total_students
                FROM {$this->table} i
                LEFT JOIN lessons l ON i.id = l.instructor_id
                LEFT JOIN students s ON i.id = s.instructor_id
                WHERE i.id = ? AND i.status != 'deleted'
                GROUP BY i.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get instructor availability
     */
    public function getAvailability($id, $date) {
        $sql = "SELECT l.start_time, l.duration
                FROM lessons l
                WHERE l.instructor_id = ? 
                AND l.lesson_date = ? 
                AND l.status IN ('scheduled', 'in_progress')
                ORDER BY l.start_time";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $date]);
        return $stmt->fetchAll();
    }
    
    /**
     * Search instructors
     */
    public function search($term) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status != 'deleted' 
                AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR license_number LIKE ?)
                ORDER BY first_name";
        
        $searchTerm = "%{$term}%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get instructors with pagination
     */
    public function getPaginated($page = 1, $perPage = 10, $search = '') {
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE status != 'deleted'";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR license_number LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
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
    
    /**
     * Get instructor workload
     */
    public function getWorkload($id, $startDate = null, $endDate = null) {
        if (!$startDate) {
            $startDate = date('Y-m-d');
        }
        if (!$endDate) {
            $endDate = date('Y-m-d', strtotime('+1 month'));
        }
        
        $sql = "SELECT 
                    DATE(l.lesson_date) as date,
                    COUNT(*) as lesson_count,
                    SUM(l.duration) as total_duration
                FROM lessons l
                WHERE l.instructor_id = ? 
                AND l.lesson_date BETWEEN ? AND ?
                AND l.status IN ('scheduled', 'in_progress')
                GROUP BY DATE(l.lesson_date)
                ORDER BY l.lesson_date";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $startDate, $endDate]);
        return $stmt->fetchAll();
    }
}
