<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="card-title">Instructors</h1>
            <a href="<?= url('instructors/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Instructor
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Search and Filters -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="GET" action="<?= url('instructors') ?>" class="d-flex">
                    <input type="text" 
                           name="search" 
                           class="form-control me-2" 
                           placeholder="Search instructors..." 
                           value="<?= e($search) ?>">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Instructors Table -->
        <?php if (!empty($instructors)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>License Number</th>
                            <th>Hire Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instructors as $instructor): ?>
                            <tr>
                                <td>
                                    <strong><?= e($instructor['first_name'] . ' ' . $instructor['last_name']) ?></strong>
                                </td>
                                <td><?= e($instructor['email']) ?></td>
                                <td><?= e($instructor['phone']) ?></td>
                                <td>
                                    <code><?= e($instructor['license_number']) ?></code>
                                </td>
                                <td><?= formatDate($instructor['hire_date'], 'M d, Y') ?></td>
                                <td>
                                    <span class="badge badge-<?= $instructor['status'] === 'active' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($instructor['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= url("instructors/{$instructor['id']}") ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= url("instructors/{$instructor['id']}/edit") ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" 
                                              action="<?= url("instructors/{$instructor['id']}/delete") ?>" 
                                              class="d-inline delete-form"
                                              data-confirm="Are you sure you want to delete this instructor?">
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <nav aria-label="Instructors pagination">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= url("instructors?page=" . ($pagination['current_page'] - 1) . "&search=" . urlencode($search)) ?>">
                                    Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="<?= url("instructors?page={$i}&search=" . urlencode($search)) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= url("instructors?page=" . ($pagination['current_page'] + 1) . "&search=" . urlencode($search)) ?>">
                                    Next
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No instructors found</h4>
                <p class="text-muted">
                    <?php if (!empty($search)): ?>
                        No instructors match your search criteria.
                    <?php else: ?>
                        Get started by adding your first instructor.
                    <?php endif; ?>
                </p>
                <?php if (empty($search)): ?>
                    <a href="<?= url('instructors/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Instructor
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
