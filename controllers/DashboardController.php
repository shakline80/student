<?php
/**
 * Dashboard Controller
 * 
 * Handles dashboard functionality and statistics.
 */

class DashboardController extends Controller {
    
    public function __construct() {
        parent::__construct();
        // Require authentication for all dashboard methods
        $this->auth->requireAuth();
    }
    
    /**
     * Show dashboard index
     */
    public function index() {
        $data = [
            'pageTitle' => 'Dashboard',
            'totalStudents' => $this->getTotalStudents(),
            'totalInstructors' => $this->getTotalInstructors(),
            'totalLessons' => $this->getTotalLessons(),
            'totalInvoices' => $this->getTotalInvoices(),
            'recentLessons' => $this->getRecentLessons(),
            'recentInvoices' => $this->getRecentInvoices(),
            'upcomingLessons' => $this->getUpcomingLessons(),
            'overdueInvoices' => $this->getOverdueInvoices()
        ];
        
        $this->render('dashboard/index', $data);
    }
    
    /**
     * Get total students count
     */
    private function getTotalStudents() {
        $sql = "SELECT COUNT(*) FROM students WHERE status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    /**
     * Get total instructors count
     */
    private function getTotalInstructors() {
        $sql = "SELECT COUNT(*) FROM instructors WHERE status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    /**
     * Get total lessons count
     */
    private function getTotalLessons() {
        $sql = "SELECT COUNT(*) FROM lessons";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    /**
     * Get total invoices count
     */
    private function getTotalInvoices() {
        $sql = "SELECT COUNT(*) FROM invoices";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    /**
     * Get recent lessons
     */
    private function getRecentLessons() {
        $sql = "SELECT l.*, 
                       CONCAT(s.first_name, ' ', s.last_name) as student_name,
                       CONCAT(i.first_name, ' ', i.last_name) as instructor_name
                FROM lessons l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                ORDER BY l.lesson_date DESC
                LIMIT 5";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get recent invoices
     */
    private function getRecentInvoices() {
        $sql = "SELECT i.*, 
                       CONCAT(s.first_name, ' ', s.last_name) as student_name
                FROM invoices i
                JOIN students s ON i.student_id = s.id
                ORDER BY i.created_at DESC
                LIMIT 5";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get upcoming lessons
     */
    private function getUpcomingLessons() {
        $sql = "SELECT l.*, 
                       CONCAT(s.first_name, ' ', s.last_name) as student_name,
                       CONCAT(i.first_name, ' ', i.last_name) as instructor_name
                FROM lessons l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                WHERE l.lesson_date >= CURDATE()
                ORDER BY l.lesson_date ASC
                LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get overdue invoices
     */
    private function getOverdueInvoices() {
        $sql = "SELECT i.*, 
                       CONCAT(s.first_name, ' ', s.last_name) as student_name
                FROM invoices i
                JOIN students s ON i.student_id = s.id
                WHERE i.due_date < CURDATE() AND i.status = 'unpaid'
                ORDER BY i.due_date ASC
                LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get dashboard statistics for AJAX requests
     */
    public function getStats() {
        if (!$this->isAjax()) {
            $this->json(['error' => 'Invalid request'], 400);
            return;
        }
        
        $stats = [
            'totalStudents' => $this->getTotalStudents(),
            'totalInstructors' => $this->getTotalInstructors(),
            'totalLessons' => $this->getTotalLessons(),
            'totalInvoices' => $this->getTotalInvoices(),
            'monthlyRevenue' => $this->getMonthlyRevenue(),
            'lessonCompletionRate' => $this->getLessonCompletionRate()
        ];
        
        $this->json($stats);
    }
    
    /**
     * Get monthly revenue
     */
    private function getMonthlyRevenue() {
        $sql = "SELECT SUM(amount) as total
                FROM invoices 
                WHERE status = 'paid' 
                AND MONTH(paid_at) = MONTH(CURDATE())
                AND YEAR(paid_at) = YEAR(CURDATE())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn() ?: 0;
    }
    
    /**
     * Get lesson completion rate
     */
    private function getLessonCompletionRate() {
        $sql = "SELECT 
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed,
                    COUNT(*) as total
                FROM lessons";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result['total'] > 0) {
            return round(($result['completed'] / $result['total']) * 100, 2);
        }
        
        return 0;
    }
}
