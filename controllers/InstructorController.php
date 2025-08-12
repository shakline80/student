<?php
/**
 * Instructor Controller
 * 
 * Handles instructor management operations.
 */

class InstructorController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireAuth();
    }
    
    /**
     * Show instructors index
     */
    public function index() {
        $page = $this->getQuery('page', 1);
        $search = $this->getQuery('search', '');
        
        $instructors = $this->getInstructors($page, $search);
        
        $data = [
            'pageTitle' => 'Instructors',
            'instructors' => $instructors['data'],
            'pagination' => $instructors,
            'search' => $search
        ];
        
        $this->render('instructors/index', $data);
    }
    
    /**
     * Show create instructor form
     */
    public function create() {
        $data = [
            'pageTitle' => 'Add New Instructor'
        ];
        
        $this->render('instructors/create', $data);
    }
    
    /**
     * Store new instructor
     */
    public function store() {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['first_name', 'last_name', 'email', 'phone', 'license_number'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/instructors/create');
            return;
        }
        
        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            $this->redirect('/instructors/create');
            return;
        }
        
        // Check if email already exists
        $sql = "SELECT id FROM instructors WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['email']]);
        
        if ($stmt->fetch()) {
            setFlash('error', 'An instructor with this email already exists.');
            $this->redirect('/instructors/create');
            return;
        }
        
        // Check if license number already exists
        $sql = "SELECT id FROM instructors WHERE license_number = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['license_number']]);
        
        if ($stmt->fetch()) {
            setFlash('error', 'An instructor with this license number already exists.');
            $this->redirect('/instructors/create');
            return;
        }
        
        // Create instructor
        $sql = "INSERT INTO instructors (first_name, last_name, email, phone, license_number,
                                        address, hire_date, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['license_number'],
            $data['address'] ?? '',
            $data['hire_date'] ?? date('Y-m-d')
        ]);
        
        if ($result) {
            setFlash('success', 'Instructor created successfully.');
            $this->redirect('/instructors');
        } else {
            setFlash('error', 'Failed to create instructor. Please try again.');
            $this->redirect('/instructors/create');
        }
    }
    
    /**
     * Show instructor details
     */
    public function show($id) {
        $instructor = $this->getInstructor($id);
        
        if (!$instructor) {
            setFlash('error', 'Instructor not found.');
            $this->redirect('/instructors');
            return;
        }
        
        $data = [
            'pageTitle' => 'Instructor Details',
            'instructor' => $instructor,
            'lessons' => $this->getInstructorLessons($id),
            'students' => $this->getInstructorStudents($id)
        ];
        
        $this->render('instructors/show', $data);
    }
    
    /**
     * Show edit instructor form
     */
    public function edit($id) {
        $instructor = $this->getInstructor($id);
        
        if (!$instructor) {
            setFlash('error', 'Instructor not found.');
            $this->redirect('/instructors');
            return;
        }
        
        $data = [
            'pageTitle' => 'Edit Instructor',
            'instructor' => $instructor
        ];
        
        $this->render('instructors/edit', $data);
    }
    
    /**
     * Update instructor
     */
    public function update($id) {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['first_name', 'last_name', 'email', 'phone', 'license_number'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect("/instructors/{$id}/edit");
            return;
        }
        
        // Check if email already exists for other instructors
        $sql = "SELECT id FROM instructors WHERE email = ? AND id != ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['email'], $id]);
        
        if ($stmt->fetch()) {
            setFlash('error', 'An instructor with this email already exists.');
            $this->redirect("/instructors/{$id}/edit");
            return;
        }
        
        // Check if license number already exists for other instructors
        $sql = "SELECT id FROM instructors WHERE license_number = ? AND id != ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['license_number'], $id]);
        
        if ($stmt->fetch()) {
            setFlash('error', 'An instructor with this license number already exists.');
            $this->redirect("/instructors/{$id}/edit");
            return;
        }
        
        // Update instructor
        $sql = "UPDATE instructors SET 
                    first_name = ?, last_name = ?, email = ?, phone = ?, 
                    license_number = ?, address = ?, hire_date = ?, 
                    updated_at = NOW()
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['license_number'],
            $data['address'] ?? '',
            $data['hire_date'] ?? date('Y-m-d'),
            $id
        ]);
        
        if ($result) {
            setFlash('success', 'Instructor updated successfully.');
            $this->redirect('/instructors');
        } else {
            setFlash('error', 'Failed to update instructor. Please try again.');
            $this->redirect("/instructors/{$id}/edit");
        }
    }
    
    /**
     * Delete instructor
     */
    public function delete($id) {
        // Check if instructor has active lessons
        $sql = "SELECT COUNT(*) FROM lessons WHERE instructor_id = ? AND status != 'cancelled'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $activeLessons = $stmt->fetchColumn();
        
        if ($activeLessons > 0) {
            setFlash('error', 'Cannot delete instructor with active lessons.');
            $this->redirect('/instructors');
            return;
        }
        
        // Soft delete - update status to deleted
        $sql = "UPDATE instructors SET status = 'deleted', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            setFlash('success', 'Instructor deleted successfully.');
        } else {
            setFlash('error', 'Failed to delete instructor. Please try again.');
        }
        
        $this->redirect('/instructors');
    }
    
    /**
     * Get instructors with pagination and search
     */
    private function getInstructors($page = 1, $search = '') {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE status != 'deleted'";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR license_number LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
        }
        
        $sql = "SELECT * FROM instructors {$whereClause} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM instructors {$whereClause}";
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
     * Get single instructor
     */
    private function getInstructor($id) {
        $sql = "SELECT * FROM instructors WHERE id = ? AND status != 'deleted'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get instructor lessons
     */
    private function getInstructorLessons($instructorId) {
        $sql = "SELECT l.*, s.first_name as student_first_name, s.last_name as student_last_name
                FROM lessons l
                JOIN students s ON l.student_id = s.id
                WHERE l.instructor_id = ?
                ORDER BY l.lesson_date DESC
                LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$instructorId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get instructor students
     */
    private function getInstructorStudents($instructorId) {
        $sql = "SELECT DISTINCT s.*
                FROM students s
                JOIN lessons l ON s.id = l.student_id
                WHERE l.instructor_id = ? AND s.status = 'active'
                ORDER BY s.first_name
                LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$instructorId]);
        return $stmt->fetchAll();
    }
}
