<?php
include 'db_connect.php';

// Check if ID parameter exists
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    // Get the ID parameter
    $id = trim($_GET["id"]);
    
    // Prepare a delete statement
    $sql = "DELETE FROM students WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("i", $param_id);
        
        // Set parameters
        $param_id = $id;
        
        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Records deleted successfully. Redirect to landing page
            header("location: select.php?message=deleted");
            exit();
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    }
    
    // Close statement
    $stmt->close();
} else {
    // URL doesn't contain id parameter. Redirect to error page
    header("location: select.php");
    exit();
}

// Close connection
$conn->close();
?>