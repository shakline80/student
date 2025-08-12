<?php
/**
 * Invoice Model
 * 
 * Handles invoice data and operations.
 */

class Invoice extends Model {
    protected $table = 'invoices';
    protected $fillable = [
        'invoice_number', 'student_id', 'amount', 'due_date', 'description',
        'notes', 'status', 'course_id'
    ];
    
    /**
     * Get invoice with student details
     */
    public function getWithStudent($id) {
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       s.email as student_email, s.phone as student_phone,
                       c.name as course_name
                FROM {$this->table} i
                JOIN students s ON i.student_id = s.id
                LEFT JOIN courses c ON i.course_id = c.id
                WHERE i.id = ? AND i.status != 'deleted'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get invoices by student
     */
    public function getByStudent($studentId, $status = null) {
        $sql = "SELECT * FROM {$this->table} WHERE student_id = ? AND status != 'deleted'";
        $params = [$studentId];
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get overdue invoices
     */
    public function getOverdue() {
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       s.email as student_email
                FROM {$this->table} i
                JOIN students s ON i.student_id = s.id
                WHERE i.due_date < CURDATE() 
                AND i.status = 'unpaid' 
                AND i.status != 'deleted'
                ORDER BY i.due_date ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get invoices by date range
     */
    public function getByDateRange($startDate, $endDate, $status = null) {
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name
                FROM {$this->table} i
                JOIN students s ON i.student_id = s.id
                WHERE DATE(i.created_at) BETWEEN ? AND ? AND i.status != 'deleted'";
        
        $params = [$startDate, $endDate];
        
        if ($status) {
            $sql .= " AND i.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY i.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get invoice statistics
     */
    public function getStats($period = 'month') {
        $dateFormat = $period === 'month' ? '%Y-%m' : '%Y';
        
        $sql = "SELECT 
                    DATE_FORMAT(created_at, ?) as period,
                    COUNT(*) as total_invoices,
                    COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_invoices,
                    COUNT(CASE WHEN status = 'unpaid' THEN 1 END) as unpaid_invoices,
                    SUM(amount) as total_amount,
                    SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount,
                    SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END) as unpaid_amount
                FROM {$this->table}
                WHERE status != 'deleted'
                GROUP BY DATE_FORMAT(created_at, ?)
                ORDER BY period DESC
                LIMIT 12";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dateFormat, $dateFormat]);
        return $stmt->fetchAll();
    }
    
    /**
     * Generate invoice number
     */
    public function generateInvoiceNumber() {
        $year = date('Y');
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE YEAR(created_at) = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);
        $count = $stmt->fetchColumn();
        
        return "INV-{$year}-" . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Mark invoice as paid
     */
    public function markAsPaid($id) {
        return $this->update($id, [
            'status' => 'paid',
            'paid_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Get invoice with payments
     */
    public function getWithPayments($id) {
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       s.email as student_email, s.phone as student_phone,
                       c.name as course_name
                FROM {$this->table} i
                JOIN students s ON i.student_id = s.id
                LEFT JOIN courses c ON i.course_id = c.id
                WHERE i.id = ? AND i.status != 'deleted'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $invoice = $stmt->fetch();
        
        if ($invoice) {
            // Get payments
            $sql = "SELECT * FROM payments WHERE invoice_id = ? ORDER BY payment_date DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $invoice['payments'] = $stmt->fetchAll();
        }
        
        return $invoice;
    }
    
    /**
     * Get invoices with pagination
     */
    public function getPaginated($page = 1, $perPage = 10, $filters = []) {
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE i.status != 'deleted'";
        $params = [];
        
        if (!empty($filters['search'])) {
            $whereClause .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR i.invoice_number LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        if (!empty($filters['status'])) {
            $whereClause .= " AND i.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $whereClause .= " AND DATE(i.created_at) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $whereClause .= " AND DATE(i.created_at) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name
                FROM {$this->table} i
                JOIN students s ON i.student_id = s.id
                {$whereClause}
                ORDER BY i.created_at DESC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM {$this->table} i
                     JOIN students s ON i.student_id = s.id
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
