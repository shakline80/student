<?php
/**
 * Lesson Model
 * 
 * Handles lesson data and operations.
 */

class Lesson extends Model {
    protected $table = 'lessons';
    protected $fillable = [
        'student_id', 'instructor_id', 'lesson_date', 'start_time', 'duration',
        'location', 'notes', 'status', 'vehicle_id'
    ];
    
    /**
     * Get lesson with student and instructor details
     */
    public function getWithDetails($id) {
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       s.email as student_email, s.phone as student_phone,
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name,
                       i.email as instructor_email, i.phone as instructor_phone,
                       v.make as vehicle_make, v.model as vehicle_model
                FROM {$this->table} l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                LEFT JOIN vehicles v ON l.vehicle_id = v.id
                WHERE l.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get lessons by date
     */
    public function getByDate($date) {
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM {$this->table} l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                WHERE DATE(l.lesson_date) = ? AND l.status != 'cancelled'
                ORDER BY l.start_time";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get lessons by instructor
     */
    public function getByInstructor($instructorId, $date = null) {
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name
                FROM {$this->table} l
                JOIN students s ON l.student_id = s.id
                WHERE l.instructor_id = ? AND l.status != 'cancelled'";
        
        $params = [$instructorId];
        
        if ($date) {
            $sql .= " AND DATE(l.lesson_date) = ?";
            $params[] = $date;
        }
        
        $sql .= " ORDER BY l.lesson_date, l.start_time";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get lessons by student
     */
    public function getByStudent($studentId, $status = null) {
        $sql = "SELECT l.*, 
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM {$this->table} l
                JOIN instructors i ON l.instructor_id = i.id
                WHERE l.student_id = ? AND l.status != 'cancelled'";
        
        $params = [$studentId];
        
        if ($status) {
            $sql .= " AND l.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY l.lesson_date DESC, l.start_time DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Check for scheduling conflicts
     */
    public function checkConflicts($instructorId, $lessonDate, $startTime, $duration, $excludeId = null) {
        $endTime = date('H:i:s', strtotime($startTime) + ($duration * 60));
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE instructor_id = ? 
                AND lesson_date = ? 
                AND status IN ('scheduled', 'in_progress')
                AND (
                    (start_time <= ? AND DATE_ADD(start_time, INTERVAL duration MINUTE) > ?) OR
                    (start_time < ? AND DATE_ADD(start_time, INTERVAL duration MINUTE) >= ?) OR
                    (start_time >= ? AND start_time < ?)
                )";
        
        $params = [$instructorId, $lessonDate, $startTime, $startTime, $endTime, $endTime, $startTime, $endTime];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get upcoming lessons
     */
    public function getUpcoming($limit = 10) {
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM {$this->table} l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                WHERE l.lesson_date >= CURDATE() AND l.status = 'scheduled'
                ORDER BY l.lesson_date ASC, l.start_time ASC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get lesson statistics
     */
    public function getStats($instructorId = null, $studentId = null) {
        $whereClause = "WHERE l.status != 'cancelled'";
        $params = [];
        
        if ($instructorId) {
            $whereClause .= " AND l.instructor_id = ?";
            $params[] = $instructorId;
        }
        
        if ($studentId) {
            $whereClause .= " AND l.student_id = ?";
            $params[] = $studentId;
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_lessons,
                    COUNT(CASE WHEN l.status = 'scheduled' THEN 1 END) as scheduled_lessons,
                    COUNT(CASE WHEN l.status = 'in_progress' THEN 1 END) as in_progress_lessons,
                    COUNT(CASE WHEN l.status = 'completed' THEN 1 END) as completed_lessons,
                    COUNT(CASE WHEN l.status = 'cancelled' THEN 1 END) as cancelled_lessons,
                    SUM(CASE WHEN l.status = 'completed' THEN l.duration ELSE 0 END) as total_duration
                FROM {$this->table} l
                {$whereClause}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Get lessons with pagination
     */
    public function getPaginated($page = 1, $perPage = 10, $filters = []) {
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE l.status != 'cancelled'";
        $params = [];
        
        if (!empty($filters['search'])) {
            $whereClause .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR i.first_name LIKE ? OR i.last_name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
        }
        
        if (!empty($filters['status'])) {
            $whereClause .= " AND l.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['date'])) {
            $whereClause .= " AND DATE(l.lesson_date) = ?";
            $params[] = $filters['date'];
        }
        
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM {$this->table} l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                {$whereClause}
                ORDER BY l.lesson_date DESC, l.start_time DESC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM {$this->table} l
                     JOIN students s ON l.student_id = s.id
                     JOIN instructors i ON l.instructor_id = i.id
                     {$whereClause}";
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
