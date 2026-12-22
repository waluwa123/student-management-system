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

// 2. Get course ID from URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Validate course ID
if (!$id || $id < 1) {
    die("Invalid course ID.");
}

// 3. Retrieve selected course
$sql = "SELECT course_id, Course_name, Course_fee, Course_duration
        FROM courses
        WHERE course_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to prepare SQL statement.");
}

// Bind course ID
$stmt->bind_param("i", $id);

// Execute query
$stmt->execute();

// Get result
$result = $stmt->get_result();

// Check whether course exists
if ($result->num_rows == 0) {
    die("Course not found.");
}

// Fetch course information
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Course</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
        }

        form {
            width: 450px;
            max-width: 90%;
            margin: 50px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #174ea6;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<form action="course-update.php" method="POST">

    <h2>Edit Course Information</h2>

    <!-- Hidden course ID -->
    <input type="hidden" name="course_id"
           value="<?= (int)$row['course_id'] ?>">

    <label>Course Name</label>
    <input type="text" name="Course_name"
           value="<?= htmlspecialchars($row['Course_name'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Course Fee</label>
    <input type="number" name="Course_fee"
           value="<?= htmlspecialchars($row['Course_fee'], ENT_QUOTES, 'UTF-8') ?>"
           min="0" step="0.01" required>

    <label>Course Duration</label>
    <input type="text" name="Course_duration"
           value="<?= htmlspecialchars($row['Course_duration'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <button type="submit">Update Course</button>

    <a class="back" href="course-view.php">Back to Course List</a>

</form>

</body>
</html>

<?php
// Close database resources
$stmt->close();
$conn->close();
?>