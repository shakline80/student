<?php
/**
 * Enrolment Model
 * Handles student course enrolment operations
 */

class Enrolment extends Model {
    protected $table = "enrolments";
    protected $fillable = [
        "student_id", "course_id", "enrolment_date", "completion_date", 
        "status", "progress", "created_at", "updated_at"
    ];
    
    /**
     * Get student enrolments
     */
    public function getStudentEnrolments($studentId) {
        $sql = "SELECT e.*, c.name as course_name, c.duration, c.price 
                FROM {$this->table} e 
                JOIN courses c ON e.course_id = c.id 
                WHERE e.student_id = ? 
                ORDER BY e.enrolment_date DESC";
        return $this->raw($sql, [$studentId]);
    }
    
    /**
     * Get course enrolments
     */
    public function getCourseEnrolments($courseId) {
        $sql = "SELECT e.*, s.first_name, s.last_name, s.email 
                FROM {$this->table} e 
                JOIN students s ON e.student_id = s.id 
                WHERE e.course_id = ? 
                ORDER BY e.enrolment_date DESC";
        return $this->raw($sql, [$courseId]);
    }
    
    /**
     * Update progress
     */
    public function updateProgress($id, $progress) {
        return $this->update($id, ["progress" => $progress]);
    }
}
