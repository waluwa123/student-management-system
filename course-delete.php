
<?php
// 1. Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "student_management";

$conn = new mysqli($host, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

// 2. Check POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Get course ID
    $id = filter_input(INPUT_POST, "course_id", FILTER_VALIDATE_INT);

    // Validate course ID
    if (!$id || $id < 1) {
        die("Invalid course ID. Please select a valid course.");
    }

    // 4. Check whether course exists
    $check_sql = "SELECT course_id FROM courses WHERE course_id = ?";

    $check_stmt = $conn->prepare($check_sql);

    if (!$check_stmt) {
        die("SQL preparation failed: " . $conn->error);
    }

    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows == 0) {
        $check_stmt->close();
        die("Course not found in the database.");
    }

    $check_stmt->close();

    // 5. Prepare DELETE SQL statement
    $sql = "DELETE FROM courses WHERE course_id = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Unable to prepare SQL statement: " . $conn->error);
    }

    // 6. Bind course ID
    $stmt->bind_param("i", $id);

    // 7. Execute DELETE query
    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {

            echo "<h2>Course deleted successfully!</h2>";

        } else {

            echo "<h2>Course was not deleted.</h2>";

        }

        echo '<a href="course-view.php">Back to Course List</a>';

    } else {

        echo "Error deleting course: " . $stmt->error;

    }

    // Close statement
    $stmt->close();

} else {

    echo "Invalid request method. Please use the Delete button.";

}

// 8. Close database connection
$conn->close();
?>
