<?php
include 'db_connect.php';

// Delete record if requested
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    $sql = "DELETE FROM students WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $param_id);
        $param_id = $id;
        
        if ($stmt->execute()) {
            header("location: select.php?message=deleted");
            exit();
        } else {
            echo "Error deleting record: " . $conn->error;
        }
        $stmt->close();
    }
}

// Determine sort parameters
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

// Validate sort parameters
$allowed_sorts = ['id', 'name', 'email', 'course', 'created_at'];
$allowed_orders = ['ASC', 'DESC'];

if (!in_array($sort, $allowed_sorts)) $sort = 'id';
if (!in_array($order, $allowed_orders)) $order = 'DESC';

// Fetch all students with sorting
$sql = "SELECT * FROM students ORDER BY $sort $order";
$result = $conn->query($sql);
?>

<?php include 'header.php'; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Student Roster</h1>
        <p class="lead">View and manage all student records. Sort by clicking column headers.</p>
    </div>
</div>

<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users me-2"></i>Student Records</h2>
        <a href="insert.php" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i>Enroll New Student
        </a>
    </div>

    <?php
    // Display success messages
    if (isset($_GET['message'])) {
        $message = $_GET['message'];
        $alert_class = "alert-success";
        $alert_text = "";
        $alert_icon = "fas fa-check-circle";
        
        switch ($message) {
            case "added":
                $alert_text = "Student enrolled successfully!";
                break;
            case "updated":
                $alert_text = "Student record updated successfully!";
                break;
            case "deleted":
                $alert_text = "Student record removed successfully!";
                break;
        }
        
        if (!empty($alert_text)) {
            echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
            echo '<i class="' . $alert_icon . ' me-2"></i>' . $alert_text;
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
        }
    }
    ?>

    <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover" id="studentsTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="sortable" onclick="sortTable('id', '<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>')">
                        Student ID 
                        <span class="sort-indicator">
                            <?php if ($sort === 'id'): ?>
                                <i class="fas fa-sort-<?php echo strtolower($order); ?>"></i>
                            <?php else: ?>
                                <i class="fas fa-sort"></i>
                            <?php endif; ?>
                        </span>
                    </th>
                    <th scope="col" class="sortable" onclick="sortTable('name', '<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>')">
                        Name 
                        <span class="sort-indicator">
                            <?php if ($sort === 'name'): ?>
                                <i class="fas fa-sort-<?php echo strtolower($order); ?>"></i>
                            <?php else: ?>
                                <i class="fas fa-sort"></i>
                            <?php endif; ?>
                        </span>
                    </th>
                    <th scope="col" class="sortable" onclick="sortTable('email', '<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>')">
                        Email 
                        <span class="sort-indicator">
                            <?php if ($sort === 'email'): ?>
                                <i class="fas fa-sort-<?php echo strtolower($order); ?>"></i>
                            <?php else: ?>
                                <i class="fas fa-sort"></i>
                            <?php endif; ?>
                        </span>
                    </th>
                    <th scope="col">Phone</th>
                    <th scope="col" class="sortable" onclick="sortTable('course', '<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>')">
                        Course 
                        <span class="sort-indicator">
                            <?php if ($sort === 'course'): ?>
                                <i class="fas fa-sort-<?php echo strtolower($order); ?>"></i>
                            <?php else: ?>
                                <i class="fas fa-sort"></i>
                            <?php endif; ?>
                        </span>
                    </th>
                    <th scope="col" class="sortable" onclick="sortTable('created_at', '<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>')">
                        Enrollment Date 
                        <span class="sort-indicator">
                            <?php if ($sort === 'created_at'): ?>
                                <i class="fas fa-sort-<?php echo strtolower($order); ?>"></i>
                            <?php else: ?>
                                <i class="fas fa-sort"></i>
                            <?php endif; ?>
                        </span>
                    </th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?php echo $row['id']; ?></strong></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="text-decoration-none">
                            <i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($row['email']); ?>
                        </a>
                    </td>
                    <td>
                        <?php if (!empty($row['phone'])): ?>
                            <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $row['phone']); ?>" class="text-decoration-none">
                                <i class="fas fa-phone me-1"></i><?php echo htmlspecialchars($row['phone']); ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Not provided</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($row['course'])): ?>
                            <span class="badge bg-primary"><?php echo htmlspecialchars($row['course']); ?></span>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                    <td class="table-actions">
                        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit student">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-danger" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal"
                                data-student-id="<?php echo $row['id']; ?>"
                                data-student-name="<?php echo htmlspecialchars($row['name']); ?>"
                                title="Remove student">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Student Count -->
    <div class="mt-3 text-muted">
        <i class="fas fa-info-circle me-1"></i>Showing <?php echo $result->num_rows; ?> student record(s)
    </div>
    
    <?php else: ?>
    <div class="alert alert-info text-center">
        <div class="py-4">
            <i class="fas fa-users fa-3x mb-3 text-info"></i>
            <h4 class="alert-heading">No Students Found</h4>
            <p>There are no student records in the database yet.</p>
            <a href="insert.php" class="btn btn-primary mt-2">
                <i class="fas fa-user-plus me-1"></i>Enroll First Student
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Removal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to remove <strong id="studentName"></strong> from the system?</p>
                <p class="text-danger"><small>This action cannot be undone. All student data will be permanently deleted.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <a href="#" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-1"></i>Remove Student
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
// Delete Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteModal');
    const studentName = document.getElementById('studentName');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const studentId = button.getAttribute('data-student-id');
        const name = button.getAttribute('data-student-name');
        
        studentName.textContent = name;
        confirmDeleteBtn.href = `delete.php?id=${studentId}`;
    });
});

// Table sorting function
function sortTable(column, order) {
    const newOrder = order === 'ASC' ? 'DESC' : 'ASC';
    window.location.href = `select.php?sort=${column}&order=${newOrder}`;
}

// Enhanced search functionality (optional future enhancement)
function searchStudents() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('studentsTable');
    const tr = table.getElementsByTagName('tr');
    
    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < td.length; j++) {
            if (td[j]) {
                if (td[j].textContent.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        tr[i].style.display = found ? '' : 'none';
    }
}
</script>