
<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "student_management";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

// Retrieve all courses
$sql = "SELECT course_id, Course_name,
               Course_fee, Course_duration
        FROM courses
        ORDER BY course_id";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to retrieve courses: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>View Courses</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 30px;
        }

        h2 {
            color: #174ea6;
            text-align: center;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #174ea6;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f6fc;
        }

        .btn {
            display: inline-block;
            padding: 7px 10px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            margin: 2px;
        }

        .edit {
            background: #198754;
        }

        .delete {
            background: #dc3545;
        }

        .add {
            background: #174ea6;
            padding: 10px 15px;
        }

        .actions {
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }

        /* Delete form styling */
        .delete-form {
            display: inline;
        }

        button.delete {
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            body {
                margin: 10px;
            }

            .container {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Course Management System</h2>

    <!-- Add New Course -->
    <a href="course.html" class="btn add">
        + Add New Course
    </a>

    <table>

        <thead>
            <tr>
                <th>Course ID</th>
                <th>Course Name</th>
                <th>Course Fee (ETB)</th>
                <th>Course Duration</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <!-- Course ID -->
                    <td>
                        <?= (int)$row["course_id"] ?>
                    </td>

                    <!-- Course Name -->
                    <td>
                        <?= htmlspecialchars(
                            $row["Course_name"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </td>

                    <!-- Course Fee -->
                    <td>
                        <?= number_format(
                            (float)$row["Course_fee"],
                            2
                        ) ?> ETB
                    </td>

                    <!-- Course Duration -->
                    <td>
                        <?= htmlspecialchars(
                            $row["Course_duration"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </td>

                    <!-- Edit and Delete Actions -->
                    <td class="actions">

                        <!-- Edit Course -->
                        <a class="btn edit"
                           href="course-edit.php?id=<?= (int)$row["course_id"] ?>">
                            Edit
                        </a>

                        <!-- Delete Course using POST -->
                        <form action="course-delete.php"
                              method="POST"
                              class="delete-form"
                              onsubmit="return confirm('Are you sure you want to delete this course?');">

                            <input type="hidden"
                                   name="course_id"
                                   value="<?= (int)$row["course_id"] ?>">

                            <button type="submit"
                                    class="btn delete">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="5" class="empty">
                    No courses found in the database.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>

<?php
// Close database resources
$result->free();
$conn->close();
?>
