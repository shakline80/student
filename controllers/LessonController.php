<?php
/**
 * Lesson Controller
 * 
 * Handles lesson management operations.
 */

class LessonController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireAuth();
    }
    
    /**
     * Show lessons index
     */
    public function index() {
        $page = $this->getQuery('page', 1);
        $search = $this->getQuery('search', '');
        $status = $this->getQuery('status', '');
        $date = $this->getQuery('date', '');
        
        $lessons = $this->getLessons($page, $search, $status, $date);
        
        $data = [
            'pageTitle' => 'Lessons',
            'lessons' => $lessons['data'],
            'pagination' => $lessons,
            'search' => $search,
            'status' => $status,
            'date' => $date,
            'statuses' => $this->getLessonStatuses()
        ];
        
        $this->render('lessons/index', $data);
    }
    
    /**
     * Show create lesson form
     */
    public function create() {
        $data = [
            'pageTitle' => 'Schedule New Lesson',
            'students' => $this->getActiveStudents(),
            'instructors' => $this->getActiveInstructors(),
            'vehicles' => $this->getAvailableVehicles()
        ];
        
        $this->render('lessons/create', $data);
    }
    
    /**
     * Store new lesson
     */
    public function store() {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['student_id', 'instructor_id', 'lesson_date', 'start_time', 'duration'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/lessons/create');
            return;
        }
        
        // Check for scheduling conflicts
        $conflicts = $this->checkSchedulingConflicts(
            $data['instructor_id'],
            $data['lesson_date'],
            $data['start_time'],
            $data['duration']
        );
        
        if (!empty($conflicts)) {
            setFlash('error', 'There is a scheduling conflict. Please choose a different time.');
            $this->redirect('/lessons/create');
            return;
        }
        
        // Create lesson
        $sql = "INSERT INTO lessons (student_id, instructor_id, lesson_date, start_time, 
                                     duration, location, notes, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'scheduled', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['student_id'],
            $data['instructor_id'],
            $data['lesson_date'],
            $data['start_time'],
            $data['duration'],
            $data['location'] ?? '',
            $data['notes'] ?? ''
        ]);
        
        if ($result) {
            setFlash('success', 'Lesson scheduled successfully.');
            $this->redirect('/lessons');
        } else {
            setFlash('error', 'Failed to schedule lesson. Please try again.');
            $this->redirect('/lessons/create');
        }
    }
    
    /**
     * Show lesson details
     */
    public function show($id) {
        $lesson = $this->getLesson($id);
        
        if (!$lesson) {
            setFlash('error', 'Lesson not found.');
            $this->redirect('/lessons');
            return;
        }
        
        $data = [
            'pageTitle' => 'Lesson Details',
            'lesson' => $lesson
        ];
        
        $this->render('lessons/show', $data);
    }
    
    /**
     * Show edit lesson form
     */
    public function edit($id) {
        $lesson = $this->getLesson($id);
        
        if (!$lesson) {
            setFlash('error', 'Lesson not found.');
            $this->redirect('/lessons');
            return;
        }
        
        $data = [
            'pageTitle' => 'Edit Lesson',
            'lesson' => $lesson,
            'students' => $this->getActiveStudents(),
            'instructors' => $this->getActiveInstructors(),
            'vehicles' => $this->getAvailableVehicles()
        ];
        
        $this->render('lessons/edit', $data);
    }
    
    /**
     * Update lesson
     */
    public function update($id) {
        $data = $this->getPost();
        
        // Validate required fields
        $required = ['student_id', 'instructor_id', 'lesson_date', 'start_time', 'duration'];
        $errors = $this->validateRequired($data, $required);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect("/lessons/{$id}/edit");
            return;
        }
        
        // Check for scheduling conflicts (excluding current lesson)
        $conflicts = $this->checkSchedulingConflicts(
            $data['instructor_id'],
            $data['lesson_date'],
            $data['start_time'],
            $data['duration'],
            $id
        );
        
        if (!empty($conflicts)) {
            setFlash('error', 'There is a scheduling conflict. Please choose a different time.');
            $this->redirect("/lessons/{$id}/edit");
            return;
        }
        
        // Update lesson
        $sql = "UPDATE lessons SET 
                    student_id = ?, instructor_id = ?, lesson_date = ?, start_time = ?, 
                    duration = ?, location = ?, notes = ?, updated_at = NOW()
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['student_id'],
            $data['instructor_id'],
            $data['lesson_date'],
            $data['start_time'],
            $data['duration'],
            $data['location'] ?? '',
            $data['notes'] ?? '',
            $id
        ]);
        
        if ($result) {
            setFlash('success', 'Lesson updated successfully.');
            $this->redirect('/lessons');
        } else {
            setFlash('error', 'Failed to update lesson. Please try again.');
            $this->redirect("/lessons/{$id}/edit");
        }
    }
    
    /**
     * Delete lesson
     */
    public function delete($id) {
        $lesson = $this->getLesson($id);
        
        if (!$lesson) {
            setFlash('error', 'Lesson not found.');
            $this->redirect('/lessons');
            return;
        }
        
        // Only allow deletion of future lessons
        if (strtotime($lesson['lesson_date']) <= time()) {
            setFlash('error', 'Cannot delete past or current lessons.');
            $this->redirect('/lessons');
            return;
        }
        
        // Soft delete - update status to cancelled
        $sql = "UPDATE lessons SET status = 'cancelled', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            setFlash('success', 'Lesson cancelled successfully.');
        } else {
            setFlash('error', 'Failed to cancel lesson. Please try again.');
        }
        
        $this->redirect('/lessons');
    }
    
    /**
     * Mark lesson as completed
     */
    public function complete($id) {
        $lesson = $this->getLesson($id);
        
        if (!$lesson) {
            setFlash('error', 'Lesson not found.');
            $this->redirect('/lessons');
            return;
        }
        
        if ($lesson['status'] !== 'scheduled') {
            setFlash('error', 'Only scheduled lessons can be marked as completed.');
            $this->redirect('/lessons');
            return;
        }
        
        // Update lesson status
        $sql = "UPDATE lessons SET status = 'completed', completed_at = NOW(), updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            setFlash('success', 'Lesson marked as completed.');
        } else {
            setFlash('error', 'Failed to update lesson status. Please try again.');
        }
        
        $this->redirect('/lessons');
    }
    
    /**
     * Get lessons with pagination and filters
     */
    private function getLessons($page = 1, $search = '', $status = '', $date = '') {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR i.first_name LIKE ? OR i.last_name LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
        }
        
        if (!empty($status)) {
            $whereClause .= " AND l.status = ?";
            $params[] = $status;
        }
        
        if (!empty($date)) {
            $whereClause .= " AND DATE(l.lesson_date) = ?";
            $params[] = $date;
        }
        
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM lessons l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                {$whereClause}
                ORDER BY l.lesson_date DESC, l.start_time ASC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Get total count
        $countSql = "SELECT COUNT(*) FROM lessons l
                     JOIN students s ON l.student_id = s.id
                     JOIN instructors i ON l.instructor_id = i.id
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
     * Get single lesson
     */
    private function getLesson($id) {
        $sql = "SELECT l.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name,
                       i.first_name as instructor_first_name, i.last_name as instructor_last_name
                FROM lessons l
                JOIN students s ON l.student_id = s.id
                JOIN instructors i ON l.instructor_id = i.id
                WHERE l.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Check for scheduling conflicts
     */
    private function checkSchedulingConflicts($instructorId, $lessonDate, $startTime, $duration, $excludeId = null) {
        $endTime = date('H:i:s', strtotime($startTime) + ($duration * 60));
        
        $sql = "SELECT * FROM lessons 
                WHERE instructor_id = ? 
                AND lesson_date = ? 
                AND status IN ('scheduled', 'in_progress')
                AND (
                    (start_time <= ? AND DATE_ADD(start_time, INTERVAL duration MINUTE) > ?) OR
                    (start_time < ? AND DATE_ADD(start_time, INTERVAL duration MINUTE) >= ?) OR
                    (start_time >= ? AND start_time < ?)
                )";
        
        $params = [$instructorId, $lessonDate, $startTime, $startTime, $endTime, $endTime, $startTime, $endTime];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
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
     * Get active instructors
     */
    private function getActiveInstructors() {
        $sql = "SELECT id, first_name, last_name FROM instructors WHERE status = 'active' ORDER BY first_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get available vehicles
     */
    private function getAvailableVehicles() {
        $sql = "SELECT id, make, model, year FROM vehicles WHERE status = 'active' ORDER BY make, model";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get lesson statuses
     */
    private function getLessonStatuses() {
        return [
            'scheduled' => 'Scheduled',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'no_show' => 'No Show'
        ];
    }
}
