<?php
include 'db_connect.php';

// Get student statistics
$total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$recent_students = $conn->query("SELECT COUNT(*) as recent FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['recent'];

include 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Welcome to EduManage Portal</h1>
        <p class="lead">A comprehensive student management system designed for educational institutions to efficiently manage student records, enrollment, and academic information.</p>
    </div>
</div>

<!-- Main Content -->
<div class="content-card">
    <div class="row mb-5">
        <div class="col-md-8 mx-auto text-center">
            <h2 class="mb-3">Dashboard Overview</h2>
            <p class="text-muted">Monitor and manage your student database with our intuitive school portal system.</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-md-6">
            <div class="card stats-card">
                <div class="stats-number"><?php echo $total_students; ?></div>
                <div class="stats-label">Total Students Enrolled</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stats-card">
                <div class="stats-number"><?php echo $recent_students; ?></div>
                <div class="stats-label">New Students (Last 7 Days)</div>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h5>Student Enrollment</h5>
                    <p class="text-muted">Easily enroll new students with our streamlined registration process.</p>
                    <a href="insert.php" class="btn btn-primary mt-2">Enroll Student</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Student Roster</h5>
                    <p class="text-muted">View and manage all student records in an organized dashboard.</p>
                    <a href="select.php" class="btn btn-primary mt-2">View Roster</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Academic Management</h5>
                    <p class="text-muted">Track student progress and manage academic records efficiently.</p>
                    <a href="select.php" class="btn btn-primary mt-2">Manage Records</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bolt"></i> Quick Actions
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <a href="insert.php" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-user-plus fa-2x mb-2"></i><br>
                                Enroll Student
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="select.php" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-list fa-2x mb-2"></i><br>
                                View All Students
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="select.php" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-search fa-2x mb-2"></i><br>
                                Search Records
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="index.php" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-chart-pie fa-2x mb-2"></i><br>
                                View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>