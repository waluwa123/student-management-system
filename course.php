<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "student_management";
$conn = new mysqli($host, $username, $password, $database);
// Check database connection
if ($conn->connect_error) {
die("Database connection failed.");
}
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// Get form data
$Course_name = trim($_POST["Course_name"] ?? "");
$Course_fee = trim($_POST["Course_fee"] ?? "");
$Course_duration = trim($_POST["Course_duration"] ?? "");
// Validate form data
if (
$Course_name === "" ||
$Course_duration === "" ||
$Course_fee === "" ||
!is_numeric($Course_fee) ||
(float)$Course_fee < 0
) {
die("Please enter valid course information.");
}

// Prepare SQL statement
$sql = "INSERT INTO courses
(Course_name, Course_fee, Course_duration)
VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
die("Unable to prepare the SQL statement.");
}

// Bind parameters
$fee = (float)$Course_fee;
$stmt->bind_param(
"sds",
$Course_name,
$fee,
$Course_duration
);
// Execute query
if ($stmt->execute()) {
echo "<h2>Course saved successfully!</h2>";
echo '<a href="course.html">Add Another Course</a>';
} else {
echo "Error saving course.";
}
$stmt->close();
}
$conn->close();
?>