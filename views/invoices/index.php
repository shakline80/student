<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="card-title">Invoices</h1>
            <a href="<?= url('invoices/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Invoice
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Search and Filters -->
        <div class="row mb-3">
            <div class="col-md-10">
                <form method="GET" action="<?= url('invoices') ?>" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Search by name or invoice #..." 
                               value="<?= e($search) ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" 
                               name="date_from" 
                               class="form-control" 
                               placeholder="From Date"
                               value="<?= e($dateFrom) ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="date" 
                               name="date_to" 
                               class="form-control" 
                               placeholder="To Date"
                               value="<?= e($dateTo) ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary me-2">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="<?= url('invoices') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Invoices Table -->
        <?php if (!empty($invoices)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td>
                                    <code><?= e($invoice['invoice_number']) ?></code>
                                </td>
                                <td>
                                    <strong><?= e($invoice['student_first_name'] . ' ' . $invoice['student_last_name']) ?></strong>
                                </td>
                                <td>
                                    <strong class="text-<?= $invoice['status'] === 'paid' ? 'success' : 'danger' ?>">
                                        <?= formatCurrency($invoice['amount']) ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php
                                    $dueDate = new DateTime($invoice['due_date']);
                                    $today = new DateTime();
                                    $isOverdue = $dueDate < $today && $invoice['status'] !== 'paid';
                                    ?>
                                    <span class="<?= $isOverdue ? 'text-danger' : '' ?>">
                                        <?= formatDate($invoice['due_date'], 'M d, Y') ?>
                                        <?php if ($isOverdue): ?>
                                            <br><small class="text-danger">Overdue</small>
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'unpaid' => 'danger',
                                        'partial' => 'warning',
                                        'paid' => 'success',
                                        'overdue' => 'danger',
                                        'cancelled' => 'secondary'
                                    ];
                                    $badgeClass = $statusClass[$invoice['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge badge-<?= $badgeClass ?>">
                                        <?= ucfirst($invoice['status']) ?>
                                    </span>
                                </td>
                                <td><?= formatDate($invoice['created_at'], 'M d, Y') ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= url("invoices/{$invoice['id']}") ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($invoice['status'] !== 'paid'): ?>
                                            <a href="<?= url("invoices/{$invoice['id']}/edit") ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" 
                                                  action="<?= url("invoices/{$invoice['id']}/mark-paid") ?>" 
                                                  class="d-inline">
                                                <button type="submit" 
                                                        class="btn btn-sm btn-success" 
                                                        title="Mark as Paid">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($invoice['status'] === 'unpaid'): ?>
                                            <form method="POST" 
                                                  action="<?= url("invoices/{$invoice['id']}/delete") ?>" 
                                                  class="d-inline delete-form"
                                                  data-confirm="Are you sure you want to delete this invoice?">
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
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
                <nav aria-label="Invoices pagination">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= url("invoices?page=" . ($pagination['current_page'] - 1) . "&search=" . urlencode($search) . "&status=" . urlencode($status) . "&date_from=" . urlencode($dateFrom) . "&date_to=" . urlencode($dateTo)) ?>">
                                    Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="<?= url("invoices?page={$i}&search=" . urlencode($search) . "&status=" . urlencode($status) . "&date_from=" . urlencode($dateFrom) . "&date_to=" . urlencode($dateTo)) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= url("invoices?page=" . ($pagination['current_page'] + 1) . "&search=" . urlencode($search) . "&status=" . urlencode($status) . "&date_from=" . urlencode($dateFrom) . "&date_to=" . urlencode($dateTo)) ?>">
                                    Next
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No invoices found</h4>
                <p class="text-muted">
                    <?php if (!empty($search) || !empty($status) || !empty($dateFrom) || !empty($dateTo)): ?>
                        No invoices match your search criteria.
                    <?php else: ?>
                        Get started by creating your first invoice.
                    <?php endif; ?>
                </p>
                <?php if (empty($search) && empty($status) && empty($dateFrom) && empty($dateTo)): ?>
                    <a href="<?= url('invoices/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create First Invoice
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
