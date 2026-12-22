<?php
// 1. Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "student_management";

$conn = new mysqli($host, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Set character encoding
$conn->set_charset("utf8mb4");

// 2. Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Get form data
    $id = filter_input(INPUT_POST, "course_id", FILTER_VALIDATE_INT);

    $Course_name = trim($_POST["Course_name"] ?? "");
    $Course_fee = trim($_POST["Course_fee"] ?? "");
    $Course_duration = trim($_POST["Course_duration"] ?? "");

    // 4. Validate form data
    if (
        !$id || $id < 1 ||
        $Course_name === "" ||
        $Course_duration === "" ||
        $Course_fee === "" ||
        !is_numeric($Course_fee) ||
        !is_finite((float)$Course_fee) ||
        (float)$Course_fee < 0
    ) {
        die("Please enter valid course information.");
    }

    // 5. Prepare UPDATE SQL statement
    $sql = "UPDATE courses
            SET Course_name = ?,
                Course_fee = ?,
                Course_duration = ?
            WHERE course_id = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Unable to prepare SQL statement.");
    }

    // 6. Bind parameters
    $fee = (float)$Course_fee;

    $stmt->bind_param(
        "sdsi",
        $Course_name,
        $fee,
        $Course_duration,
        $id
    );

    // 7. Execute update query
    if ($stmt->execute()) {

        echo "<h2>Course updated successfully!</h2>";

        echo '<a href="course-view.php">View Courses</a>';

    } else {

        echo "Error updating course.";

    }

    // Close statement
    $stmt->close();

} else {

    echo "Invalid request.";

}

// Close database connection
$conn->close();
?>