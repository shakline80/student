<?php
/**
 * Reminder Model
 * Handles reminder-related database operations
 */

class Reminder extends Model {
    protected $table = "reminders";
    protected $fillable = [
        "type", "title", "message", "student_id", "instructor_id", 
        "reminder_date", "status", "created_at", "updated_at"
    ];
    
    /**
     * Get pending reminders
     */
    public function getPendingReminders() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'pending' AND reminder_date <= NOW() 
                ORDER BY reminder_date ASC";
        return $this->raw($sql);
    }
    
    /**
     * Get student reminders
     */
    public function getStudentReminders($studentId) {
        return $this->findAllBy("student_id", $studentId);
    }
    
    /**
     * Get instructor reminders
     */
    public function getInstructorReminders($instructorId) {
        return $this->findAllBy("instructor_id", $instructorId);
    }
    
    /**
     * Mark as sent
     */
    public function markAsSent($id) {
        return $this->update($id, ["status" => "sent"]);
    }
}
