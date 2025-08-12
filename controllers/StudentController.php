<?php
/**
 * Student Controller
 * 
 * Handles student management operations.
 */

class StudentController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireAuth();
    }
    
    /**
     * Show students index
     */
    public function index() {
        $page = $this->getQuery('page', 1);
        $search = $this->getQuery('search', '');
        
        $students = $this->getStudents($page, $search);
        
        $data = [
            'pageTitle' => 'Students',
            'students' => $students['data'],
            'pagination' => $students,
            'search' => $search
        ];
        
        $this->render('students/index', $data);
    }
    
    /**
     * Show create student form
     */
    public function create() {
        $data = [
            'pageTitle' => 'Add New Student',
            'instructors' => $this->getInstructors()
        ];
        
        $this->render('students/create', $data);
    }
    
    /**
     * Store new student
     */
    public function store() {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['first_name', 'last_name', 'email', 'phone', 'date_of_birth'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/students/create');
            return;
        }
        
        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            $this->redirect('/students/create');
            return;
        }
        
        // Check if email already exists
        $sql = "SELECT id FROM students WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['email']]);
        
        if ($stmt->fetch()) {
            setFlash('error', 'A student with this email already exists.');
            $this->redirect('/students/create');
            return;
        }
        
        // Create student
        $sql = "INSERT INTO students (first_name, last_name, email, phone, date_of_birth, 
                                     address, emergency_contact, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['date_of_birth'],
            $data['address'] ?? '',
            $data['emergency_contact'] ?? ''
        ]);
        
        if ($result) {
            setFlash('success', 'Student created successfully.');
            $this->redirect('/students');
        } else {
            setFlash('error', 'Failed to create student. Please try again.');
            $this->redirect('/students/create');
        }
    }
    
    /**
     * Show student details
     */
    public function show($id) {
        $student = $this->getStudent($id);
        
        if (!$student) {
            setFlash('error', 'Student not found.');
            $this->redirect('/students');
            return;
        }
        
        $data = [
            'pageTitle' => 'Student Details',
            'student' => $student,
            'lessons' => $this->getStudentLessons($id),
            'invoices' => $this->getStudentInvoices($id)
        ];
        
        $this->render('students/show', $data);
    }
    
    /**
     * Show edit student form
     */
    public function edit($id) {
        $student = $this->getStudent($id);
        
        if (!$student) {
            setFlash('error', 'Student not found.');
            $this->redirect('/students');
            return;
        }
        
        $data = [
            'pageTitle' => 'Edit Student',
            'student' => $student,
            'instructors' => $this->getInstructors()
        ];
        
        $this->render('students/edit', $data);
    }
    
    /**
     * Update student
     */
    public function update($id) {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['first_name', 'last_name', 'email', 'phone', 'date_of_birth'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect("/students/{$id}/edit");
            return;
        }
        
        // Check if email already exists for other students
        $sql = "SELECT id FROM students WHERE email = ? AND id != ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['email'], $id]);
        
        if ($stmt->fetch()) {
            setFlash('error', 'A student with this email already exists.');
            $this->redirect("/students/{$id}/edit");
            return;
        }
        
        // Update student
        $sql = "UPDATE students SET 
                    first_name = ?, last_name = ?, email = ?, phone = ?, 
                    date_of_birth = ?, address = ?, emergency_contact = ?, 
                    updated_at = NOW()
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['date_of_birth'],
            $data['address'] ?? '',
            $data['emergency_contact'] ?? '',
            $id
        ]);
        
        if ($result) {
            setFlash('success', 'Student updated successfully.');
            $this->redirect('/students');
        } else {
            setFlash('error', 'Failed to update student. Please try again.');
            $this->redirect("/students/{$id}/edit");
        }
    }
    
    /**
     * Delete student
     */
    public function delete($id) {
        // Check if student has active lessons or invoices
        $sql = "SELECT COUNT(*) FROM lessons WHERE student_id = ? AND status != 'cancelled'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $activeLessons = $stmt->fetchColumn();
        
        if ($activeLessons > 0) {
            setFlash('error', 'Cannot delete student with active lessons.');
            $this->redirect('/students');
            return;
        }
        
        // Soft delete - update status to deleted
        $sql = "UPDATE students SET status = 'deleted', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            setFlash('success', 'Student deleted successfully.');
        } else {
            setFlash('error', 'Failed to delete student. Please try again.');
        }
        
        $this->redirect('/students');
    }
    
    /**
     * Get students with pagination and search
     */
    private function getStudents($page = 1, $search = '') {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE status != 'deleted'";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        $sql = "SELECT * FROM students {$whereClause} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM students {$whereClause}";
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
     * Get single student
     */
    private function getStudent($id) {
        $sql = "SELECT * FROM students WHERE id = ? AND status != 'deleted'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get instructors for dropdown
     */
    private function getInstructors() {
        $sql = "SELECT id, first_name, last_name FROM instructors WHERE status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get student lessons
     */
    private function getStudentLessons($studentId) {
        $sql = "SELECT l.*, i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM lessons l
                JOIN instructors i ON l.instructor_id = i.id
                WHERE l.student_id = ?
                ORDER BY l.lesson_date DESC
                LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get student invoices
     */
    private function getStudentInvoices($studentId) {
        $sql = "SELECT * FROM invoices WHERE student_id = ? ORDER BY created_at DESC LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
}
