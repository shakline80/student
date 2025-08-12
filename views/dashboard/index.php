<div class="card">
    <div class="card-header">
        <h1 class="card-title">Dashboard</h1>
        <p class="text-muted">Welcome back, <?= e($_SESSION['user']['first_name'] ?? 'User') ?>!</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $totalStudents ?? 0 ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?= $totalInstructors ?? 0 ?></div>
            <div class="stat-label">Total Instructors</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?= $totalLessons ?? 0 ?></div>
            <div class="stat-label">Total Lessons</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?= $totalInvoices ?? 0 ?></div>
            <div class="stat-label">Total Invoices</div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Lessons</h3>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentLessons)): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Instructor</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentLessons as $lesson): ?>
                                        <tr>
                                            <td><?= e($lesson['student_name']) ?></td>
                                            <td><?= e($lesson['instructor_name']) ?></td>
                                            <td><?= formatDate($lesson['lesson_date'], 'M d, Y') ?></td>
                                            <td>
                                                <span class="badge badge-<?= $lesson['status'] === 'completed' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst($lesson['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No recent lessons found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Invoices</h3>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentInvoices)): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentInvoices as $invoice): ?>
                                        <tr>
                                            <td><?= e($invoice['student_name']) ?></td>
                                            <td><?= formatCurrency($invoice['amount']) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $invoice['status'] === 'paid' ? 'success' : 'danger' ?>">
                                                    <?= ucfirst($invoice['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= formatDate($invoice['due_date'], 'M d, Y') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No recent invoices found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
