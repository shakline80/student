<?php
/**
 * Payment Model
 * Handles payment-related database operations
 */

class Payment extends Model {
    protected $table = "payments";
    protected $fillable = [
        "invoice_id", "student_id", "amount", "payment_method", 
        "transaction_id", "payment_date", "status", "notes", 
        "created_at", "updated_at"
    ];
    
    /**
     * Get student payments
     */
    public function getStudentPayments($studentId) {
        $sql = "SELECT p.*, i.invoice_number 
                FROM {$this->table} p 
                JOIN invoices i ON p.invoice_id = i.id 
                WHERE p.student_id = ? 
                ORDER BY p.payment_date DESC";
        return $this->raw($sql, [$studentId]);
    }
    
    /**
     * Get payments by date range
     */
    public function getByDateRange($startDate, $endDate) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE payment_date BETWEEN ? AND ? 
                ORDER BY payment_date DESC";
        return $this->raw($sql, [$startDate, $endDate]);
    }
    
    /**
     * Get total payments by method
     */
    public function getTotalByMethod($method) {
        $sql = "SELECT SUM(amount) as total FROM {$this->table} 
                WHERE payment_method = ? AND status = 'completed'";
        $result = $this->raw($sql, [$method]);
        return $result[0]['total'] ?? 0;
    }
}
