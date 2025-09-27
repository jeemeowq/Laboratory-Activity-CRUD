<?php
include 'db_connect.php';

$name = $email = $phone = $course = "";
$name_err = $email_err = $phone_err = "";

// Process form data when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter student's full name.";
    } elseif (strlen(trim($_POST["name"])) < 2) {
        $name_err = "Name must be at least 2 characters long.";
    } else {
        $name = trim($_POST["name"]);
    }
    
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter an email address.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address (e.g., student@school.edu).";
    } else {
        // Check if email already exists
        $sql = "SELECT id FROM students WHERE email = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_email);
            $param_email = trim($_POST["email"]);
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                if ($stmt->num_rows == 1) {
                    $email_err = "This email is already registered to another student.";
                } else {
                    $email = trim($_POST["email"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
    
    // Validate phone (optional but with format check)
    $phone = trim($_POST["phone"]);
    if (!empty($phone)) {
        // Remove any non-digit characters
        $clean_phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($clean_phone) < 10) {
            $phone_err = "Please enter a valid 10-digit phone number.";
        } else {
            // Format phone number
            $phone = preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2-$3', $clean_phone);
        }
    }
    
    // Get course
    $course = trim($_POST["course"]);
    
    // Check input errors before inserting
    if (empty($name_err) && empty($email_err) && empty($phone_err)) {
        $sql = "INSERT INTO students (name, email, phone, course) VALUES (?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $param_name, $param_email, $param_phone, $param_course);
            
            $param_name = $name;
            $param_email = $email;
            $param_phone = $phone;
            $param_course = $course;
            
            if ($stmt->execute()) {
                header("location: select.php?message=added");
                exit();
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
}
?>

<?php include 'header.php'; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Enroll New Student</h1>
        <p class="lead">Add a new student to the system. All required fields are marked with an asterisk (*).</p>
    </div>
</div>

<div class="content-card">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus me-2"></i>Student Enrollment Form
                </div>
                <div class="card-body">
                    <form id="studentForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label required">Full Name</label>
                                    <input type="text" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" 
                                           id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" 
                                           placeholder="Enter student's full name" required>
                                    <div class="invalid-feedback" id="nameError"><?php echo $name_err; ?></div>
                                    <div class="form-text">Minimum 2 characters required</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label required">Email Address</label>
                                    <input type="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" 
                                           id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" 
                                           placeholder="student@school.edu" required>
                                    <div class="invalid-feedback" id="emailError"><?php echo $email_err; ?></div>
                                    <div class="form-text">Must be a valid email format</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control <?php echo (!empty($phone_err)) ? 'is-invalid' : ''; ?>" 
                                           id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" 
                                           placeholder="(123) 456-7890">
                                    <div class="invalid-feedback" id="phoneError"><?php echo $phone_err; ?></div>
                                    <div class="form-text">Optional - 10-digit format</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="course" class="form-label">Course/Program</label>
                                    <input type="text" class="form-control" id="course" name="course" 
                                           value="<?php echo htmlspecialchars($course); ?>" placeholder="e.g., Computer Science">
                                    <div class="form-text">Optional - Student's enrolled program</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="select.php" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-user-plus me-1"></i>Enroll Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
// Client-side form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('studentForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const submitBtn = document.getElementById('submitBtn');
    
    // Real-time validation
    nameInput.addEventListener('blur', validateName);
    emailInput.addEventListener('blur', validateEmail);
    phoneInput.addEventListener('blur', validatePhone);
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            showAlert('Please correct the errors before submitting.', 'danger');
        } else {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Enrolling...';
            submitBtn.disabled = true;
        }
    });
    
    function validateName() {
        const name = nameInput.value.trim();
        const errorElement = document.getElementById('nameError');
        
        if (name.length === 0) {
            showError(nameInput, errorElement, 'Please enter student\'s full name.');
            return false;
        } else if (name.length < 2) {
            showError(nameInput, errorElement, 'Name must be at least 2 characters long.');
            return false;
        } else {
            showSuccess(nameInput, errorElement);
            return true;
        }
    }
    
    function validateEmail() {
        const email = emailInput.value.trim();
        const errorElement = document.getElementById('emailError');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email.length === 0) {
            showError(emailInput, errorElement, 'Please enter an email address.');
            return false;
        } else if (!emailRegex.test(email)) {
            showError(emailInput, errorElement, 'Please enter a valid email address (e.g., student@school.edu).');
            return false;
        } else {
            showSuccess(emailInput, errorElement);
            return true;
        }
    }
    
    function validatePhone() {
        const phone = phoneInput.value.trim();
        const errorElement = document.getElementById('phoneError');
        
        if (phone.length === 0) {
            showSuccess(phoneInput, errorElement);
            return true; // Phone is optional
        }
        
        const cleanPhone = phone.replace(/\D/g, '');
        if (cleanPhone.length > 0 && cleanPhone.length !== 10) {
            showError(phoneInput, errorElement, 'Please enter a valid 10-digit phone number.');
            return false;
        } else {
            showSuccess(phoneInput, errorElement);
            return true;
        }
    }
    
    function validateForm() {
        const isNameValid = validateName();
        const isEmailValid = validateEmail();
        const isPhoneValid = validatePhone();
        
        return isNameValid && isEmailValid && isPhoneValid;
    }
    
    function showError(input, errorElement, message) {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        errorElement.textContent = message;
    }
    
    function showSuccess(input, errorElement) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        errorElement.textContent = '';
    }
    
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlert = document.querySelector('.alert-dismissible');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        form.parentNode.insertBefore(alertDiv, form);
    }
    
    // Phone number formatting
    phoneInput.addEventListener('input', function(e) {
        const input = e.target.value.replace(/\D/g, '').substring(0, 10);
        const formatted = input.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        e.target.value = formatted;
    });
});
</script>