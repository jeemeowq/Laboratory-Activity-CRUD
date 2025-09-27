    </div>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="school-logo">
                <i class="fas fa-graduation-cap me-2"></i>EduManage Portal
            </div>
            <p>Student Management System &copy; <?php echo date('Y'); ?> - All rights reserved</p>
            <p class="mb-0">Designed for educational institutions</p>
        </div>
    </footer>
    
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    
    <script>
        // Function to confirm deletion with sweet alert style
        function confirmDelete(studentId, studentName) {
            if (confirm(`Are you sure you want to remove ${studentName} from the system? This action cannot be undone.`)) {
                window.location.href = `delete.php?id=${studentId}`;
            }
        }
        
        // Function to sort table with visual feedback
        function sortTable(columnIndex) {
            const table = document.getElementById("studentsTable");
            const tbody = table.querySelector("tbody");
            const rows = Array.from(tbody.querySelectorAll("tr"));
            const isAscending = table.getAttribute("data-sort-direction") === "asc";
            
            // Remove sort indicators from all headers
            document.querySelectorAll(".sort-indicator").forEach(indicator => {
                indicator.innerHTML = "";
            });
            
            // Add sort indicator to current column
            const currentHeader = table.rows[0].cells[columnIndex];
            currentHeader.querySelector(".sort-indicator").innerHTML = isAscending ? 
                " <i class='fas fa-sort-up'></i>" : " <i class='fas fa-sort-down'></i>";
            
            rows.sort((a, b) => {
                const aValue = a.cells[columnIndex].textContent.trim();
                const bValue = b.cells[columnIndex].textContent.trim();
                
                if (columnIndex === 0) { // ID column (numeric)
                    return isAscending ? aValue - bValue : bValue - aValue;
                } else { // Text columns
                    return isAscending ? 
                        aValue.localeCompare(bValue) : 
                        bValue.localeCompare(aValue);
                }
            });
            
            // Remove existing rows
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            
            // Append sorted rows
            rows.forEach(row => tbody.appendChild(row));
            
            // Toggle sort direction
            table.setAttribute("data-sort-direction", isAscending ? "desc" : "asc");
        }
        
        // Add loading animation to buttons
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('button[type="submit"]');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                });
            });
        });
    </script>
</body>
</html>