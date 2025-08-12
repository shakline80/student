<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="card-title">Lessons</h1>
            <a href="<?= url('lessons/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Schedule New Lesson
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Search and Filters -->
        <div class="row mb-3">
            <div class="col-md-8">
                <form method="GET" action="<?= url('lessons') ?>" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Search by name..." 
                               value="<?= e($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" 
                               name="date" 
                               class="form-control" 
                               value="<?= e($date) ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Lessons Table -->
        <?php if (!empty($lessons)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Student</th>
                            <th>Instructor</th>
                            <th>Duration</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lessons as $lesson): ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong><?= formatDate($lesson['lesson_date'], 'M d, Y') ?></strong>
                                        <br>
                                        <small class="text-muted"><?= $lesson['start_time'] ?></small>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= e($lesson['student_first_name'] . ' ' . $lesson['student_last_name']) ?></strong>
                                </td>
                                <td>
                                    <?= e($lesson['instructor_first_name'] . ' ' . $lesson['instructor_last_name']) ?>
                                </td>
                                <td><?= $lesson['duration'] ?> min</td>
                                <td><?= e($lesson['location']) ?></td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'scheduled' => 'primary',
                                        'in_progress' => 'warning',
                                        'completed' => 'success',
                                        'cancelled' => 'danger',
                                        'no_show' => 'secondary'
                                    ];
                                    $badgeClass = $statusClass[$lesson['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge badge-<?= $badgeClass ?>">
                                        <?= ucfirst(str_replace('_', ' ', $lesson['status'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= url("lessons/{$lesson['id']}") ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($lesson['status'] === 'scheduled'): ?>
                                            <a href="<?= url("lessons/{$lesson['id']}/edit") ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" 
                                                  action="<?= url("lessons/{$lesson['id']}/complete") ?>" 
                                                  class="d-inline">
                                                <button type="submit" 
                                                        class="btn btn-sm btn-success" 
                                                        title="Mark Complete">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if (in_array($lesson['status'], ['scheduled', 'in_progress'])): ?>
                                            <form method="POST" 
                                                  action="<?= url("lessons/{$lesson['id']}/delete") ?>" 
                                                  class="d-inline delete-form"
                                                  data-confirm="Are you sure you want to cancel this lesson?">
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Cancel">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <nav aria-label="Lessons pagination">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= url("lessons?page=" . ($pagination['current_page'] - 1) . "&search=" . urlencode($search) . "&status=" . urlencode($status) . "&date=" . urlencode($date)) ?>">
                                    Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="<?= url("lessons?page={$i}&search=" . urlencode($search) . "&status=" . urlencode($status) . "&date=" . urlencode($date)) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= url("lessons?page=" . ($pagination['current_page'] + 1) . "&search=" . urlencode($search) . "&status=" . urlencode($status) . "&date=" . urlencode($date)) ?>">
                                    Next
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No lessons found</h4>
                <p class="text-muted">
                    <?php if (!empty($search) || !empty($status) || !empty($date)): ?>
                        No lessons match your search criteria.
                    <?php else: ?>
                        Get started by scheduling your first lesson.
                    <?php endif; ?>
                </p>
                <?php if (empty($search) && empty($status) && empty($date)): ?>
                    <a href="<?= url('lessons/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Schedule First Lesson
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle delete confirmations
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const confirmMessage = this.dataset.confirm || 'Are you sure?';
            if (!confirm(confirmMessage)) {
                e.preventDefault();
            }
        });
    });
});
</script>
