<?php
/**
 * Invoice Controller
 * 
 * Handles invoice management operations.
 */

class InvoiceController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireAuth();
    }
    
    /**
     * Show invoices index
     */
    public function index() {
        $page = $this->getQuery('page', 1);
        $search = $this->getQuery('search', '');
        $status = $this->getQuery('status', '');
        $dateFrom = $this->getQuery('date_from', '');
        $dateTo = $this->getQuery('date_to', '');
        
        $invoices = $this->getInvoices($page, $search, $status, $dateFrom, $dateTo);
        
        $data = [
            'pageTitle' => 'Invoices',
            'invoices' => $invoices['data'],
            'pagination' => $invoices,
            'search' => $search,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'statuses' => $this->getInvoiceStatuses()
        ];
        
        $this->render('invoices/index', $data);
    }
    
    /**
     * Show create invoice form
     */
    public function create() {
        $data = [
            'pageTitle' => 'Create New Invoice',
            'students' => $this->getActiveStudents(),
            'courses' => $this->getActiveCourses()
        ];
        
        $this->render('invoices/create', $data);
    }
    
    /**
     * Store new invoice
     */
    public function store() {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['student_id', 'amount', 'due_date', 'description'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/invoices/create');
            return;
        }
        
        // Validate amount
        if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
            setFlash('error', 'Please enter a valid amount.');
            $this->redirect('/invoices/create');
            return;
        }
        
        // Validate due date
        if (strtotime($data['due_date']) < time()) {
            setFlash('error', 'Due date cannot be in the past.');
            $this->redirect('/invoices/create');
            return;
        }
        
        // Generate invoice number
        $invoiceNumber = $this->generateInvoiceNumber();
        
        // Create invoice
        $sql = "INSERT INTO invoices (invoice_number, student_id, amount, due_date, 
                                     description, notes, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'unpaid', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $invoiceNumber,
            $data['student_id'],
            $data['amount'],
            $data['due_date'],
            $data['description'],
            $data['notes'] ?? ''
        ]);
        
        if ($result) {
            setFlash('success', 'Invoice created successfully.');
            $this->redirect('/invoices');
        } else {
            setFlash('error', 'Failed to create invoice. Please try again.');
            $this->redirect('/invoices/create');
        }
    }
    
    /**
     * Show invoice details
     */
    public function show($id) {
        $invoice = $this->getInvoice($id);
        
        if (!$invoice) {
            setFlash('error', 'Invoice not found.');
            $this->redirect('/invoices');
            return;
        }
        
        $data = [
            'pageTitle' => 'Invoice Details',
            'invoice' => $invoice,
            'payments' => $this->getInvoicePayments($id)
        ];
        
        $this->render('invoices/show', $data);
    }
    
    /**
     * Show edit invoice form
     */
    public function edit($id) {
        $invoice = $this->getInvoice($id);
        
        if (!$invoice) {
            setFlash('error', 'Invoice not found.');
            $this->redirect('/invoices');
            return;
        }
        
        // Don't allow editing paid invoices
        if ($invoice['status'] === 'paid') {
            setFlash('error', 'Cannot edit paid invoices.');
            $this->redirect('/invoices');
            return;
        }
        
        $data = [
            'pageTitle' => 'Edit Invoice',
            'invoice' => $invoice,
            'students' => $this->getActiveStudents(),
            'courses' => $this->getActiveCourses()
        ];
        
        $this->render('invoices/edit', $data);
    }
    
    /**
     * Update invoice
     */
    public function update($id) {
        $invoice = $this->getInvoice($id);
        
        if (!$invoice) {
            setFlash('error', 'Invoice not found.');
            $this->redirect('/invoices');
            return;
        }
        
        // Don't allow updating paid invoices
        if ($invoice['status'] === 'paid') {
            setFlash('error', 'Cannot edit paid invoices.');
            $this->redirect('/invoices');
            return;
        }
        
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['student_id', 'amount', 'due_date', 'description'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect("/invoices/{$id}/edit");
            return;
        }
        
        // Validate amount
        if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
            setFlash('error', 'Please enter a valid amount.');
            $this->redirect("/invoices/{$id}/edit");
            return;
        }
        
        // Update invoice
        $sql = "UPDATE invoices SET 
                    student_id = ?, amount = ?, due_date = ?, 
                    description = ?, notes = ?, updated_at = NOW()
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['student_id'],
            $data['amount'],
            $data['due_date'],
            $data['description'],
            $data['notes'] ?? '',
            $id
        ]);
        
        if ($result) {
            setFlash('success', 'Invoice updated successfully.');
            $this->redirect('/invoices');
        } else {
            setFlash('error', 'Failed to update invoice. Please try again.');
            $this->redirect("/invoices/{$id}/edit");
        }
    }
    
    /**
     * Delete invoice
     */
    public function delete($id) {
        $invoice = $this->getInvoice($id);
        
        if (!$invoice) {
            setFlash('error', 'Invoice not found.');
            $this->redirect('/invoices');
            return;
        }
        
        // Don't allow deletion of paid invoices
        if ($invoice['status'] === 'paid') {
            setFlash('error', 'Cannot delete paid invoices.');
            $this->redirect('/invoices');
            return;
        }
        
        // Soft delete - update status to deleted
        $sql = "UPDATE invoices SET status = 'deleted', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            setFlash('success', 'Invoice deleted successfully.');
        } else {
            setFlash('error', 'Failed to delete invoice. Please try again.');
        }
        
        $this->redirect('/invoices');
    }
    
    /**
     * Mark invoice as paid
     */
    public function markAsPaid($id) {
        $invoice = $this->getInvoice($id);
        
        if (!$invoice) {
            setFlash('error', 'Invoice not found.');
            $this->redirect('/invoices');
            return;
        }
        
        if ($invoice['status'] === 'paid') {
            setFlash('error', 'Invoice is already marked as paid.');
            $this->redirect('/invoices');
            return;
        }
        
        // Update invoice status
        $sql = "UPDATE invoices SET status = 'paid', paid_at = NOW(), updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            setFlash('success', 'Invoice marked as paid successfully.');
        } else {
            setFlash('error', 'Failed to update invoice status. Please try again.');
        }
        
        $this->redirect('/invoices');
    }
    
    /**
     * Generate invoice number
     */
    private function generateInvoiceNumber() {
        $year = date('Y');
        $sql = "SELECT COUNT(*) FROM invoices WHERE YEAR(created_at) = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);
        $count = $stmt->fetchColumn();
        
        return "INV-{$year}-" . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get invoices with pagination and filters
     */
    private function getInvoices($page = 1, $search = '', $status = '', $dateFrom = '', $dateTo = '') {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE i.status != 'deleted'";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR i.invoice_number LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        if (!empty($status)) {
            $whereClause .= " AND i.status = ?";
            $params[] = $status;
        }
        
        if (!empty($dateFrom)) {
            $whereClause .= " AND DATE(i.created_at) >= ?";
            $params[] = $dateFrom;
        }
        
        if (!empty($dateTo)) {
            $whereClause .= " AND DATE(i.created_at) <= ?";
            $params[] = $dateTo;
        }
        
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name
                FROM invoices i
                JOIN students s ON i.student_id = s.id
                {$whereClause}
                ORDER BY i.created_at DESC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM invoices i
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
    
    /**
     * Get single invoice
     */
    private function getInvoice($id) {
        $sql = "SELECT i.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       s.email as student_email, s.phone as student_phone
                FROM invoices i
                JOIN students s ON i.student_id = s.id
                WHERE i.id = ? AND i.status != 'deleted'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get invoice payments
     */
    private function getInvoicePayments($invoiceId) {
        $sql = "SELECT * FROM payments WHERE invoice_id = ? ORDER BY payment_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$invoiceId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get active students
     */
    private function getActiveStudents() {
        $sql = "SELECT id, first_name, last_name FROM students WHERE status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get active courses
     */
    private function getActiveCourses() {
        $sql = "SELECT id, name, price FROM courses WHERE status = 'active' ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get invoice statuses
     */
    private function getInvoiceStatuses() {
        return [
            'unpaid' => 'Unpaid',
            'partial' => 'Partially Paid',
            'paid' => 'Paid',
            'overdue' => 'Overdue',
            'cancelled' => 'Cancelled'
        ];
    }
}
