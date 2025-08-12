<?php
/**
 * Course Model
 * Handles course-related database operations
 */

class Course extends Model {
    protected $table = "courses";
    protected $fillable = [
        "name", "description", "duration", "price", "category", 
        "prerequisites", "status", "created_at", "updated_at"
    ];
    
    /**
     * Get active courses
     */
    public function getActiveCourses() {
        return $this->findAllBy("status", "active");
    }
    
    /**
     * Get courses by category
     */
    public function getByCategory($category) {
        return $this->findAllBy("category", $category);
    }
    
    /**
     * Search courses
     */
    public function search($query) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE name LIKE ? OR description LIKE ? 
                AND status = 'active'";
        return $this->raw($sql, ["%{$query}%", "%{$query}%"]);
    }
}
