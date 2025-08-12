<?php
/**
 * Branch Model
 * Handles branch-related database operations
 */

class Branch extends Model {
    protected $table = "branches";
    protected $fillable = [
        "name", "address", "phone", "email", "manager_id", 
        "status", "opening_hours", "created_at", "updated_at"
    ];
    
    /**
     * Get active branches
     */
    public function getActiveBranches() {
        return $this->findAllBy("status", "active");
    }
    
    /**
     * Get branch by manager
     */
    public function getByManager($managerId) {
        return $this->findBy("manager_id", $managerId);
    }
    
    /**
     * Search branches
     */
    public function search($query) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE name LIKE ? OR address LIKE ? 
                AND status = 'active'";
        return $this->raw($sql, ["%{$query}%", "%{$query}%"]);
    }
    
    /**
     * Get branch statistics
     */
    public function getBranchStats($branchId) {
        $sql = "SELECT 
                    COUNT(DISTINCT s.id) as total_students,
                    COUNT(DISTINCT i.id) as total_instructors,
                    COUNT(DISTINCT l.id) as total_lessons
                FROM branches b
                LEFT JOIN students s ON s.branch_id = b.id
                LEFT JOIN instructors i ON i.branch_id = b.id
                LEFT JOIN lessons l ON l.branch_id = b.id
                WHERE b.id = ?";
        $result = $this->raw($sql, [$branchId]);
        return $result[0] ?? [];
    }
}
