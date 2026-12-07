
<?php
require_once "auth.php";
requireRole(["Admin"]);

require_once "db_connect.php";

$message = "";

// Add a new course
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_course"])) {

    $course_code = trim($_POST["course_code"]);
    $course_name = trim($_POST["course_name"]);
    $credit_hours = (int)$_POST["credit_hours"];
    $department_id = (int)$_POST["department_id"];

    if ($course_code === "" || $course_name === "" ||
        $credit_hours <= 0 || $department_id <= 0) {

        $message = "Please enter valid course details.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO course
            (course_code, course_name, credit_hours, department_id)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssii",
            $course_code,
            $course_name,
            $credit_hours,
            $department_id
        );

        if ($stmt->execute()) {
            $message = "Course added successfully!";
        } else {
            $message = "Could not add course. Check that the course code is unique.";
        }

        $stmt->close();
    }
}

// Delete a course
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_course"])) {

    $course_id = (int)$_POST["course_id"];

    $stmt = $conn->prepare(
        "DELETE FROM course WHERE course_id = ?"
    );

    $stmt->bind_param("i", $course_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "Course deleted successfully!";
    } else {
        $message = "Course could not be deleted. It may have existing enrollments or allocations.";
    }

    $stmt->close();
}

// Get departments
$departments = $conn->query(
    "SELECT department_id, department_name
     FROM department ORDER BY department_name"
);

// Get courses
$courses = $conn->query(
    "SELECT c.course_id, c.course_code, c.course_name,
            c.credit_hours, d.department_name
     FROM course c
     JOIN department d ON c.department_id = d.department_id
     ORDER BY c.course_code"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Management - AIS</title>
</head>
<body>

<h1>Academic Information System</h1>
<h2>Course Management</h2>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<h3>Add New Course</h3>

<form method="POST">

    <label>Course Code:</label><br>
    <input type="text" name="course_code" required><br><br>

    <label>Course Name:</label><br>
    <input type="text" name="course_name" required><br><br>

    <label>Credit Hours:</label><br>
    <input type="number" name="credit_hours" min="1" required><br><br>

    <label>Department:</label><br>

    <select name="department_id" required>
        <option value="">Select Department</option>

        <?php while ($department = $departments->fetch_assoc()) { ?>
            <option value="<?php echo $department["department_id"]; ?>">
                <?php echo htmlspecialchars($department["department_name"]); ?>
            </option>
        <?php } ?>

    </select><br><br>

    <button type="submit" name="add_course">
        Add Course
    </button>

</form>

<hr>

<h3>Available Courses</h3>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Course ID</th>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Credit Hours</th>
        <th>Department</th>
        <th>Action</th>
    </tr>

    <?php while ($course = $courses->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $course["course_id"]; ?></td>

            <td><?php echo htmlspecialchars($course["course_code"]); ?></td>

            <td><?php echo htmlspecialchars($course["course_name"]); ?></td>

            <td><?php echo $course["credit_hours"]; ?></td>

            <td><?php echo htmlspecialchars($course["department_name"]); ?></td>

            <td>
                <form method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this course?');">

                    <input type="hidden" name="course_id"
                           value="<?php echo $course["course_id"]; ?>">

                    <button type="submit" name="delete_course">
                        Delete
                    </button>

                </form>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
