<?php
/**
 * Dashboard Stats View
 * Displays statistics and charts for the dashboard
 */
?>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-content">
            <h3>Total Students</h3>
            <p class="stat-number"><?php echo e($totalStudents); ?></p>
            <p class="stat-change <?php echo ($studentGrowth >= 0) ? 'positive' : 'negative'; ?>">
                <?php echo ($studentGrowth >= 0) ? '+' : ''; ?><?php echo e($studentGrowth); ?>% from last month
            </p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">🚗</div>
        <div class="stat-content">
            <h3>Total Instructors</h3>
            <p class="stat-number"><?php echo e($totalInstructors); ?></p>
            <p class="stat-change <?php echo ($instructorGrowth >= 0) ? 'positive' : 'negative'; ?>">
                <?php echo ($instructorGrowth >= 0) ? '+' : ''; ?><?php echo e($instructorGrowth); ?>% from last month
            </p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-content">
            <h3>Upcoming Lessons</h3>
            <p class="stat-number"><?php echo e($upcomingLessons); ?></p>
            <p class="stat-change">Next 7 days</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-content">
            <h3>Pending Invoices</h3>
            <p class="stat-number"><?php echo e($pendingInvoices); ?></p>
            <p class="stat-change">Total: <?php echo e(formatCurrency($totalPendingAmount)); ?></p>
        </div>
    </div>
</div>

<div class="dashboard-charts">
    <div class="chart-container">
        <h3>Monthly Revenue</h3>
        <div class="chart-placeholder">
            <p>Chart visualization would go here</p>
            <p>Monthly revenue: <?php echo e(formatCurrency($monthlyRevenue)); ?></p>
        </div>
    </div>
    
    <div class="chart-container">
        <h3>Lesson Completion Rate</h3>
        <div class="chart-placeholder">
            <p>Chart visualization would go here</p>
            <p>Completion rate: <?php echo e($completionRate); ?>%</p>
        </div>
    </div>
</div>
